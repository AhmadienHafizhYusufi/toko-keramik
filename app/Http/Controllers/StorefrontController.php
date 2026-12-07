<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->string('category')->toString();
        $search = $request->string('q')->toString();

        $products = Product::query()
            ->where('is_active', true)
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('id')
            ->get();

        $categories = [
            '' => 'Semua',
            'keramik_lantai' => 'Keramik Lantai',
            'keramik_dinding' => 'Keramik Dinding',
            'semen' => 'Semen & Mortar',
            'cat' => 'Cat',
        ];

        return view('storefront.index', compact('products', 'categories', 'category', 'search'));
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        return view('storefront.show', compact('product'));
    }
}
