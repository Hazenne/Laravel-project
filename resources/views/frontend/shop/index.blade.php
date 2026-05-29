<x-app-layout>
    <div class="bg-gray-100 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <form method="GET" class="grid gap-4 md:grid-cols-[220px_1fr]">
                <aside class="rounded bg-white p-4 shadow-sm">
                    <h2 class="font-semibold text-gray-900">Filter</h2>

                    <input name="search" value="{{ $search }}" placeholder="Search"
                           class="mt-4 w-full rounded border-gray-300 text-sm">

                    <select name="category" class="mt-3 w-full rounded border-gray-300 text-sm">
                        <option value="">All categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected($selectedCategory === $category->slug)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    <button class="mt-3 w-full rounded bg-gray-900 px-4 py-2 text-sm font-semibold text-white">
                        Apply
                    </button>
                </aside>

                <section>
                    <div class="mb-4 flex flex-wrap gap-3">
                        @foreach ($categories->take(5) as $category)
                            <a href="{{ route('shop.index', ['category' => $category->slug]) }}"
                               class="rounded border border-gray-300 bg-white px-4 py-2 text-sm hover:border-gray-900">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>

                    <div class="grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
                        @forelse ($products as $product)
                            <x-product-card :product="$product" />
                        @empty
                            <div class="col-span-full rounded bg-white p-8 text-center text-gray-500">
                                No products found.
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-10">{{ $products->links() }}</div>
                </section>
            </form>
        </div>
    </div>
</x-app-layout>