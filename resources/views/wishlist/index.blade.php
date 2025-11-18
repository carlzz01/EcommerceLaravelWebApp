<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist | Bound & Beyond Stationery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* [Theme Styles] */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
        
        :root {
            --primary-color: #3b82f6; 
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
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .cta-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="antialiased">

    <header class="sticky top-0 z-50 bg-white border-b border-gray-100 shadow-md">
        {{-- Include your standard header content here (e.g., brand name, cart link, dashboard link) --}}
    </header>

    <main class="bg-gray-50 py-12 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="bg-white p-6 sm:p-8 rounded-xl shadow-lg border-t-4 border-red-500 mb-10">
                <h1 class="text-3xl font-extrabold text-gray-900 mb-2 flex items-center">
                    <i data-lucide="heart" class="w-8 h-8 text-red-500 mr-3"></i> My Wishlist
                </h1>
                <p class="text-gray-600">
                    Your collection of favorite items. Move them to your cart when you're ready to buy!
                </p>
            </div>

            {{-- Use products provided by WishlistController (paginated) --}}
            @php
                $wishlistItems = $products ?? collect();
            @endphp

            @if ($wishlistItems->isEmpty())
                <div class="text-center py-16 bg-white rounded-xl shadow-lg border border-gray-100">
                    <i data-lucide="heart" class="w-16 h-16 mx-auto text-gray-400 mb-4"></i>
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Your wishlist is empty.</h2>
                    <p class="text-gray-600 mb-6">Start saving your favorite items now!</p>
                    <a href="{{ route('shop.index') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-bold rounded-xl cta-button hover:bg-blue-700">
                        Explore Shop
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 gap-6">
                    
                    @foreach ($wishlistItems as $product)
                        <div class="flex flex-col sm:flex-row items-start sm:items-center bg-white p-4 sm:p-6 rounded-xl shadow-md border border-gray-100">
                            
                            <div class="flex-shrink-0 w-20 h-20 sm:w-24 sm:h-24 mr-4 bg-gray-100 rounded-lg overflow-hidden">
                                {{-- Display actual product image from storage or placeholder --}}
                                @if(isset($product->image) && $product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="object-cover w-full h-full">
                                @else
                                    <img src="https://placehold.co/100x100/D1D5DB/1F2937?text={{ urlencode($product->name) }}" alt="{{ $product->name }}" class="object-cover w-full h-full">
                                @endif
                            </div>
                            
                            <div class="flex-grow space-y-1 mt-3 sm:mt-0 pr-4">
                                <h3 class="text-lg font-bold text-gray-900 line-clamp-2">
                                    <a href="{{ route('shop.show', ['product' => $product->id]) }}" class="hover:text-red-500 transition duration-150">
                                        {{ $product->name }}
                                    </a>
                                </h3>
                                <p class="text-xl font-extrabold text-red-600">${{ number_format($product->price, 2) }}</p>
                                
                                <p class="text-sm">
                                    @if ($product->stock > 0)
                                        <span class="text-green-600 flex items-center">
                                            <i data-lucide="check-circle" class="w-4 h-4 mr-1"></i> In Stock
                                        </span>
                                    @else
                                        <span class="text-red-500 flex items-center">
                                            <i data-lucide="x-circle" class="w-4 h-4 mr-1"></i> Out of Stock
                                        </span>
                                    @endif
                                </p>
                            </div>

                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center space-y-3 sm:space-y-0 sm:space-x-4 mt-4 sm:mt-0 w-full sm:w-auto">
                                
                                {{-- 1. Move to Cart Form (Only if in stock) --}}
                                @if ($product->stock > 0)
                                    <form action="{{ route('cart.add', ['product' => $product->id]) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white font-semibold text-sm rounded-lg cta-button hover:bg-blue-700">
                                            <i data-lucide="shopping-cart" class="w-4 h-4 mr-2"></i> Add to Cart
                                        </button>
                                    </form>
                                @else
                                    <button disabled class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2 bg-gray-300 text-gray-600 font-semibold text-sm rounded-lg cursor-not-allowed">
                                        <i data-lucide="slash" class="w-4 h-4 mr-2"></i> Out of Stock
                                    </button>
                                @endif


                                {{-- 2. Remove from Wishlist Form --}}
                                <form action="{{ route('wishlist.toggle', ['product' => $product->id]) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2 bg-gray-100 text-gray-700 font-semibold text-sm border border-gray-300 rounded-lg cta-button hover:bg-gray-200 hover:text-red-600">
                                        <i data-lucide="trash-2" class="w-4 h-4 mr-2"></i> Remove
                                    </button>
                                </form>
                            </div>

                        </div>
                    @endforeach

                </div>
            @endif

            <div class="mt-8 text-center">
                <a href="{{ route('shop.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold transition duration-150 flex items-center justify-center">
                    <i data-lucide="arrow-left" class="w-4 h-4 mr-1"></i> Continue Browsing
                </a>
            </div>

            {{-- Pagination links for wishlist (if paginated) --}}
            @if(method_exists($wishlistItems, 'links'))
                <div class="mt-6">
                    {{ $wishlistItems->links() }}
                </div>
            @endif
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
    </script>
</body>
</html>