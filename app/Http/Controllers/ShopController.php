<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function home()
    {
        $featuredProducts = Product::with('category')
            ->where('is_available', true)
            ->latest()
            ->take(6)
            ->get();

        return view('shop.home', compact('featuredProducts'));
    }

    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $products = Product::with('category')
            ->where('is_available', true)
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category_id', $request->integer('category'));
            })
            ->when($request->filled('type'), function ($query) use ($request) {
                $query->whereHas('category', fn ($q) => $q->where('type', $request->string('type')));
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->string('q');
                $query->where(fn ($q) => $q->where('name', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%"));
            })
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        return view('shop.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        abort_unless($product->is_available, 404);
        $product->load('category');
        return view('shop.show', compact('product'));
    }
}
