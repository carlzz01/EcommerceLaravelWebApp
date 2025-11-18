<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Categories | Bound & Beyond</title>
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

    <main>
        <section class="bg-blue-50 py-16 md:py-20 text-center border-b border-blue-100">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <p class="text-sm font-semibold uppercase text-blue-600 mb-2 tracking-widest">Explore & Organize</p>
                <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">
                    Product Categories
                </h1>
                <p class="text-lg text-gray-600">
                    Discover our full range of stationery essentials, organized by category to make finding your next perfect item easy and efficient.
                </p>
            </div>
        </section>

        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <div class="flex justify-between items-center mb-10 border-b pb-4">
                    <h2 class="text-3xl font-bold text-gray-800">All Categories</h2>
                    <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center px-6 py-2 bg-amber-500 text-white font-semibold rounded-xl cta-button hover:bg-amber-600 text-sm">
                        <i data-lucide="plus-circle" class="w-4 h-4 mr-2"></i>
                        Add New Category
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                    
                    @forelse($categories as $category)
                        <div class="bg-gray-50 border border-gray-200 rounded-xl shadow-md p-6 hover:shadow-lg transition duration-300 transform hover:scale-[1.02]">
                            <div class="flex justify-between items-start mb-4">
                                <i data-lucide="layers" class="w-8 h-8 text-amber-500"></i>
                                <span class="text-xs font-medium px-3 py-1 bg-blue-100 text-blue-700 rounded-full">{{ $category->products_count ?? 0 }} Items</span>
                            </div>
                            
                            <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $category->name }}</h3>
                            
                            <div class="mt-4 flex items-center space-x-3 text-sm">
                                {{-- Link to shop filtered by category id --}}
                                <a href="{{ route('shop.index', ['category' => $category->id]) }}" 
                                   class="text-blue-600 hover:text-blue-800 font-medium flex items-center">
                                    View Products
                                    <i data-lucide="arrow-right" class="w-4 h-4 ml-1"></i>
                                </a>

                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="text-gray-500 hover:text-gray-700 flex items-center">
                                    <i data-lucide="edit-3" class="w-4 h-4 mr-1"></i>
                                    Edit
                                </a>

                                {{-- Remove category form --}}
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this category?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 flex items-center">
                                        <i data-lucide="trash-2" class="w-4 h-4 mr-1"></i>
                                        Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="lg:col-span-4 text-center py-10 border border-dashed border-gray-300 rounded-xl bg-gray-50">
                            <i data-lucide="folder-open" class="w-10 h-10 text-gray-400 mx-auto mb-3"></i>
                            <p class="text-lg text-gray-600">No categories found yet.</p>
                            <p class="text-gray-500">Start by adding your first product category.</p>
                        </div>
                    @endforelse

                    {{-- Placeholder for if no categories exist --}}
                    {{-- @if (count($categories) === 0)
                        <div class="lg:col-span-4 text-center py-10 border border-dashed border-gray-300 rounded-xl bg-gray-50">
                            <i data-lucide="folder-open" class="w-10 h-10 text-gray-400 mx-auto mb-3"></i>
                            <p class="text-lg text-gray-600">No categories found yet.</p>
                            <p class="text-gray-500">Start by adding your first product category.</p>
                        </div>
                    @endif --}}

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
            // I-toggle ang 'hidden' class para ipakita o itago ang menu
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>