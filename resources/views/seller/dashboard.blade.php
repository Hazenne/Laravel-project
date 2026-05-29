<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Seller Dashboard</h2>
                <p class="mt-1 text-sm text-gray-500">Track your products, sales, earnings, and stock alerts.</p>
            </div>

            <a href="{{ route('seller.products.create') }}"
               class="rounded bg-gray-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-gray-700">
                Add Item
            </a>
        </div>
    </x-slot>

    <div class="bg-gray-50 py-10">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <x-dashboard-card label="Products" :value="number_format($totalProducts)" />
                <x-dashboard-card label="Total Sales" :value="'₱'.number_format($totalSales, 2)" />
                <x-dashboard-card label="Seller Earnings" :value="'₱'.number_format($sellerEarnings, 2)" />
                <x-dashboard-card label="Commission Deducted" :value="'₱'.number_format($adminCommissions, 2)" />
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                <x-dashboard-card label="Daily Sales" :value="'₱'.number_format($dailySales, 2)" />
                <x-dashboard-card label="Monthly Sales" :value="'₱'.number_format($monthlySalesTotal, 2)" />
            </div>

            <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Sales Analytics</h3>
                    <span class="text-sm text-gray-500">{{ now()->year }}</span>
                </div>

                <div class="mt-6">
                    <canvas id="sellerSalesChart" height="110"></canvas>
                </div>
            </div>

            <div class="grid gap-8 lg:grid-cols-2">
                <div class="overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-gray-200">
                    <div class="border-b px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">Recent Orders</h3>
                    </div>

                    <div class="divide-y divide-gray-200">
                        @forelse ($recentOrders as $item)
                            <div class="flex items-center justify-between px-6 py-4">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $item->product_name }}</p>
                                    <p class="mt-1 text-sm text-gray-500">Quantity: {{ $item->quantity }}</p>
                                </div>

                                <div class="text-right">
                                    <p class="font-semibold text-gray-900">₱{{ number_format($item->seller_earnings, 2) }}</p>
                                    <p class="mt-1 text-xs text-gray-500">Order #{{ $item->order_id }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="px-6 py-8 text-center text-sm text-gray-500">
                                No sales yet.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-gray-200">
                    <div class="border-b px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">Low Stock Alerts</h3>
                    </div>

                    <div class="divide-y divide-gray-200">
                        @forelse ($lowStockProducts as $product)
                            <div class="flex items-center justify-between px-6 py-4">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $product->name }}</p>
                                    <p class="mt-1 text-sm text-gray-500">Restock soon</p>
                                </div>

                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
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

            <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Best-Selling Products</h3>

                <div class="mt-4 divide-y divide-gray-200">
                    @forelse ($bestProducts as $product)
                        <div class="flex items-center justify-between py-4">
                            <div>
                                <p class="font-medium text-gray-900">{{ $product->name }}</p>
                                <p class="mt-1 text-sm text-gray-500">Sold: {{ $product->sold_count ?? 0 }}</p>
                            </div>

                            <a href="{{ route('seller.products.edit', $product) }}"
                               class="text-sm font-semibold text-gray-900 hover:text-gray-600">
                                Manage
                            </a>
                        </div>
                    @empty
                        <p class="py-6 text-center text-sm text-gray-500">No best-selling products yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const sellerChart = document.getElementById('sellerSalesChart');

            if (sellerChart) {
                new Chart(sellerChart, {
                    type: 'line',
                    data: {
                        labels: @json($chartLabels),
                        datasets: [{
                            data: @json($chartData),
                            borderColor: '#111827',
                            backgroundColor: 'rgba(17, 24, 39, 0.10)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.35
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: { beginAtZero: true }
                        }
                    }
                });
            }
        </script>
    @endpush
</x-app-layout>