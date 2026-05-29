<?php

use App\Models\Product;
use Illuminate\Support\Collection;

if (! function_exists('cart')) {
    function cart(): array
    {
        return session()->get('cart', []);
    }
}

if (! function_exists('cart_items')) {
    function cart_items(): Collection
    {
        $cart = cart();

        if (empty($cart)) {
            return collect();
        }

        $productIds = collect($cart)->pluck('product_id')->all();

        return Product::query()
            ->whereIn('id', $productIds)
            ->get()
            ->map(function (Product $product) use ($cart) {
                $item = $cart[$product->id];

                return [
                    'product' => $product,
                    'quantity' => (int) $item['quantity'],
                    'line_total' => (float) $product->price * (int) $item['quantity'],
                ];
            });
    }
}

if (! function_exists('cart_count')) {
    function cart_count(): int
    {
        return collect(cart())->sum('quantity');
    }
}

if (! function_exists('cart_subtotal')) {
    function cart_subtotal(): float
    {
        return cart_items()->sum('line_total');
    }
}

if (! function_exists('cart_total')) {
    function cart_total(): float
    {
        return cart_subtotal();
    }
}