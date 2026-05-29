<x-app-layout>
    <section class="bg-gray-100">
        <div class="mx-auto grid max-w-7xl lg:grid-cols-2">
            <div class="bg-gray-200">
                @if ($heroProduct?->image)
                    <img src="{{ asset('storage/'.$heroProduct->image) }}"
                         alt="{{ $heroProduct->name }}"
                         class="h-full min-h-[380px] w-full object-cover">
                @else
                    <div class="flex min-h-[380px] items-center justify-center bg-gray-300 text-sm text-gray-500">
                        No image
                    </div>
                @endif
            </div>

            <div class="flex min-h-[380px] flex-col justify-center px-6 py-16 sm:px-10 lg:px-16">
                <h1 class="text-4xl font-bold tracking-tight text-gray-900">
                    Welcome to our Thrift Shop!
                </h1>

                <p class="mt-4 max-w-lg text-gray-600">
                    Discover affordable, stylish, and unique pieces selected for everyday wear.
                </p>

                <a href="{{ route('shop.index') }}"
                   class="mt-6 inline-flex w-fit rounded bg-gray-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-gray-700">
                    Shop now
                </a>
            </div>
        </div>
    </section>

    <section class="bg-white py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 sm:grid-cols-3">
                @foreach ($categories->take(3) as $category)
                    @php
                        $categoryProduct = $category->products->first();
                    @endphp

                    <a href="{{ route('shop.index', ['category' => $category->slug]) }}"
                       class="group text-center">
                        <div class="overflow-hidden rounded bg-gray-200">
                            @if ($categoryProduct?->image)
                                <img src="{{ asset('storage/'.$categoryProduct->image) }}"
                                     alt="{{ $category->name }}"
                                     class="aspect-[4/3] w-full object-cover transition duration-300 group-hover:scale-105">
                            @else
                                <div class="flex aspect-[4/3] items-center justify-center bg-gray-200 text-sm text-gray-500">
                                    No image
                                </div>
                            @endif
                        </div>

                        <p class="mt-3 text-sm font-semibold text-gray-900">
                            {{ $category->name }}
                        </p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-gray-100 py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-bold text-gray-900">Just in!</h2>
                <p class="mt-2 text-sm text-gray-600">Fresh products recently added to the shop.</p>
            </div>

            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($featuredProducts as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>