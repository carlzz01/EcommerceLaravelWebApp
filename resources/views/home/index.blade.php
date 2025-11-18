<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bound & Beyond | Office Stationery Store</title>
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
                <a href="{{ (Auth::check() && Auth::user()->isAdmin()) ? route('admin.products.index') : route('shop.index') }}" class="hover:text-blue-600 transition duration-150">Products</a>
                <a href="{{ (Auth::check() && Auth::user()->isAdmin()) ? route('admin.categories.index') : route('shop.index') }}" class="hover:text-blue-600 transition duration-150">Categories</a>
                <a href="{{ route('newarrivals.index') }}" class="text-blue-600 font-bold transition duration-150 border-b-2 border-blue-600">New Arrivals</a>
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
                    @php
                        $cartCount = \Darryldecode\Cart\Facades\CartFacade::getContent()->count();
                    @endphp
                    @if($cartCount > 0)
                        <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">{{ $cartCount }}</span>
                    @endif
                </a>
                <a href="{{ route('wishlist.index') }}" class="relative text-gray-600 hover:text-pink-600 transition duration-150 p-2 rounded-full">
                    <i data-lucide="heart" class="w-5 h-5"></i>
                    @auth
                        @php $wishlistCount = auth()->user()->wishlist()->count(); @endphp
                        @if($wishlistCount > 0)
                            <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-pink-600 rounded-full">{{ $wishlistCount }}</span>
                        @endif
                    @endauth
                </a>

                {{-- Mobile Menu Button - FIXED WITH STANDARD SVG --}}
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
                <a href="{{ (Auth::check() && Auth::user()->isAdmin()) ? route('admin.products.index') : route('shop.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Products</a>
                <a href="{{ (Auth::check() && Auth::user()->isAdmin()) ? route('admin.categories.index') : route('shop.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Categories</a>
                <a href="{{ route('newarrivals.index') }}" class="block px-4 py-2 text-blue-600 font-bold bg-blue-50 rounded-md">New Arrivals</a>
                <a href="{{ route('aboutus.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">About Us</a>
                <a href="{{ route('contact.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Contact</a>
            </div>
        </div>
    </header>

    <main>
        <section class="relative bg-white py-16 md:py-24 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 text-center md:text-left mb-10 md:mb-0">
                    <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold leading-tight text-gray-900 mb-4">
                        Elevate Your Workspace.
                    </h1>
                    <p class="text-xl md:text-2xl text-gray-500 mb-8 max-w-lg mx-auto md:mx-0">
                        Discover premium tools for focus, creativity, and organization.
                    </p>
                    <a href="#shop" class="inline-block px-10 py-4 bg-blue-600 text-white font-semibold rounded-xl cta-button hover:bg-blue-700">
                        Explore Our Collections
                    </a>
                    <div class="mt-6 flex justify-center md:justify-start space-x-4 text-sm text-gray-400">
                        <span>• Free Shipping Over $50</span>
                        <span>• 30-Day Returns</span>
                    </div>
                </div>

                <div class="md:w-1/2 flex justify-center">
                    <img src="https://placehold.co/600x400/D4E0E8/2A3F54?text=Premium+Stationery+Kit" 
                            alt="A clean, organized desk with notebooks, pens, and a wooden organizer" 
                            class="w-full max-w-md lg:max-w-lg rounded-2xl shadow-xl transform hover:scale-[1.02] transition duration-500 ease-in-out">
                </div>
            </div>
        </section>

        <section id="shop" class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Shop By Category</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    
                    <a href="#" class="group block bg-white rounded-xl shadow-lg hover:shadow-2xl transition duration-300 overflow-hidden transform hover:-translate-y-1">
                        <img src="https://placehold.co/600x400/E5E7EB/4B5563?text=Notebooks" 
                                alt="Stack of minimalist notebooks" 
                                class="w-full h-48 object-cover object-center group-hover:opacity-85 transition duration-300">
                        <div class="p-6 text-center">
                            <h3 class="text-xl font-semibold mb-1 text-gray-800">Notebooks & Journals</h3>
                            <p class="text-sm text-gray-500">Boundless pages for every idea.</p>
                        </div>
                    </a>

                    <a href="#" class="group block bg-white rounded-xl shadow-lg hover:shadow-2xl transition duration-300 overflow-hidden transform hover:-translate-y-1">
                        <img src="https://placehold.co/600x400/FEF3C7/92400E?text=Fountain+Pen" 
                                alt="Elegant fountain pen on a piece of paper" 
                                class="w-full h-48 object-cover object-center group-hover:opacity-85 transition duration-300">
                        <div class="p-6 text-center">
                            <h3 class="text-xl font-semibold mb-1 text-gray-800">Premium Writing Tools</h3>
                            <p class="text-sm text-gray-500">Ink flows effortlessly, ideas follow.</p>
                        </div>
                    </a>

                    <a href="#" class="group block bg-white rounded-xl shadow-lg hover:shadow-2xl transition duration-300 overflow-hidden transform hover:-translate-y-1">
                        <img src="https://placehold.co/600x400/D1D5DB/1F2937?text=Desk+Organizer" 
                                alt="Modular desk organization system" 
                                class="w-full h-48 object-cover object-center group-hover:opacity-85 transition duration-300">
                        <div class="p-6 text-center">
                            <h3 class="text-xl font-semibold mb-1 text-gray-800">Tidy Desk Solutions</h3>
                            <p class="text-sm text-gray-500">Maximize focus, minimize clutter.</p>
                        </div>
                    </a>

                </div>
            </div>
        </section>

        <section class="py-16 bg-blue-700">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
                <p class="text-sm font-medium uppercase opacity-75 mb-3">Limited Time Offer</p>
                <h2 class="text-4xl md:text-5xl font-extrabold mb-4">
                    Get 15% Off Your First Order
                </h2>
                <p class="text-lg mb-8 opacity-90">
                    Sign up for our newsletter to unlock exclusive access to new products and savings.
                </p>
                
                <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                    <input type="email" placeholder="Enter your email address" class="w-full sm:w-80 p-3 rounded-lg text-gray-900 focus:ring-amber-500 focus:border-amber-500" />
                    <button class="px-8 py-3 bg-amber-500 text-gray-900 font-bold rounded-lg cta-button hover:bg-amber-400">
                        Sign Up & Save
                    </button>
                </div>
            </div>
        </section>

        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Committed to Quality & Craftsmanship</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 text-center">
                    
                    <div class="p-6 rounded-xl border border-gray-100 shadow-sm">
                        <i data-lucide="book-open-check" class="w-8 h-8 text-blue-600 mx-auto mb-3"></i>
                        <h4 class="text-lg font-semibold mb-2">Curated Selection</h4>
                        <p class="text-sm text-gray-500">Every item is hand-picked for durability and design excellence.</p>
                    </div>

                    <div class="p-6 rounded-xl border border-gray-100 shadow-sm">
                        <i data-lucide="award" class="w-8 h-8 text-blue-600 mx-auto mb-3"></i>
                        <h4 class="text-lg font-semibold mb-2">Sustainable Materials</h4>
                        <p class="text-sm text-gray-500">We prioritize eco-friendly and responsibly sourced products.</p>
                    </div>

                    <div class="p-6 rounded-xl border border-gray-100 shadow-sm">
                        <i data-lucide="package" class="w-8 h-8 text-blue-600 mx-auto mb-3"></i>
                        <h4 class="text-lg font-semibold mb-2">Fast, Reliable Shipping</h4>
                        <p class="text-sm text-gray-500">Your workspace essentials delivered quickly and safely.</p>
                    </div>

                    <div class="p-6 rounded-xl border border-gray-100 shadow-sm">
                        <i data-lucide="message-square" class="w-8 h-8 text-blue-600 mx-auto mb-3"></i>
                        <h4 class="text-lg font-semibold mb-2">Dedicated Support</h4>
                        <p class="text-sm text-gray-500">Our team is here to help you find the perfect tools.</p>
                    </div>

                </div>
            </div>
        </section>
        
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
                        <li><a href="#" class="hover:text-blue-400 transition">About Us</a></li>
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

        // ** JAVASCRIPT FOR MOBILE MENU TOGGLE **
        const button = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');

        button.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>