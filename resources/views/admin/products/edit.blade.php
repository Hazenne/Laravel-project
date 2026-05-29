<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Edit Product</h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="space-y-6 rounded-lg bg-white p-6 shadow-sm">
                @csrf
                @method('PUT')

                @include('admin.products.partials.form', ['product' => $product])

                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.products.index') }}" class="rounded-md border px-4 py-2 text-sm text-gray-700">
                        Cancel
                    </a>

                    <button class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                        Update Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
