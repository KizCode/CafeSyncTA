<?php

namespace App\Http\Controllers;

use App\Models\Product;

class CashierController extends Controller
{
    public function index()
    {
        $products = Product::query()
            ->where('is_active', true)
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        $categories = $products->pluck('category')->filter()->unique()->values();

        return view('cashier.index', compact('products', 'categories'));
    }
}
