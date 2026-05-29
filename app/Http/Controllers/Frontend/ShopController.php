<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $category = $request->string('category')->toString();

        $products = Product::query()
            ->with('category')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($category, function ($query) use ($category) {
                $query->whereHas('category', function ($query) use ($category) {
                    $query->where('slug', $category);
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('frontend.shop.index', [
            'products' => $products,
            'categories' => Category::withCount('products')->orderBy('name')->get(),
            'search' => $search,
            'selectedCategory' => $category,
        ]);
    }

    public function show(Product $product): View
    {
        $product->load('category');

        $relatedProducts = Product::query()
            ->with('category')
            ->whereKeyNot($product->id)
            ->where('category_id', $product->category_id)
            ->latest()
            ->take(4)
            ->get();

        return view('frontend.shop.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }
}