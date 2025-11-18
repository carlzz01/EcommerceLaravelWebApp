<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Inventory | Bound & Beyond</title>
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
                <form action="{{ route('shop.index') }}" method="GET" class="relative hidden md:block">
                    <input type="text" name="search" placeholder="Search products..." class="border border-gray-300 rounded-full py-2 pl-4 pr-10 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 w-48"/>
                    <button type="submit" class="absolute right-0 top-0 mt-2 mr-3 text-gray-600 hover:text-blue-600">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </button>
                </form>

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
                    <input type="text" name="search" placeholder="Search products..." class="w-full border border-gray-300 rounded-lg py-2 pl-4 pr-10 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150"/>
                    <button type="submit" class="absolute right-0 top-0 mt-4 mr-5 text-gray-600 hover:text-blue-600">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </button>
                </form>
                <hr class="border-gray-100 mx-4">
                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Dashboard</a>
                <a href="{{ route('shop.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Shop</a>
                <a href="{{ route('admin.products.index') }}" class="block px-4 py-2 text-blue-600 font-bold bg-blue-50 rounded-md">Products</a>
                <a href="{{ route('admin.categories.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Categories</a>
                <a href="{{ route('newarrivals.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">New Arrivals</a>
                <a href="{{ route('aboutus.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">About Us</a>
                <a href="{{ route('contact.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Contact</a>
            </div>
        </div>
    </header>

    <main>
        <section class="bg-blue-50 py-12 md:py-16 text-center border-b border-blue-100">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <p class="text-sm font-semibold uppercase text-blue-600 mb-2 tracking-widest">Inventory Management</p>
                <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-900 mb-4">
                    All Products ({{ count($products ?? ['a','b','c']) }}pages)
                </h1>
                <p class="text-base sm:text-lg text-gray-600">
                    A comprehensive overview of your stationery collection, ready for review and update.
                </p>
            </div>
        </section>

        <section class="py-12 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                @if(session('success'))
                    <div class="mb-4">
                        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded">
                            {{ session('success') }}
                        </div>
                    </div>
                @endif
                
                <div class="flex justify-end items-center mb-6 sm:mb-8">
                    <a href="{{ route('admin.products.create') }}" class="inline-flex items-center px-4 py-2 sm:px-6 sm:py-3 bg-amber-500 text-white font-semibold rounded-xl cta-button hover:bg-amber-600 text-sm">
                        <i data-lucide="package-plus" class="w-4 h-4 mr-2"></i>
                        <span class="hidden sm:inline">Add New Product</span>
                        <span class="sm:hidden">Add Product</span>
                    </a>
                </div>

                <div class="bg-gray-50 border border-gray-100 rounded-xl shadow-lg overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Image</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Product Name</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider hidden sm:table-cell">SKU</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Price</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider hidden sm:table-cell">Stock</th>
                                <th scope="col" class="relative px-6 py-3"><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            {{-- Use products provided by the controller. Support both Eloquent collections and fallback arrays. --}}
                            @if($products->count() > 0)
                                @foreach ($products as $product)
                                    @php
                                        // Normalise product fields whether $product is a model or array
                                        $pid = $product->id ?? $product['id'] ?? null;
                                        $pname = $product->name ?? $product['name'] ?? '';
                                        $psku = $product->sku ?? $product['sku'] ?? '';
                                        $pprice = $product->price ?? $product['price'] ?? 0;
                                        $pstock = $product->stock ?? $product['stock'] ?? 0;
                                        $pcategory = $product->category->name ?? $product['category'] ?? '';
                                    @endphp

                                    <tr class="hover:bg-blue-50 transition duration-100">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex-shrink-0 h-8 w-8 sm:h-10 sm:w-10 bg-gray-200 rounded-md">
                                                @if(isset($product->image) || isset($product['image']))
                                                    <img src="{{ isset($product->image) ? asset('storage/' . $product->image) : asset('storage/' . ($product['image'] ?? '')) }}" alt="{{ $pname }}" class="h-full w-full object-cover rounded-md" />
                                                @else
                                                    [Img]
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $pname }}
                                            <p class="text-xs text-gray-500 sm:hidden mt-1">{{ $psku }}</p>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 hidden sm:table-cell">{{ $psku }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-semibold">${{ number_format($pprice, 2) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm hidden sm:table-cell">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $pstock > 100 ? 'bg-green-100 text-green-800' : ($pstock > 50 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                                {{ $pstock }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <div class="flex space-x-3 justify-end">
                                                @if($pid)
                                                    <a href="{{ route('admin.products.show', $pid) }}" class="text-blue-600 hover:text-blue-900 flex items-center">
                                                        <i data-lucide="eye" class="w-4 h-4 inline-block mr-1"></i>
                                                        <span class="hidden sm:inline">View</span>
                                                    </a>
                                                    <a href="{{ route('admin.products.edit', $pid) }}" class="text-amber-600 hover:text-amber-900 flex items-center">
                                                        <i data-lucide="pencil" class="w-4 h-4 inline-block mr-1"></i>
                                                        <span class="hidden sm:inline">Edit</span>
                                                    </a>
                                                    {{-- Add/Remove from New Arrivals --}}
                                                    <form action="{{ route('newarrivals.add', $pid) }}" method="POST" class="inline-block">
                                                        @csrf
                                                        <button type="submit" class="ml-2 inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-xs font-semibold rounded-md hover:bg-blue-700">
                                                            @if(isset($product->is_featured) && $product->is_featured)
                                                                <i data-lucide="x" class="w-3 h-3 mr-2"></i>
                                                                <span>Remove from New Arrivals</span>
                                                            @else
                                                                <i data-lucide="plus" class="w-3 h-3 mr-2"></i>
                                                                <span>Add to New Arrivals</span>
                                                            @endif
                                                        </button>
                                                    </form>
                                                @else
                                                    {{-- Fallback: if no id (unexpected), link to create page --}}
                                                    <a href="{{ route('admin.products.create') }}" class="text-gray-500 hover:text-gray-700 flex items-center">
                                                        <i data-lucide="plus-circle" class="w-4 h-4 inline-block mr-1"></i>
                                                        <span class="hidden sm:inline">Create</span>
                                                    </a>
                                                @endif

                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="6" class="text-center py-6 text-gray-500">No products found.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                {{-- Pagination Links --}}
                <div class="mt-8 flex justify-center">
                    {{ $products->links() }}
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