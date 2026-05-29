@props(['product'])

<div class="group bg-white">
    <a href="{{ route('shop.show', $product) }}" class="block overflow-hidden bg-gray-100">
        @if ($product->image)
            <img src="{{ asset('storage/'.$product->image) }}"
                 alt="{{ $product->name }}"
                 class="aspect-square w-full object-cover transition duration-300 group-hover:scale-105">
        @else
            <div class="flex aspect-square items-center justify-center bg-gray-200 text-sm text-gray-500">
                No image
            </div>
        @endif
    </a>

    <div class="pt-4">
        <p class="text-xs text-gray-500">{{ $product->category?->name ?? 'Uncategorized' }}</p>

        <a href="{{ route('shop.show', $product) }}">
            <h3 class="mt-1 text-sm font-semibold text-gray-900 hover:text-gray-600">
                {{ $product->name }}
            </h3>
        </a>

        <div class="mt-2 flex items-center justify-between">
            <p class="text-sm font-semibold text-gray-900">${{ number_format($product->price, 2) }}</p>
            <p class="text-xs {{ $product->stock > 0 ? 'text-green-700' : 'text-red-700' }}">
                {{ $product->stock > 0 ? 'In stock' : 'Sold out' }}
            </p>
        </div>

        <form method="POST" action="{{ route('cart.store', $product) }}" class="mt-3">
            @csrf
            <button type="submit"
                    @disabled($product->stock <= 0)
                    class="w-full rounded bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700 disabled:bg-gray-300">
                Add to Cart
            </button>
        </form>
    </div>
</div>