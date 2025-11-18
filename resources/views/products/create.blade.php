<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Product | Bound & Beyond</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* [Theme Styles] (Same as before) */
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

    <header class="sticky top-0 z-50 bg-white border-b border-gray-100 shadow-md">
        </header>

    <main>
        <section class="bg-blue-50 py-12 md:py-16 text-center border-b border-blue-100">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <p class="text-sm font-semibold uppercase text-amber-600 mb-2 tracking-widest">Inventory</p>
                <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-900 mb-4">
                    Add a New Product
                </h1>
                <p class="text-base sm:text-lg text-gray-600">
                    Fill out the details below to add a new item to the Bound & Beyond collection.
                </p>
            </div>
        </section>

        <section class="py-12 bg-white">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <div class="p-4 sm:p-8 border border-gray-100 rounded-xl shadow-lg bg-gray-50">
                    <h2 class="text-xl sm:text-2xl font-bold text-gray-800 mb-6 border-b pb-4">Product Information</h2>

                    <form action="{{ route('admin.products.store') }}" method="POST" class="space-y-6" enctype="multipart/form-data">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Product Name <span class="text-red-500">*</span></label>
                                <input type="text" id="name" name="name" required value="{{ old('name') }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150"
                                        placeholder="Minimalist Leather Journal">
                            </div>

                            <div>
                                <label for="sku" class="block text-sm font-medium text-gray-700 mb-1">SKU (Stock Keeping Unit) <span class="text-red-500">*</span></label>
                                <input type="text" id="sku" name="sku" required value="{{ old('sku') }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150"
                                        placeholder="JL-M001-BLK">
                            </div>
                            
                            <div>
                                <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Price ($) <span class="text-red-500">*</span></label>
                                <input type="number" step="0.01" id="price" name="price" required value="{{ old('price') }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150"
                                        placeholder="34.99">
                            </div>

                            <div>
                                <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">Stock Quantity <span class="text-red-500">*</span></label>
                                <input type="number" id="stock" name="stock" required value="{{ old('stock') }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150"
                                        placeholder="150">
                            </div>      
                        </div>

                        <div>
    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Category <span class="text-red-500">*</span></label>
    <select id="category_id" name="category_id" required
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150">
        
        <option value="" disabled {{ old('category_id') ? '' : 'selected' }}>Select a Category</option>

        {{-- SIMULA NG DYNAMIC LOOP --}}
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
        {{-- WAKAS NG DYNAMIC LOOP --}}

    </select>
    {{-- Optional: Magdagdag ng error handling para sa validation --}}
    @error('category_id')
        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
    @enderror
</div>
                        
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Product Description</label>
                            <textarea id="description" name="description" rows="4"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150"
                                    placeholder="Write a detailed description of the product features, materials, and benefits.">{{ old('description') }}</textarea>
                        </div>

                        <div>
                            <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Product Image</label>
                            <input type="file" id="image" name="image" accept="image/*"
                                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"/>
                        </div>
                        
                        <hr class="border-gray-200 pt-4">

                        <div class="flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0 sm:space-x-4">
                             <a href="{{ route('admin.products.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 border border-gray-300 text-gray-700 font-semibold rounded-xl hover:bg-gray-100 transition duration-150">
                                <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i>
                                Back to Inventory
                            </a>

                            <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3 bg-blue-600 text-white font-bold rounded-xl cta-button hover:bg-blue-700">
                                <i data-lucide="plus" class="w-5 h-5 mr-2"></i>
                                Save New Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </main>
    
    <footer class="bg-gray-100 text-gray-600 text-sm py-2 text-center mt-8">
    Bound & Beyond Admin Panel — v1.0 — &copy; {{ date('Y') }}
</footer>

    <script>
        lucide.createIcons();
        // ... Mobile menu script (Copy from product.index)
    </script>
</body>
</html>