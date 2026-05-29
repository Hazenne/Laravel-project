<nav x-data="{ open: false }" class="border-b border-gray-200 bg-white">
    <div class="bg-gray-900 px-4 py-2 text-center text-xs font-medium text-white">
        Free shipping on orders over $100 and returns within 30 days.
    </div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <a href="{{ route('home') }}" class="flex h-10 w-16 items-center justify-center rounded bg-white text-sm font-semibold text-gray-900 ring-1 ring-gray-200">
                Logo
            </a>

            <div class="hidden items-center gap-8 md:flex">
                <a href="{{ route('shop.index') }}" class="text-sm font-medium text-gray-700 hover:text-gray-950">
                    Shop
                </a>

                <a href="{{ route('cart.index') }}" class="text-sm font-medium text-gray-700 hover:text-gray-950">
                    Shopping Bag
                    @if (cart_count() > 0)
                        <span class="ml-1 rounded-full bg-gray-900 px-2 py-0.5 text-xs text-white">
                            {{ cart_count() }}
                        </span>
                    @endif
                </a>

                @auth
                    <a href="{{ route('orders.index') }}" class="text-sm font-medium text-gray-700 hover:text-gray-950">
                        Purchases
                    </a>

                    <a href="{{ route('seller.dashboard') }}" class="text-sm font-medium text-gray-700 hover:text-gray-950">
                        Seller Dashboard
                    </a>

                    <a href="{{ route('seller.products.index') }}" class="text-sm font-medium text-gray-700 hover:text-gray-950">
                        My Products
                    </a>

                    @if (auth()->user()?->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-gray-700 hover:text-gray-950">
                            Admin
                        </a>
                    @endif
                @endauth
            </div>

            <div class="hidden items-center gap-4 md:flex">
                <form action="{{ route('shop.index') }}" method="GET">
                    <input
                        name="search"
                        placeholder="Search products"
                        class="w-56 rounded border-gray-300 text-sm shadow-sm focus:border-gray-900 focus:ring-gray-900"
                    >
                </form>

                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button class="text-sm font-medium text-gray-700 hover:text-gray-950">
                            Log out
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-gray-950">
                        Log in
                    </a>

                    <a href="{{ route('register') }}" class="rounded bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">
                        Register
                    </a>
                @endauth
            </div>

            <button @click="open = ! open" class="rounded p-2 text-gray-600 md:hidden">
                <span class="text-2xl">☰</span>
            </button>
        </div>
    </div>

    <div x-show="open" class="border-t border-gray-200 bg-white md:hidden">
        <div class="space-y-1 px-4 py-4">
            <a href="{{ route('home') }}" class="block py-2 text-sm font-medium text-gray-700">
                Home
            </a>

            <a href="{{ route('shop.index') }}" class="block py-2 text-sm font-medium text-gray-700">
                Shop
            </a>

            <a href="{{ route('cart.index') }}" class="block py-2 text-sm font-medium text-gray-700">
                Shopping Bag
                @if (cart_count() > 0)
                    <span class="ml-1 rounded-full bg-gray-900 px-2 py-0.5 text-xs text-white">
                        {{ cart_count() }}
                    </span>
                @endif
            </a>

            @auth
                <a href="{{ route('orders.index') }}" class="block py-2 text-sm font-medium text-gray-700">
                    Purchases
                </a>

                <a href="{{ route('seller.dashboard') }}" class="block py-2 text-sm font-medium text-gray-700">
                    Seller Dashboard
                </a>

                <a href="{{ route('seller.products.index') }}" class="block py-2 text-sm font-medium text-gray-700">
                    My Products
                </a>

                <a href="{{ route('dashboard') }}" class="block py-2 text-sm font-medium text-gray-700">
                    Dashboard
                </a>

                @if (auth()->user()?->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block py-2 text-sm font-medium text-gray-700">
                        Admin
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button class="block w-full py-2 text-left text-sm font-medium text-gray-700">
                        Log out
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block py-2 text-sm font-medium text-gray-700">
                    Log in
                </a>

                <a href="{{ route('register') }}" class="block py-2 text-sm font-medium text-gray-700">
                    Register
                </a>
            @endauth
        </div>
    </div>
</nav>