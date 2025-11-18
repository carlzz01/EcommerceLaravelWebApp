@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Admin Dashboard</h1>

    <div class="grid grid-cols-2 gap-4">
        <div class="p-4 bg-white rounded shadow">
            <h2 class="text-lg font-semibold">Products</h2>
            <p class="text-3xl">{{ $productsCount }}</p>
            <a href="{{ route('admin.products.index') }}" class="text-blue-600 underline">Manage products</a>
        </div>

        <div class="p-4 bg-white rounded shadow">
            <h2 class="text-lg font-semibold">Categories</h2>
            <p class="text-3xl">{{ $categoriesCount }}</p>
            <a href="{{ route('admin.categories.index') }}" class="text-blue-600 underline">Manage categories</a>
        </div>
    </div>
</div>
@endsection
