<x-app-layout>
    <div class="bg-gray-50 py-10">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <a href="{{ route('orders.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-900">
                &lt; Back to purchases
            </a>

            <div class="mt-6 rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-200">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">
                            Order {{ $order->order_number }}
                        </h1>

                        <p class="mt-1 text-sm text-gray-500">
                            Placed on {{ $order->created_at->format('M d, Y') }}
                        </p>
                    </div>

                    <span class="w-fit rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-700">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>

                <div class="mt-6 divide-y divide-gray-200">
                    @foreach ($order->items as $item)
                        <div class="flex items-center justify-between gap-4 py-4">
                            <div>
                                <p class="font-semibold text-gray-900">
                                    {{ $item->product_name }}
                                </p>

                                <p class="mt-1 text-sm text-gray-500">
                                    Seller: {{ $item->seller?->name ?? 'Unknown seller' }}
                                </p>

                                <p class="mt-1 text-sm text-gray-500">
                                    Quantity: {{ $item->quantity }}
                                </p>
                            </div>

                            <p class="font-semibold text-gray-900">
                                ₱{{ number_format($item->subtotal, 2) }}
                            </p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6 border-t pt-4">
                    <div class="flex justify-between text-lg font-bold text-gray-900">
                        <span>Total</span>
                        <span>₱{{ number_format($order->total_amount, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>