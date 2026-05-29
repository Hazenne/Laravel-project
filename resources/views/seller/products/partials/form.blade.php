<div>
    <label for="category_id" class="block text-sm font-medium text-gray-700">Category</label>

    <select
        id="category_id"
        name="category_id"
        class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
        required
    >
        <option value="">Select category</option>

        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $product?->category_id) == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    @error('category_id')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="name" class="block text-sm font-medium text-gray-700">Product Name</label>

    <input
        id="name"
        type="text"
        name="name"
        value="{{ old('name', $product?->name) }}"
        class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
        required
    >

    @error('name')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>

    <textarea
        id="description"
        name="description"
        rows="5"
        class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
    >{{ old('description', $product?->description) }}</textarea>

    @error('description')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="grid gap-6 sm:grid-cols-2">
    <div>
        <label for="price" class="block text-sm font-medium text-gray-700">Price</label>

        <input
            id="price"
            type="number"
            step="0.01"
            min="1"
            name="price"
            value="{{ old('price', $product?->price) }}"
            class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
            required
        >

        @error('price')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="stock" class="block text-sm font-medium text-gray-700">Stock</label>

        <input
            id="stock"
            type="number"
            min="0"
            name="stock"
            value="{{ old('stock', $product?->stock ?? 0) }}"
            class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
            required
        >

        @error('stock')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<div>
    <label for="status" class="block text-sm font-medium text-gray-700">Status</label>

    <select
        id="status"
        name="status"
        class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
        required
    >
        <option value="active" @selected(old('status', $product?->status ?? 'active') === 'active')>Active</option>
        <option value="draft" @selected(old('status', $product?->status) === 'draft')>Draft</option>
        <option value="inactive" @selected(old('status', $product?->status) === 'inactive')>Inactive</option>
    </select>

    @error('status')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="image" class="block text-sm font-medium text-gray-700">Product Image</label>

    @if ($product?->image)
        <div class="mt-3">
            <img src="{{ asset('storage/'.$product->image) }}"
                 alt="{{ $product->name }}"
                 class="h-32 w-32 rounded-md object-cover ring-1 ring-gray-200">
        </div>
    @endif

    <input
        id="image"
        type="file"
        name="image"
        accept="image/*"
        class="mt-3 block w-full text-sm text-gray-700"
    >

    @error('image')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>