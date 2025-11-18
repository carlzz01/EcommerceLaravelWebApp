@props(['product'])


<div class="bg-white rounded-lg shadow hover:shadow-lg overflow-hidden">
@php
	$productShowRoute = (Auth::check() && Auth::user()->isAdmin()) ? route('admin.products.show', $product->id) : route('shop.show', ['product' => $product->id]);
@endphp
<a href="{{ $productShowRoute }}">
<div class="w-full h-32 md:h-40 bg-gray-100">
<img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-32 md:h-40 object-cover">
</div>
</a>
<div class="p-4">
<div class="flex items-center justify-between">
<h3 class="font-medium text-sm">{{ $product->name }}</h3>
@if($product->is_featured)
<span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded">Featured</span>
@endif
</div>


<p class="text-sm text-gray-500 mt-1 leading-snug">{{ Str::limit($product->description, 60) }}</p>


<div class="mt-4 flex items-center justify-between">
<div class="text-lg font-semibold">₱{{ number_format($product->price, 2) }}</div>
<form method="POST" action="{{ route('cart.add', ['product' => $product->id]) }}">
@csrf
<input type="hidden" name="quantity" value="1">
<button type="submit" class="px-3 py-1 rounded bg-green-600 text-white text-sm">Add</button>
</form>
</div>
</div>
</div>