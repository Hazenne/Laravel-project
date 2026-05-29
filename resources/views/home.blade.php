<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Homepage
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-lg bg-white p-6 shadow-sm">
                <h1 class="text-2xl font-bold text-gray-900">
                    Welcome, {{ $user->name }}
                </h1>

                <p class="mt-2 text-gray-600">
                    This is the customer homepage for your ecommerce website.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>