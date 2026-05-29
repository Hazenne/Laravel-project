<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Products</h2>

            <a href="{{ route('admin.products.create') }}"
               class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                Add Product
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 rounded-md bg-green-50 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <form method="GET" class="mb-6">
                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Search products..."
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                >
            </form>

            <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Image</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Category</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Price</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Stock</th>
                            <th class="px-6 py-3 text-right text-xs font-medium uppercase text-gray-500">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse ($products as $product)
                            <tr>
                                <td class="px-6 py-4">
                                    @if ($product->image)
                                        <img src="{{ asset('storage/'.$product->image) }}"
                                             alt="{{ $product->name }}"
                                             class="h-14 w-14 rounded-md object-cover">
                                    @else
                                        <div class="flex h-14 w-14 items-center justify-center rounded-md bg-gray-100 text-xs text-gray-400">
                                            No image
                                        </div>
                                    @endif
                                </td>

                                <td class="px-6 py-4 font-medium text-gray-900">{{ $product->name }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $product->category->name }}</td>
                                <td class="px-6 py-4 text-gray-600">${{ number_format($product->price, 2) }}</td>

                                <td class="px-6 py-4">
                                    @if ($product->stock > 10)
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                            In Stock: {{ $product->stock }}
                                        </span>
                                    @elseif ($product->stock > 0)
                                        <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-700">
                                            Low Stock: {{ $product->stock }}
                                        </span>
                                    @else
                                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                            Out of Stock
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.products.edit', $product) }}"
                                       class="text-sm font-medium text-indigo-600 hover:text-indigo-900">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.products.destroy', $product) }}"
                                          method="POST"
                                          class="ml-4 inline"
                                          onsubmit="return confirm('Delete this product?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-900">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    No products found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</x-app-layout>