<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category | Bound & Beyond</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* Configure Tailwind to use Inter font and apply subtle scrolling smoothness */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
        
        :root {
            --primary-color: #3b82f6; /* Blue 500 */
            --accent-color: #f59e0b;  /* Amber 500 (Pencil/Wood accent) */
            --text-color: #1f2937;    /* Gray 800 */
            --bg-color: #f9fafb;      /* Gray 50 (Paper White) */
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
                <a href="{{ route('admin.products.index') }}" class="hover:text-blue-600 transition duration-150">Products</a>
                <a href="{{ route('admin.categories.index') }}" class="text-blue-600 font-bold transition duration-150 border-b-2 border-blue-600">Categories</a>
                <a href="{{ route('newarrivals.index') }}" class="hover:text-blue-600 transition duration-150">New Arrivals</a>
                <a href="{{ route('aboutus.index') }}" class="hover:text-blue-600 transition duration-150">About Us</a>
                <a href="{{ route('contact.index') }}" class="hover:text-blue-600 transition duration-150">Contact</a>
            </nav>

            {{-- Search & Cart --}}
            <div class="flex items-center space-x-4 ml-8"> 
                {{-- Search Form --}}
                <form action="{{ route('shop.index') }}" method="GET" class="relative hidden md:block">
                    <input type="text" name="search" placeholder="Search products..." 
                            class="border border-gray-300 rounded-full py-2 pl-4 pr-10 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 w-48"/>
                    <button type="submit" class="absolute right-0 top-0 mt-2 mr-3 text-gray-600 hover:text-blue-600">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </button>
                </form>

                {{-- Cart --}}
                <a href="{{ route('cart.index') }}" class="relative text-gray-600 hover:text-blue-600 transition duration-150 p-2 rounded-full">
                    <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                    <span class="absolute top-0 right-0 h-3 w-3 bg-red-500 rounded-full text-xs text-white flex items-center justify-center">
                        {{-- Optional: Add cart count here --}}
                    </span>
                </a>

                {{-- Mobile Menu Button --}}
                <button id="mobile-menu-button" class="md:hidden text-gray-600 hover:text-blue-600 transition duration-150 p-2 rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden bg-white shadow-lg border-t border-gray-100 py-2 w-full">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <form action="{{ route('shop.index') }}" method="GET" class="relative block px-4 py-2">
                    <input type="text" name="search" placeholder="Search products..." 
                           class="w-full border border-gray-300 rounded-lg py-2 pl-4 pr-10 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150"/>
                    <button type="submit" class="absolute right-0 top-0 mt-4 mr-5 text-gray-600 hover:text-blue-600">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </button>
                </form>
                <hr class="border-gray-100 mx-4">
                
                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Dashboard</a>
                <a href="{{ route('shop.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Shop</a>
                <a href="{{ route('admin.products.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Products</a>
                <a href="{{ route('admin.categories.index') }}" class="block px-4 py-2 text-blue-600 font-bold bg-blue-50 rounded-md">Categories</a>
                <a href="{{ route('newarrivals.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">New Arrivals</a>
                <a href="{{ route('aboutus.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">About Us</a>
                <a href="{{ route('contact.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Contact</a>
            </div>
        </div>
    </header>
    
    <main class="py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex items-center justify-between mb-8">
                <h1 class="text-3xl font-extrabold text-gray-900 flex items-center">
                    <i data-lucide="folder-pen" class="w-8 h-8 mr-3 text-blue-600"></i>
                    Edit Category: {{ $category->name }}
                </h1>
                <a href="{{ route('admin.categories.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center transition duration-150">
                    <i data-lucide="arrow-left" class="w-4 h-4 mr-1"></i>
                    Back to Categories
                </a>
            </div>

            <div class="bg-white p-8 rounded-xl shadow-2xl border border-gray-100">
                <p class="text-gray-600 mb-6 border-b pb-4">
                    Update the name and properties for this product category.
                </p>

                <form action="{{ route('admin.categories.update', ['category' => $category->id]) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT') 

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Category Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150 placeholder-gray-400 text-lg @error('name') border-red-500 @enderror">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="item_count" class="block text-sm font-medium text-gray-700 mb-2">Total Items in Category (Read-only)</label>
                        <input type="number" id="item_count" name="item_count" value="{{ $category->products_count ?? $category->products()->count() }}" readonly 
                                class="w-full px-4 py-3 border border-gray-300 bg-gray-100 rounded-lg transition duration-150 text-lg cursor-not-allowed">
                        <p class="mt-1 text-xs text-gray-500">This count is automatically updated based on linked products.</p>
                    </div>

                    <div>
                        <label for="icon" class="block text-sm font-medium text-gray-700 mb-2">Icon (Optional)</label>
                        <div class="flex items-center space-x-4">
                            <div class="p-3 bg-amber-100 text-amber-600 rounded-lg border border-amber-200">
                                <i data-lucide="{{ $category->icon ?? 'bookmark' }}" class="w-6 h-6"></i>
                            </div>
                            <input type="text" id="icon" name="icon" value="{{ old('icon', $category->icon ?? '') }}"
                                    class="flex-grow px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150 placeholder-gray-400 @error('icon') border-red-500 @enderror">
                        </div>
                        @error('icon')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Enter a Lucide icon name (e.g., 'book-open-text').</p>
                    </div>

                    <div class="flex justify-end pt-4 space-x-4">
                        <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center px-6 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition duration-150">
                            <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i>
                            Cancel
                        </a>
                        <button type="submit" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-bold rounded-xl cta-button hover:bg-blue-700">
                            <i data-lucide="save" class="w-5 h-5 mr-2"></i>
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <footer class="bg-gray-900 text-white mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 border-b border-gray-700 pb-8 mb-8">
                <div>
                    <h5 class="text-xl font-extrabold mb-4 text-blue-300">Bound & Beyond</h5>
                    <p class="text-sm text-gray-400">Your source for premium, inspiring office stationery.</p>
                </div>

                <div>
                    <h6 class="font-semibold mb-4 text-gray-200">Shop</h6>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-blue-400 transition">Best Sellers</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition">Pens & Ink</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition">Paper Goods</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition">Desk Accessories</a></li>
                    </ul>
                </div>

                <div>
                    <h6 class="font-semibold mb-4 text-gray-200">Company</h6>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="{{ route('aboutus.index') }}" class="hover:text-blue-400 transition">About Us</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition">Careers</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition">Terms of Service</a></li>
                    </ul>
                </div>

                <div>
                    <h6 class="font-semibold mb-4 text-gray-200">Support</h6>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li>Email: support@boundbeyond.com</li>
                        <li><a href="#" class="hover:text-blue-400 transition">FAQs</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition">Returns & Exchanges</a></li>
                    </ul>
                </div>
            </div>

            <div class="text-center text-sm text-gray-500 pt-4">
                &copy; 2025 Bound & Beyond. All rights reserved.
            </div>
        </div>
    </footer>

    <script>
        lucide.createIcons();
        
        // ** JAVASCRIPT PARA SA MOBILE MENU TOGGLE **
        const button = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');

        button.addEventListener('click', () => {
            // I-toggle ang 'hidden' class para ipakita o itago ang menu
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>