<div>
    <label class="block text-sm font-medium text-gray-700">Category</label>
    <select name="category_id" class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
        <option value="">Select category</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $product?->category_id) == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700">Name</label>
    <input type="text" name="name" value="{{ old('name', $product?->name) }}" class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700">Description</label>
    <textarea name="description" rows="5" class="mt-1 w-full rounded-md border-gray-300 shadow-sm">{{ old('description', $product?->description) }}</textarea>
    @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <label class="block text-sm font-medium text-gray-700">Price</label>
        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product?->price) }}" class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
        @error('price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Stock</label>
        <input type="number" min="0" name="stock" value="{{ old('stock', $product?->stock ?? 0) }}" class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
        @error('stock') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-gray-700">Product Image</label>

    @if ($product?->image)
        <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="mt-3 h-32 w-32 rounded-md object-cover">
    @endif

    <input type="file" name="image" accept="image/*" class="mt-3 block w-full text-sm text-gray-700">
    @error('image') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>