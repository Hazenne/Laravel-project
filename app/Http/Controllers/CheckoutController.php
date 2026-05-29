<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (cart_items()->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return view('checkout.index', [
            'cartItems' => cart_items(),
            'total' => cart_total(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'shipping_name' => ['required', 'string', 'max:255'],
            'shipping_email' => ['required', 'email', 'max:255'],
            'shipping_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:100'],
            'shipping_state' => ['nullable', 'string', 'max:100'],
            'shipping_zip' => ['required', 'string', 'max:20'],
        ]);

        $cartItems = cart_items();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        foreach ($cartItems as $item) {
            if ($item['quantity'] > $item['product']->stock) {
                return redirect()
                    ->route('cart.index')
                    ->with('error', $item['product']->name.' does not have enough stock.');
            }
        }

        $order = DB::transaction(function () use ($data, $cartItems) {
            $cartTotal = cart_total();

            $order = Order::create([
                ...$data,
                'order_number' => $this->generateOrderNumber(),
                'user_id' => auth()->id(),
                'subtotal' => $cartTotal,
                'total' => $cartTotal,
                'total_amount' => $cartTotal,
                'admin_commission' => 0,
                'seller_earnings' => 0,
                'status' => Order::STATUS_PENDING,
            ]);

            $totalAdminCommission = 0;
            $totalSellerEarnings = 0;

            foreach ($cartItems as $item) {
                $product = $item['product'];
                $subtotal = (float) $item['line_total'];

                $adminCommission = round($subtotal * 0.10, 2);
                $sellerEarnings = round($subtotal - $adminCommission, 2);

                $totalAdminCommission += $adminCommission;
                $totalSellerEarnings += $sellerEarnings;

                $order->items()->create([
                    'product_id' => $product->id,
                    'seller_id' => $product->seller_id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $item['quantity'],
                    'subtotal' => $subtotal,
                    'admin_commission' => $adminCommission,
                    'seller_earnings' => $sellerEarnings,
                ]);

                $product->decrement('stock', $item['quantity']);
            }

            $order->update([
                'admin_commission' => $totalAdminCommission,
                'seller_earnings' => $totalSellerEarnings,
            ]);

            return $order;
        });

        session()->forget('cart');

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Order placed successfully.');
    }

    private function generateOrderNumber(): string
    {
        do {
            $orderNumber = 'ORD-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (Order::where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }
}