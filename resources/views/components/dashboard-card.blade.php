@props(['label', 'value'])

<div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-200 transition hover:shadow-md">
    <p class="text-sm font-medium text-gray-500">{{ $label }}</p>
    <p class="mt-2 text-3xl font-bold text-gray-900">{{ $value }}</p>
</div>