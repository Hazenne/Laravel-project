<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Admin Dashboard
        </h2>
    </x-slot>

    <div class="bg-gray-50 py-10">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-200">
                    <p class="text-sm font-medium text-gray-500">Total Users</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ number_format($stats['totalUsers']) }}</p>
                </div>

                <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-200">
                    <p class="text-sm font-medium text-gray-500">Total Products</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ number_format($stats['totalProducts']) }}</p>
                </div>

                <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-200">
                    <p class="text-sm font-medium text-gray-500">Total Orders</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ number_format($stats['totalOrders']) }}</p>
                </div>

                <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-200">
                    <p class="text-sm font-medium text-gray-500">Total Revenue</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">${{ number_format($stats['totalRevenue'], 2) }}</p>
                </div>
            </div>

            <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Monthly Sales</h3>
                    <p class="text-sm text-gray-500">{{ now()->year }}</p>
                </div>

                <div class="mt-6">
                    <canvas id="monthlySalesChart" height="110"></canvas>
                </div>
            </div>

            <div class="grid gap-8 lg:grid-cols-2">
                <div class="overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-gray-200">
                    <div class="border-b px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">Latest Orders</h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Order</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Customer</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium uppercase text-gray-500">Total</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 bg-white">
                                @forelse ($latestOrders as $order)
                                    <tr>
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                            <a href="{{ route('admin.orders.show', $order) }}" class="hover:text-indigo-600">
                                                #{{ $order->id }}
                                            </a>
                                        </td>

                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $order->user?->name ?? 'Deleted User' }}
                                        </td>

                                        <td class="px-6 py-4 text-sm">
                                            <span class="rounded-full px-2.5 py-1 text-xs font-medium
                                                @class([
                                                    'bg-yellow-100 text-yellow-700' => $order->status === 'pending',
                                                    'bg-blue-100 text-blue-700' => $order->status === 'processing',
                                                    'bg-indigo-100 text-indigo-700' => $order->status === 'shipped',
                                                    'bg-green-100 text-green-700' => $order->status === 'delivered',
                                                ])">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 text-right text-sm font-medium text-gray-900">
                                            ${{ number_format($order->total_amount, 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">
                                            No orders yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-gray-200">
                    <div class="border-b px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">Low Stock Alerts</h3>
                    </div>

                    <div class="divide-y divide-gray-200">
                        @forelse ($lowStockProducts as $product)
                            <div class="flex items-center justify-between gap-4 px-6 py-4">
                                <div>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="font-medium text-gray-900 hover:text-indigo-600">
                                        {{ $product->name }}
                                    </a>

                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ $product->category?->name ?? 'Uncategorized' }}
                                    </p>
                                </div>

                                <span class="rounded-full px-3 py-1 text-xs font-medium
                                    @class([
                                        'bg-red-100 text-red-700' => $product->stock === 0,
                                        'bg-yellow-100 text-yellow-700' => $product->stock > 0,
                                    ])">
                                    {{ $product->stock }} left
                                </span>
                            </div>
                        @empty
                            <div class="px-6 py-8 text-center text-sm text-gray-500">
                                No low stock products.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const monthlySalesChart = document.getElementById('monthlySalesChart');

            if (monthlySalesChart) {
                new Chart(monthlySalesChart, {
                    type: 'line',
                    data: {
                        labels: @json($chartLabels),
                        datasets: [{
                            label: 'Sales',
                            data: @json($chartData),
                            borderColor: '#4f46e5',
                            backgroundColor: 'rgba(79, 70, 229, 0.12)',
                            borderWidth: 2,
                            tension: 0.35,
                            fill: true,
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return '$' + value;
                                    }
                                }
                            }
                        }
                    }
                });
            }
        </script>
    @endpush
</x-app-layout>