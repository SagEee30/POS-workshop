<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class SaleController extends Controller
{
    public function index(Request $request): InertiaResponse
    {
        $sales = Sale::query()
            ->with('user')
            ->withCount('items')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Sales/Index', [
            'sales' => $sales,
        ]);
    }

    public function show(Sale $sale): InertiaResponse
    {
        $sale->load(['items' => function ($q) {
            $q->orderBy('id');
        }, 'user']);

        return Inertia::render('Sales/Show', [
            'sale' => $sale,
        ]);
    }
}
