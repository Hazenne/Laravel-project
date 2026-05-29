<x-app-layout>
    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold text-gray-900">My Orders</h1>

            <div class="mt-6 overflow-hidden rounded-lg bg-white shadow-sm">
                @foreach ($orders as $order)
                    <a href="{{ route('orders.show', $order) }}" class="block border-b p-5 hover:bg-gray-50">
                        <div class="flex justify-between">
                            <span class="font-semibold">Order #{{ $order->id }}</span>
                            <span class="capitalize">{{ $order->status }}</span>
                        </div>
                        <p class="mt-1 text-sm text-gray-600">${{ number_format($order->total_amount, 2) }}</p>
                    </a>
                @endforeach
            </div>

            <div class="mt-6">{{ $orders->links() }}</div>
        </div>
    </div>
</x-app-layout>