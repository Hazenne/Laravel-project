<footer class="bg-gray-800 text-white">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-10 sm:px-6 md:grid-cols-3 lg:px-8">
        <div>
            <div class="flex h-14 w-20 items-center justify-center rounded bg-white text-sm font-semibold text-gray-900">
                Logo
            </div>
            <p class="mt-4 max-w-sm text-sm text-gray-300">
                Carefully selected thrift pieces, affordable essentials, and everyday finds.
            </p>
        </div>

        <div>
            <h3 class="text-sm font-semibold">Shop</h3>
            <div class="mt-4 grid gap-2 text-sm text-gray-300">
                <a href="{{ route('shop.index') }}" class="hover:text-white">All products</a>
                <a href="{{ route('cart.index') }}" class="hover:text-white">Shopping bag</a>
                @auth
                    <a href="{{ route('orders.index') }}" class="hover:text-white">Purchases</a>
                @endauth
            </div>
        </div>

        <div>
            <h3 class="text-sm font-semibold">Newsletter</h3>
            <form class="mt-4 flex gap-2">
                <input type="email" placeholder="Email address" class="w-full rounded border-0 text-sm text-gray-900">
                <button type="button" class="rounded bg-white px-4 py-2 text-sm font-semibold text-gray-900">
                    Subscribe
                </button>
            </form>
        </div>
    </div>
</footer>