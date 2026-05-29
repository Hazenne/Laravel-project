<x-app-layout>
    <div class="bg-gray-50 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900">Shopping Cart</h1>

            @if (session('success'))
                <div class="mt-6 rounded-md bg-green-50 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mt-6 rounded-md bg-red-50 p-4 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if ($cartItems->isEmpty())
                <div class="mt-8 rounded-lg bg-white p-8 text-center shadow-sm">
                    <p class="text-gray-600">Your cart is empty.</p>

                    <a href="{{ route('shop.index') }}"
                       class="mt-6 inline-flex rounded-md bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700">
                        Continue Shopping
                    </a>
                </div>
            @else
                <div class="mt-8 grid gap-8 lg:grid-cols-3">
                    <div class="space-y-4 lg:col-span-2">
                        @foreach ($cartItems as $item)
                            @php
                                $product = $item['product'];
                            @endphp

                            <div class="rounded-lg bg-white p-4 shadow-sm ring-1 ring-gray-200">
                                <div class="flex flex-col gap-4 sm:flex-row">
                                    <a href="{{ route('shop.show', $product) }}" class="shrink-0">
                                        @if ($product->image)
                                            <img src="{{ asset('storage/'.$product->image) }}"
                                                 alt="{{ $product->name }}"
                                                 class="h-28 w-28 rounded-md object-cover">
                                        @else
                                            <div class="flex h-28 w-28 items-center justify-center rounded-md bg-gray-100 text-xs text-gray-400">
                                                No image
                                            </div>
                                        @endif
                                    </a>

                                    <div class="flex flex-1 flex-col justify-between">
                                        <div>
                                            <a href="{{ route('shop.show', $product) }}"
                                               class="text-lg font-semibold text-gray-900 hover:text-indigo-600">
                                                {{ $product->name }}
                                            </a>

                                            <p class="mt-1 text-sm text-gray-500">
                                                {{ $product->category?->name ?? 'Uncategorized' }}
                                            </p>

                                            <p class="mt-2 text-sm text-gray-600">
                                                ${{ number_format($product->price, 2) }} each
                                            </p>

                                            <p class="mt-1 text-sm text-gray-500">
                                                Available stock: {{ $product->stock }}
                                            </p>
                                        </div>

                                        <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                            <form method="POST" action="{{ route('cart.update', $product) }}" class="flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')

                                                <label class="text-sm text-gray-600">Qty</label>

                                                <input
                                                    type="number"
                                                    name="quantity"
                                                    value="{{ $item['quantity'] }}"
                                                    min="1"
                                                    max="{{ $product->stock }}"
                                                    class="w-20 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                                >

                                                <button class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                                    Update
                                                </button>
                                            </form>

                                            <div class="flex items-center justify-between gap-4">
                                                <p class="font-semibold text-gray-900">
                                                    ${{ number_format($item['line_total'], 2) }}
                                                </p>

                                                <form method="POST" action="{{ route('cart.destroy', $product) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button class="text-sm font-medium text-red-600 hover:text-red-800">
                                                        Remove
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <aside class="h-fit rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Order Summary</h2>

                        <div class="mt-6 space-y-4">
                            <div class="flex justify-between text-sm text-gray-600">
                                <span>Subtotal</span>
                                <span>${{ number_format($subtotal, 2) }}</span>
                            </div>

                            <div class="flex justify-between text-sm text-gray-600">
                                <span>Shipping</span>
                                <span>Calculated later</span>
                            </div>

                            <div class="border-t pt-4">
                                <div class="flex justify-between text-base font-semibold text-gray-900">
                                    <span>Total</span>
                                    <span>${{ number_format($total, 2) }}</span>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('checkout.index') }}"
                           class="mt-6 block w-full rounded-md bg-indigo-600 px-4 py-3 text-center text-sm font-semibold text-white hover:bg-indigo-700">
                            Checkout
                        </a>

                        <form method="POST" action="{{ route('cart.clear') }}" class="mt-3">
                            @csrf
                            @method('DELETE')

                            <button class="w-full rounded-md border border-gray-300 px-4 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                                Clear Cart
                            </button>
                        </form>
                    </aside>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>