<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $categories = Category::query()
            ->with(['products' => function ($query) {
                $query->where('status', 'active')
                    ->whereNotNull('image')
                    ->latest()
                    ->take(1);
            }])
            ->orderBy('name')
            ->get();

        $featuredProducts = Product::query()
            ->with('category')
            ->where('status', 'active')
            ->latest()
            ->take(4)
            ->get();

        $heroProduct = Product::query()
            ->where('status', 'active')
            ->whereNotNull('image')
            ->latest()
            ->first();

        return view('frontend.home', [
            'categories' => $categories,
            'featuredProducts' => $featuredProducts,
            'heroProduct' => $heroProduct,
        ]);
    }
}