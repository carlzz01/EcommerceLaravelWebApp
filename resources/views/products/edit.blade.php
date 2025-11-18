<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | Bound & Beyond</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* [Theme Styles] */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
        
        :root {
            --primary-color: #3b82f6; 
            --accent-color: #f59e0b; 
            --text-color: #1f2937; 
            --bg-color: #f9fafb;     
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            line-height: 1.6;
        }

        .cta-button {
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>
<body class="antialiased">

    @php
        // Only use placeholder when controller did not provide a $product
        if (!isset($product) || empty($product)) {
            $product = (object) [
                'id' => null,
                'name' => 'A5 Luxury Sketchbook',
                'sku' => 'SB-012',
                'price' => 24.50,
                'stock' => 85,
                'category_id' => 1,
                'description' => 'A premium A5 sketchbook featuring 160 GSM, acid-free paper, perfect for various media including pen and light watercolor. Bound with a durable linen cover for maximum longevity.',
                'image' => null,
            ];
        }

        // Compute current image URL safely
        $currentImageUrl = null;
        if (isset($product->image) && $product->image) {
            $currentImageUrl = asset('storage/' . $product->image);
        } else {
            $currentImageUrl = 'https://placehold.co/100x100/FEF3C7/92400E?text=' . urlencode($product->sku ?? $product->name ?? '');
        }
    @endphp

    <header class="sticky top-0 z-50 bg-white border-b border-gray-100 shadow-md">
        </header>

    <main>
        <section class="bg-blue-50 py-12 md:py-16 text-center border-b border-blue-100">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <p class="text-sm font-semibold uppercase text-amber-600 mb-2 tracking-widest">Inventory</p>
                <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-900 mb-4">
                    Edit: {{ $product->name }}
                </h1>
                <p class="text-base sm:text-lg text-gray-600">
                    Update the details for this item in your Bound & Beyond inventory.
                </p>
            </div>
        </section>

        <section class="py-12 bg-white">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <div class="p-4 sm:p-8 border border-gray-100 rounded-xl shadow-lg bg-gray-50">
                    <h2 class="text-xl sm:text-2xl font-bold text-gray-800 mb-6 border-b pb-4">Update Product Details</h2>

                    <form action="{{ route('admin.products.update', ['product' => $product->id]) }}" method="POST" class="space-y-6" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') 

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Product Name <span class="text-red-500">*</span></label>
                                <input type="text" id="name" name="name" required 
                                        value="{{ old('name', $product->name) }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150">
                            </div>

                            <div>
                                <label for="sku" class="block text-sm font-medium text-gray-700 mb-1">SKU (Stock Keeping Unit)</label>
                                <input type="text" id="sku" name="sku" required 
                                        value="{{ old('sku', $product->sku) }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-200 cursor-not-allowed"
                                        disabled>
                            </div>
                            
                            <div>
                                <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Price ($) <span class="text-red-500">*</span></label>
                                <input type="number" step="0.01" id="price" name="price" required 
                                        value="{{ old('price', $product->price) }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150">
                            </div>

                            <div>
                                <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">Stock Quantity <span class="text-red-500">*</span></label>
                                <input type="number" id="stock" name="stock" required 
                                        value="{{ old('stock', $product->stock) }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150">
                            </div>
                        </div>

                        <div>
                            <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Category <span class="text-red-500">*</span></label>
                            <select id="category_id" name="category_id" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150">
                                <option value="" disabled>Select a Category</option>
                                @if(isset($categories) && $categories->count() > 0)
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ (old('category_id', $product->category_id ?? '') == $cat->id) ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                @else
                                    <option value="1" {{ $product->category_id == 1 ? 'selected' : '' }}>Notebooks & Journals</option>
                                    <option value="2" {{ $product->category_id == 2 ? 'selected' : '' }}>Fountain Pens</option>
                                    <option value="3" {{ $product->category_id == 3 ? 'selected' : '' }}>Desk Accessories</option>
                                @endif
                            </select>
                        </div>
                        
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Product Description</label>
                            <textarea id="description" name="description" rows="4"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150"
                                    placeholder="Write a detailed description of the product features, materials, and benefits.">{{ old('description', $product->description) }}</textarea>
                        </div>

                        <div class="border border-gray-200 p-4 rounded-lg bg-white">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Product Image</label>
                            
                            <div class="flex items-center space-x-4 mb-3">
                                <img src="{{ $product->current_image_url }}" alt="Current Product Image" class="w-16 h-16 object-cover rounded-lg border border-gray-300">
                                <p class="text-sm text-gray-600">Current Image</p>
                            </div>

                            <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Replace Image (Optional)</label>
                            <input type="file" id="image" name="image" accept="image/*"
                                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"/>
                        </div>
                        
                        <hr class="border-gray-200 pt-4">

                        <div class="flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0 sm:space-x-4">
                             <a href="{{ route('admin.products.show', ['product' => $product->id]) }}" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 border border-gray-300 text-gray-700 font-semibold rounded-xl hover:bg-gray-100 transition duration-150">
                                <i data-lucide="x" class="w-4 h-4 mr-2"></i>
                                Cancel
                            </a>
                            <div class="flex space-x-4 w-full sm:w-auto">
                                <button type="submit" class="inline-flex items-center px-8 py-3 bg-blue-600 text-white font-bold rounded-xl cta-button hover:bg-blue-700">
                                    <i data-lucide="save" class="w-5 h-5 mr-2"></i>
                                    Update Product
                                </button>
                            </div>
                        </div>
                    </form>

                    {{-- Delete form moved outside the update form to avoid nested forms --}}
                    <div class="mt-4">
                        <form action="{{ route('admin.products.destroy', ['product' => $product->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product? This action cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-6 py-3 bg-red-500 text-white font-bold rounded-xl cta-button hover:bg-red-600">
                                <i data-lucide="trash" class="w-5 h-5 mr-2"></i>
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
    <footer class="bg-gray-100 text-gray-600 text-sm py-2 text-center mt-8">
    Bound & Beyond Admin Panel — v1.0 — &copy; {{ date('Y') }}
</footer>

    <script>
        lucide.createIcons();
        
        // ** JAVASCRIPT PARA SA MOBILE MENU TOGGLE **
        const button = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');

        button.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>