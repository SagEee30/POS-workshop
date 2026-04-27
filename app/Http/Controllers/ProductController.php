<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class ProductController extends Controller
{
    public function index(Request $request): InertiaResponse
    {
        $query = Product::query()->with('category')->orderBy('name');

        $search = $request->string('q')->trim();
        if ($search->isNotEmpty()) {
            $s = (string) $search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', '%'.$s.'%')
                    ->orWhere('sku', 'like', '%'.$s.'%');
            });
        }

        $products = $query->paginate(20)->withQueryString();

        return Inertia::render('Products/Index', [
            'products' => $products,
            'filters' => [
                'q' => (string) $search,
            ],
        ]);
    }

    public function create(): InertiaResponse
    {
        return Inertia::render('Products/Form', [
            'product' => null,
            'categories' => Category::orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->blankCategoryToNull($request);
        $data = $request->validate($this->rules());
        $data['track_stock'] = $request->boolean('track_stock');
        $data['is_active'] = $request->boolean('is_active', true);
        if (! $data['track_stock']) {
            $data['stock_qty'] = null;
        }
        Product::query()->create($data);

        return redirect()->route('products.index')
            ->with('success', 'Product created.');
    }

    public function edit(Product $product): InertiaResponse
    {
        return Inertia::render('Products/Form', [
            'product' => $product,
            'categories' => Category::orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->blankCategoryToNull($request);
        $data = $request->validate($this->rules($product->id));
        $data['track_stock'] = $request->boolean('track_stock');
        $data['is_active'] = $request->boolean('is_active', true);
        if (! $data['track_stock']) {
            $data['stock_qty'] = null;
        }
        $product->update($data);

        return redirect()->route('products.index')
            ->with('success', 'Product updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product removed.');
    }

    private function blankCategoryToNull(Request $request): void
    {
        if ($request->input('category_id') === '' || $request->input('category_id') === null) {
            $request->merge(['category_id' => null]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(?int $productId = null): array
    {
        $sku = ['nullable', 'string', 'max:64', 'unique:products,sku'];

        if ($productId) {
            $sku = ['nullable', 'string', 'max:64', 'unique:products,sku,'.$productId];
        }

        return [
            'category_id' => ['nullable', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => $sku,
            'unit' => ['required', 'string', 'max:32'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'track_stock' => ['sometimes', 'boolean'],
            'stock_qty' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
            'description' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
