@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white p-6 rounded-xl shadow-md">
        <h1 class="text-2xl font-bold mb-4">Category: {{ $category->name }}</h1>
        <p class="text-sm text-gray-600 mb-4">ID: {{ $category->id }}</p>

        <div class="mb-4">
            <a href="{{ route('admin.categories.edit', ['category' => $category->id]) }}" class="inline-block px-4 py-2 bg-amber-500 text-white rounded-md">Edit</a>
            <form action="{{ route('admin.categories.destroy', ['category' => $category->id]) }}" method="POST" class="inline-block ml-2" onsubmit="return confirm('Delete this category?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3 py-2 bg-red-600 text-white rounded-md">Delete</button>
            </form>
        </div>

        <h2 class="text-lg font-semibold">Products in this category</h2>
        <ul class="mt-3 space-y-2">
            @foreach($category->products()->take(20)->get() as $product)
                <li>
                    <a href="{{ (Auth::check() && Auth::user()->isAdmin()) ? route('admin.products.show', $product->id) : route('shop.show', ['product' => $product->id]) }}" class="text-blue-600">{{ $product->name }}</a>
                </li>
            @endforeach
            @if($category->products()->count() === 0)
                <li class="text-gray-500">No products in this category.</li>
            @endif
        </ul>

        <div class="mt-6">
            <a href="{{ route('admin.categories.index') }}" class="text-blue-600">Back to categories</a>
        </div>
    </div>
</div>
@endsection
