<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">My Products</h2>
                <p class="mt-1 text-sm text-gray-500">Manage your uploaded products, stock, status, and sales.</p>
            </div>

            <a href="{{ route('seller.products.create') }}"
               class="inline-flex items-center justify-center rounded bg-gray-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-gray-700">
                Add Item
            </a>
        </div>
    </x-slot>

    <div class="bg-gray-50 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 rounded bg-green-50 p-4 text-sm text-green-700 ring-1 ring-green-200">
                    {{ session('success') }}
                </div>
            @endif

            <form method="GET" class="mb-6 grid gap-4 rounded-lg bg-white p-4 shadow-sm ring-1 ring-gray-200 md:grid-cols-3">
                <input
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search products"
                    class="rounded-md border-gray-300 text-sm shadow-sm focus:border-gray-900 focus:ring-gray-900"
                >

                <select name="category_id" class="rounded-md border-gray-300 text-sm shadow-sm focus:border-gray-900 focus:ring-gray-900">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <button class="rounded bg-gray-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-gray-700">
                    Filter
                </button>
            </form>

            <div class="overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-gray-200">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Product</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Price</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Stock</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Sales</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-medium uppercase text-gray-500">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($products as $product)
                                <tr class="transition hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-4">
                                            @if ($product->image)
                                                <img src="{{ asset('storage/'.$product->image) }}"
                                                     alt="{{ $product->name }}"
                                                     class="h-14 w-14 rounded-md object-cover">
                                            @else
                                                <div class="flex h-14 w-14 items-center justify-center rounded-md bg-gray-200 text-xs text-gray-500">
                                                    No image
                                                </div>
                                            @endif

                                            <div>
                                                <p class="font-semibold text-gray-900">{{ $product->name }}</p>
                                                <p class="mt-1 text-sm text-gray-500">{{ $product->category?->name ?? 'Uncategorized' }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                        ₱{{ number_format($product->price, 2) }}
                                    </td>

                                    <td class="px-6 py-4">
                                        @if ($product->stock <= 0)
                                            <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                                Out of stock
                                            </span>
                                        @elseif ($product->stock <= 5)
                                            <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-700">
                                                Low: {{ $product->stock }}
                                            </span>
                                        @else
                                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                                {{ $product->stock }} available
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        {{ $product->total_sales ?? 0 }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="rounded-full px-3 py-1 text-xs font-medium
                                            @class([
                                                'bg-green-100 text-green-700' => $product->status === 'active',
                                                'bg-yellow-100 text-yellow-700' => $product->status === 'draft',
                                                'bg-gray-100 text-gray-700' => $product->status === 'inactive',
                                            ])">
                                            {{ ucfirst($product->status ?? 'active') }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('seller.products.edit', $product) }}"
                                           class="text-sm font-semibold text-gray-900 hover:text-gray-600">
                                            Edit
                                        </a>

                                        <form method="POST"
                                              action="{{ route('seller.products.destroy', $product) }}"
                                              class="ml-4 inline"
                                              onsubmit="return confirm('Delete this product?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="text-sm font-semibold text-red-600 hover:text-red-800">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <p class="text-sm text-gray-500">You have not uploaded any products yet.</p>

                                        <a href="{{ route('seller.products.create') }}"
                                           class="mt-4 inline-flex rounded bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">
                                            Add Your First Item
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</x-app-layout>