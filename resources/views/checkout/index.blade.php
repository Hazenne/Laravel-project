<x-app-layout>
    <div class="bg-gray-50 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <a href="{{ route('cart.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-900">
                &lt; Back to shopping bag
            </a>

            <div class="mt-6 grid gap-8 lg:grid-cols-2">
                <section class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-200">
                    <h1 class="text-3xl font-bold text-gray-900">Items overview</h1>

                    <p class="mt-2 text-sm text-gray-600">
                        Review your items before completing your purchase.
                    </p>

                    <div class="mt-6 space-y-4">
                        @foreach ($cartItems as $item)
                            @php
                                $product = $item['product'];
                            @endphp

                            <div class="flex gap-4 rounded-lg border border-gray-200 p-4">
                                <a href="{{ route('shop.show', $product) }}" class="shrink-0">
                                    @if ($product->image)
                                        <img src="{{ asset('storage/'.$product->image) }}"
                                             alt="{{ $product->name }}"
                                             class="h-24 w-24 rounded-md object-cover">
                                    @else
                                        <div class="flex h-24 w-24 items-center justify-center rounded-md bg-gray-200 text-xs text-gray-500">
                                            No image
                                        </div>
                                    @endif
                                </a>

                                <div class="flex flex-1 justify-between gap-4">
                                    <div>
                                        <h2 class="font-semibold text-gray-900">
                                            {{ $product->name }}
                                        </h2>

                                        <p class="mt-1 text-sm text-gray-500">
                                            {{ $product->category?->name ?? 'Uncategorized' }}
                                        </p>

                                        <p class="mt-2 text-sm text-gray-600">
                                            Quantity: {{ $item['quantity'] }}
                                        </p>
                                    </div>

                                    <p class="font-semibold text-gray-900">
                                        ${{ number_format($item['line_total'], 2) }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6 rounded-lg bg-gray-50 p-4">
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Subtotal</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>

                        <div class="mt-2 flex justify-between text-sm text-gray-600">
                            <span>Shipping</span>
                            <span>Calculated after review</span>
                        </div>

                        <div class="mt-4 border-t pt-4">
                            <div class="flex justify-between text-lg font-bold text-gray-900">
                                <span>Total</span>
                                <span>${{ number_format($total, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-200">
                    <h2 class="text-3xl font-bold text-gray-900">Payment details</h2>

                    <p class="mt-2 text-sm text-gray-600">
                        Enter your shipping information to place your order.
                    </p>

                    <form method="POST" action="{{ route('checkout.store') }}" class="mt-6 space-y-5">
                        @csrf

                        <div>
                            <label for="shipping_name" class="block text-sm font-medium text-gray-700">
                                Full Name
                            </label>
                            <input
                                id="shipping_name"
                                name="shipping_name"
                                value="{{ old('shipping_name', auth()->user()->name) }}"
                                class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
                            >
                            @error('shipping_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="shipping_email" class="block text-sm font-medium text-gray-700">
                                Email
                            </label>
                            <input
                                id="shipping_email"
                                type="email"
                                name="shipping_email"
                                value="{{ old('shipping_email', auth()->user()->email) }}"
                                class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
                            >
                            @error('shipping_email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="shipping_phone" class="block text-sm font-medium text-gray-700">
                                Phone
                            </label>
                            <input
                                id="shipping_phone"
                                name="shipping_phone"
                                value="{{ old('shipping_phone') }}"
                                class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
                            >
                            @error('shipping_phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="shipping_address" class="block text-sm font-medium text-gray-700">
                                Address
                            </label>
                            <input
                                id="shipping_address"
                                name="shipping_address"
                                value="{{ old('shipping_address') }}"
                                class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
                            >
                            @error('shipping_address')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label for="shipping_city" class="block text-sm font-medium text-gray-700">
                                    City
                                </label>
                                <input
                                    id="shipping_city"
                                    name="shipping_city"
                                    value="{{ old('shipping_city') }}"
                                    class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
                                >
                                @error('shipping_city')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="shipping_state" class="block text-sm font-medium text-gray-700">
                                    State
                                </label>
                                <input
                                    id="shipping_state"
                                    name="shipping_state"
                                    value="{{ old('shipping_state') }}"
                                    class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
                                >
                                @error('shipping_state')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="shipping_zip" class="block text-sm font-medium text-gray-700">
                                    ZIP Code
                                </label>
                                <input
                                    id="shipping_zip"
                                    name="shipping_zip"
                                    value="{{ old('shipping_zip') }}"
                                    class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
                                >
                                @error('shipping_zip')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <button class="w-full rounded-md bg-gray-900 px-5 py-3 text-sm font-semibold text-white hover:bg-gray-700">
                            Finish purchase
                        </button>
                    </form>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>