<x-app-layout>
    <div class="bg-white py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <a href="{{ route('shop.index') }}" class="text-sm text-gray-500 hover:text-gray-900">&lt; Back</a>

            <div class="mt-6 grid gap-10 lg:grid-cols-2">
                <div class="bg-gray-200">
                    @if ($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="aspect-square w-full object-cover">
                    @else
                        <div class="flex aspect-square items-center justify-center text-gray-500">No image</div>
                    @endif
                </div>

                <div>
                    <p class="text-sm font-semibold text-gray-500">{{ $product->category?->name ?? 'Uncategorized' }}</p>
                    <h1 class="mt-2 text-4xl font-bold text-gray-900">{{ $product->name }}</h1>
                    <p class="mt-4 text-2xl font-semibold text-gray-900">${{ number_format($product->price, 2) }}</p>

                    <p class="mt-6 text-gray-600">{{ $product->description ?: 'No description available.' }}</p>

                    <form method="POST" action="{{ route('cart.store', $product) }}" class="mt-8">
                        @csrf
                        <label class="text-sm font-semibold text-gray-900">Quantity</label>
                        <div class="mt-2 flex items-center gap-3">
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                                   class="w-24 rounded border-gray-300">
                            <button class="rounded bg-gray-900 px-8 py-3 text-sm font-semibold text-white hover:bg-gray-700">
                                Add to bag
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            @if ($relatedProducts->isNotEmpty())
                <section class="mt-16 bg-gray-100 p-8">
                    <h2 class="text-center text-3xl font-bold text-gray-900">Shop similar</h2>
                    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($relatedProducts as $relatedProduct)
                            <x-product-card :product="$relatedProduct" />
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
</x-app-layout>