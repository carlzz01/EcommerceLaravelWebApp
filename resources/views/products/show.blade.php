<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name ?? 'Product Detail' }} | Bound & Beyond</title>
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
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
            <div class="text-2xl font-extrabold text-blue-800 tracking-wider">
                <a href="#">BOUND & BEYOND</a>
            </div>
            
            <nav class="hidden md:flex flex-grow justify-center space-x-8 text-gray-600 font-medium">
                <a href="{{ route('dashboard') }}" class="hover:text-blue-600 transition duration-150">Dashboard</a>
                <a href="{{ route('shop.index') }}" class="hover:text-blue-600 transition duration-150">Shop</a>
                <a href="{{ route('admin.products.index') }}" class="text-blue-600 font-bold transition duration-150 border-b-2 border-blue-600">Products</a>
                <a href="{{ route('admin.categories.index') }}" class="hover:text-blue-600 transition duration-150">Categories</a>
                <a href="{{ route('newarrivals.index') }}" class="hover:text-blue-600 transition duration-150">New Arrivals</a>
                <a href="{{ route('aboutus.index') }}" class="hover:text-blue-600 transition duration-150">About Us</a>
                <a href="{{ route('contact.index') }}" class="hover:text-blue-600 transition duration-150">Contact</a>
            </nav>

            <div class="flex items-center space-x-4 ml-8"> 
                <a href="{{ route('cart.index') }}" class="relative text-gray-600 hover:text-blue-600 transition duration-150 p-2 rounded-full">
                    <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                    <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">3</span>
                </a>
                <button id="mobile-menu-button" class="md:hidden text-gray-600 hover:text-blue-600 transition duration-150 p-2 rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
        
        <div id="mobile-menu" class="hidden md:hidden bg-white shadow-lg border-t border-gray-100 py-2 w-full">
            </div>
    </header>
    <main class="bg-gray-50">
        @php
            // Only use placeholder product data when a real $product is not provided
            if (!isset($product) || empty($product)) {
                // Since this view is for 'products.show', $product should always be provided by the controller. 
                // Using placeholder just to prevent fatal errors if accessed directly.
                $product = (object) [
                    'id' => 1,
                    'name' => 'Signature Fountain Pen',
                    'sku' => 'FP-001',
                    'price' => 79.99,
                    'stock' => 150,
                    // Assume the structure might be an object or a plain string
                    'category' => (object)['name' => 'Pens & Ink'], 
                    'description' => 'A classic fountain pen crafted with a weighted brass barrel and an iridium-tipped steel nib. Features a smooth, reliable ink flow, perfect for daily journaling and professional correspondence. Comes in a presentation box with a starter cartridge and converter.',
                    'material' => 'Weighted Brass, Steel Nib',
                    'image' => null, // Placeholder image for safety
                    'status' => 'In Stock',
                ];
            }
            // Normalize category to access name safely
            $categoryName = is_object($product->category) ? ($product->category->name ?? '') : ($product->category ?? '');
        @endphp

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 sm:pt-8">
            <a href="{{ route('admin.products.index') }}" class="inline-flex items-center text-sm text-blue-600 hover:text-blue-800 transition duration-150">
                <i data-lucide="arrow-left" class="w-4 h-4 mr-1"></i>
                Back to All Products
            </a>
        </div>

        <section class="py-8 sm:py-12 md:py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 bg-white p-6 rounded-xl shadow-lg border border-gray-100">
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
                    
                    <div class="lg:sticky lg:top-24">
                        <div class="bg-gray-100 rounded-xl overflow-hidden shadow-xl p-4 flex items-center justify-center">
                            {{-- START: Dynamic Image Handling --}}
                            @if(isset($product->image) && $product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" 
                                     alt="{{ $product->name }}" 
                                     class="w-full rounded-lg object-contain max-h-[28rem] lg:max-h-[32rem]">
                            @else
                                <img src="https://placehold.co/800x600/D1D5DB/1F2937?text={{ urlencode($product->name) }}" 
                                     alt="{{ $product->name }}" 
                                     class="w-full rounded-lg object-cover max-h-[28rem] lg:max-h-[32rem]">
                            @endif
                            {{-- END: Dynamic Image Handling --}}
                        </div>
                    </div>

                    <div class="space-y-6 sm:space-y-8">
                        
                        <div>
                            <span class="text-sm font-semibold uppercase text-amber-600 tracking-wider">
                                {{ $categoryName }}
                            </span>
                            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 mt-2 mb-2 sm:mb-3">{{ $product->name }}</h1>
                            <p class="text-2xl sm:text-3xl font-bold text-blue-700">${{ number_format($product->price, 2) }}</p>
                        </div>
                        
                        <div>
                            <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 border-b pb-2">Details</h3>
                            <p class="text-sm sm:text-base text-gray-600">{{ $product->description }}</p>
                        </div>
                        
                        <div class="bg-gray-50 p-4 sm:p-6 rounded-lg border border-gray-200">
                            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                <i data-lucide="info" class="w-5 h-5 mr-2 text-amber-500"></i>
                                Product Specifications
                            </h3>
                            <dl class="space-y-3">
                                <div class="flex justify-between border-b pb-2">
                                    <dt class="text-sm font-medium text-gray-600">SKU</dt>
                                    <dd class="text-sm font-semibold text-gray-900">{{ $product->sku }}</dd>
                                </div>
                                <div class="flex justify-between border-b pb-2">
                                    <dt class="text-sm font-medium text-gray-600">Material</dt>
                                    <dd class="text-sm text-gray-900">{{ $product->material }}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-sm font-medium text-gray-600">Inventory Status</dt>
                                    <dd class="text-sm font-semibold">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 rounded-full {{ $product->stock > 50 ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                            {{ $product->status }} ({{ $product->stock }} left)
                                        </span>
                                    </dd>
                                </div>
                            </dl>
                        </div>

                        <div class="pt-4 flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4">
                            {{-- FIX: Use product ID in hidden field for POST request --}}
                             <form action="{{ route('cart.add', ['product' => $product->id]) }}" method="POST" class="flex-1">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                
                            </form>

                            
                            {{-- FIX: Ensure correct route parameter for products.edit --}}
                            <a href="{{ route('admin.products.edit', ['product' => $product->id]) }}" 
                               class="flex-1 w-full inline-flex items-center justify-center px-6 py-3 sm:py-4 border border-blue-600 text-blue-600 font-bold rounded-xl hover:bg-blue-50 transition duration-150">
                                <i data-lucide="pencil" class="w-5 h-5 mr-2"></i>
                                Edit Product (Admin)
                            </a>
                        </div>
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
        
        // ** MOBILE MENU TOGGLE (copied from index) **
        const menuButton = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');

        menuButton.addEventListener('click', () => {
             // For simple toggling, this is fine
             menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>