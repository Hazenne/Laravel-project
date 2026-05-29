<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Edit Item</h2>
                <p class="mt-1 text-sm text-gray-500">Update your product details, stock, and status.</p>
            </div>

            <a href="{{ route('seller.products.index') }}"
               class="rounded border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                Back to My Products
            </a>
        </div>
    </x-slot>

    <div class="bg-gray-50 py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <form method="POST"
                  action="{{ route('seller.products.update', $product) }}"
                  enctype="multipart/form-data"
                  class="space-y-6 rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-200">
                @csrf
                @method('PUT')

                @include('seller.products.partials.form', ['product' => $product])

                <div class="flex justify-end gap-3 border-t pt-6">
                    <a href="{{ route('seller.products.index') }}"
                       class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                        Cancel
                    </a>

                    <button class="rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">
                        Update Item
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>