<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class PosController extends Controller
{
    public function index(Request $request): InertiaResponse
    {
        $query = Product::query()->active()->with('category')->orderBy('name');
        $q = $request->string('q')->trim();
        if ($q->isNotEmpty()) {
            $qs = (string) $q;
            $query->where(function ($sub) use ($qs) {
                $sub->where('name', 'like', '%'.$qs.'%')
                    ->orWhere('sku', 'like', '%'.$qs.'%');
            });
        }

        $products = $query->limit(300)->get();

        return Inertia::render('Pos/Index', [
            'products' => $products,
            'search' => (string) $q,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.0001'],
            'tax' => ['nullable', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:cash,card,transfer,other'],
            'customer_name' => ['nullable', 'string', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:32'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $tax = round((float) ($data['tax'] ?? 0), 2);
        if ($tax < 0) {
            $tax = 0;
        }

        $userId = $request->user()->id;

        $sale = DB::transaction(function () use ($data, $userId, $tax) {
            $subtotal = 0.0;
            $lines = [];

            foreach ($data['items'] as $row) {
                /** @var Product $product */
                $product = Product::query()
                    ->lockForUpdate()
                    ->find($row['product_id']);

                if (! $product->is_active) {
                    throw ValidationException::withMessages([
                        'items' => 'Product is inactive: '.$product->name,
                    ]);
                }

                $qty = round((float) $row['quantity'], 3);
                $lineTotal = round((float) $product->unit_price * $qty, 2);
                if ($lineTotal < 0) {
                    $lineTotal = 0;
                }

                if ($product->track_stock) {
                    $onHand = (float) ($product->stock_qty ?? 0);
                    if ($onHand < $qty) {
                        throw ValidationException::withMessages([
                            'items' => 'Not enough stock for: '.$product->name.' (available: '.$onHand.' '.$product->unit.')',
                        ]);
                    }
                }

                $subtotal = round($subtotal + $lineTotal, 2);
                $lines[] = [
                    'product' => $product,
                    'qty' => $qty,
                    'line_total' => $lineTotal,
                ];
            }

            $total = round($subtotal + $tax, 2);

            /** @var Sale $sale */
            $sale = Sale::query()->create([
                'user_id' => $userId,
                'receipt_code' => null,
                'subtotal' => (string) $subtotal,
                'tax' => (string) $tax,
                'total' => (string) $total,
                'payment_method' => $data['payment_method'],
                'customer_name' => $data['customer_name'] ?? null,
                'customer_phone' => $data['customer_phone'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($lines as $l) {
                $product = $l['product'];
                SaleItem::query()->create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit' => $product->unit,
                    'quantity' => (string) $l['qty'],
                    'unit_price' => (string) $product->unit_price,
                    'line_total' => (string) $l['line_total'],
                ]);

                if ($product->track_stock) {
                    $product->decrement('stock_qty', $l['qty']);
                }
            }

            return $sale;
        });

        return redirect()
            ->route('sales.show', $sale)
            ->with('success', 'Sale completed.');
    }
}
