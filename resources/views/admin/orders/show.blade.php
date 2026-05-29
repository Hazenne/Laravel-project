<x-app-layout>
    <div class="py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold">Order #{{ $order->id }}</h1>

            <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="mt-6 rounded-lg bg-white p-6 shadow-sm">
                @csrf
                @method('PATCH')

                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status" class="mt-1 rounded-md border-gray-300">
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected($order->status === $status)>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>

                <button class="ml-3 rounded-md bg-indigo-600 px-4 py-2 text-sm text-white">
                    Update
                </button>
            </form>

            <div class="mt-6 rounded-lg bg-white p-6 shadow-sm">
                @foreach ($order->items as $item)
                    <div class="flex justify-between border-b py-3">
                        <span>{{ $item->product_name }} x {{ $item->quantity }}</span>
                        <span>${{ number_format($item->subtotal, 2) }}</span>
                    </div>
                @endforeach

                <div class="mt-4 flex justify-between font-bold">
                    <span>Total</span>
                    <span>${{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>