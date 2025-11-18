<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Bound & Beyond</title>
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
                @if(Auth::check() && Auth::user()->isAdmin())
                    <a href="{{ route('admin.products.index') }}" class="hover:text-blue-600 transition duration-150">Admin Products</a>
                    <a href="{{ route('admin.categories.index') }}" class="hover:text-blue-600 transition duration-150">Admin Categories</a>
                @endif
                <a href="{{ route('newarrivals.index') }}" class="hover:text-blue-600 transition duration-150">New Arrivals</a>
                <a href="{{ route('aboutus.index') }}" class="hover:text-blue-600 transition duration-150">About Us</a>
                <a href="{{ route('contact.index') }}" class="text-blue-600 font-bold transition duration-150 border-b-2 border-blue-600">Contact</a>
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

                @auth
                    <form method="POST" action="{{ route('logout') }}" class="ml-2">
                        @csrf
                        <button type="submit" class="text-gray-600 hover:text-red-600 p-2 rounded-full" title="Log out">
                            <i data-lucide="log-out" class="w-5 h-5"></i>
                        </button>
                    </form>
                @endauth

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
                @if(Auth::check() && Auth::user()->isAdmin())
                    <a href="{{ route('admin.products.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Admin Products</a>
                    <a href="{{ route('admin.categories.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Admin Categories</a>
                @endif
                <a href="{{ route('newarrivals.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">New Arrivals</a>
                <a href="{{ route('aboutus.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">About Us</a>
                <a href="{{ route('contact.index') }}" class="block px-4 py-2 text-blue-600 font-bold bg-blue-50 rounded-md">Contact</a>
            </div>
        </div>
    </header>

    <main>
        <section class="bg-gray-50 py-16 md:py-20 text-center">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <p class="text-sm font-semibold uppercase text-amber-600 mb-2 tracking-widest">Get In Touch</p>
                <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">
                    How Can We Help You Today?
                </h1>
                <p class="text-lg text-gray-600">
                    Whether you have questions about our products, need assistance with an order, or just want to share your feedback, our dedicated support team is here for you.
                </p>
            </div>
        </section>

        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-12">
                
                <div class="lg:col-span-2 p-8 border border-gray-100 rounded-xl shadow-lg bg-gray-50">
                    <h2 class="text-3xl font-bold text-gray-800 mb-6">Send Us a Message</h2>

                    @if(session('success'))
                        <div class="mb-6 max-w-xl mx-auto">
                            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded text-center">
                                <strong class="block font-semibold">Thank you!</strong>
                                <span class="block">{{ session('success') }}</span>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                                <input type="text" id="name" name="name" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                                <input type="email" id="email" name="email" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150">
                            </div>
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                            <select id="subject" name="subject"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150">
                                <option>Order Inquiry</option>
                                <option>Product Information</option>
                                <option>Returns & Exchange</option>
                                <option>General Feedback</option>
                            </select>
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Your Message</label>
                            <textarea id="message" name="message" rows="5" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150"></textarea>
                        </div>

                        <div>
                            <button type="submit" class="w-full md:w-auto inline-flex items-center justify-center px-8 py-3 bg-blue-600 text-white font-bold rounded-xl cta-button hover:bg-blue-700">
                                <i data-lucide="send" class="w-5 h-5 mr-2"></i>
                                Submit Inquiry
                            </button>
                        </div>
                    </form>
                </div>

                <div class="space-y-8">
                    
                    <div class="p-6 bg-white rounded-xl shadow-md border-l-4 border-amber-500">
                        <i data-lucide="mail" class="w-8 h-8 text-amber-600 mb-3"></i>
                        <h4 class="text-xl font-semibold mb-1 text-gray-800">Email Support</h4>
                        <p class="text-gray-600 mb-2">The fastest way to get support.</p>
                        <a href="mailto:carldelacruz0321@gmail.com" class="text-blue-600 font-medium hover:underline">carldelacruz0321@gmail.com</a>
                    </div>

                    <div class="p-6 bg-white rounded-xl shadow-md border-l-4 border-amber-500">
                        <i data-lucide="phone" class="w-8 h-8 text-amber-600 mb-3"></i>
                        <h4 class="text-xl font-semibold mb-1 text-gray-800">Phone & Hours</h4>
                        <p class="text-gray-600">Mon - Fri: 9:00 AM to 5:00 PM (PHT)</p>
                        <p class="text-blue-600 font-medium">+63 (0994) 534-9328</p>
                    </div>
                    
                    <div class="p-6 bg-white rounded-xl shadow-md border-l-4 border-amber-500">
                        <i data-lucide="map-pin" class="w-8 h-8 text-amber-600 mb-3"></i>
                        <h4 class="text-xl font-semibold mb-1 text-gray-800">Our Studio</h4>
                        <p class="text-gray-600">Bound & Beyond Headquarters</p>
                        <p class="text-gray-600">Bayan-bayanan</p>
                        <p class="text-gray-600">Malabon City, MLBN 2212</p>
                    </div>
                </div>
            </div>
        </section>
        
        <section class="py-16 bg-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-gray-200 h-96 w-full rounded-xl shadow-inner overflow-hidden">
                    <iframe
                        class="w-full h-full"
                        loading="lazy"
                        allowfullscreen
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Bound & Beyond Location - Celia II St"
                        src="https://www.google.com/maps?q=Celia%20II%20St%2C%20Malabon%20City%2C%20Philippines&z=18&output=embed">
                    </iframe>
                </div>
                <div class="mt-3 text-right">
                    <a href="https://www.google.com/maps?q=Celia%20II%20St%2C%20Malabon%20City%2C%20Philippines" target="_blank" rel="noopener noreferrer" class="text-sm text-blue-600 hover:underline">Open in Google Maps</a>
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
                       @if(isset($categories) && $categories->count())
    @forelse($categories->take(4) as $cat)
        <li><a href="{{ route('shop.index', ['category' => $cat->id]) }}" class="hover:text-blue-400 transition">{{ $cat->name }}</a></li>
    @empty
        <li><a href="{{ route('shop.index') }}" class="hover:text-blue-400 transition">All Products</a></li>
    @endforelse
@else
    <li><a href="{{ route('shop.index') }}" class="hover:text-blue-400 transition">All Products</a></li>
@endif
<ul class="space-y-2 text-sm text-gray-400">
    <li>
        <a href="http://127.0.0.1:8000/shop?category=3" class="hover:text-blue-400 transition">
            Writing Instruments
        </a>
    </li>
    <li>
        <a href="http://127.0.0.1:8000/shop?category=4" class="hover:text-blue-400 transition">
            Paper Products
        </a>
    </li>
    <li>
        <a href="http://127.0.0.1:8000/shop?category=5" class="hover:text-blue-400 transition">
            Office Tools &amp; Accessories
        </a>
    </li>
    <li>
        <a href="http://127.0.0.1:8000/shop?category=6" class="hover:text-blue-400 transition">
            Business &amp; Presentation Supplies
        </a>
    </li>
</ul>


                    </ul>
                </div>

                <div>
                    <h6 class="font-semibold mb-4 text-gray-200">Company</h6>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="{{ route('aboutus.index') }}" class="hover:text-blue-400 transition">About Us</a></li>
                        <li><a href="{{ route('careers.index') }}" class="hover:text-blue-400 transition">Careers</a></li>
                        <li><a href="{{ route('privacy.index') }}" class="hover:text-blue-400 transition">Privacy Policy</a></li>
                        <li><a href="{{ route('terms.index') }}" class="hover:text-blue-400 transition">Terms of Service</a></li>
                    </ul>
                </div>

                <div>
                    <h6 class="font-semibold mb-4 text-gray-200">Support</h6>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li>Email: carldelacruz0321@gmail.com</li>
                        <li><a href="{{ route('faqs.index') }}" class="hover:text-blue-400 transition">FAQs</a></li>
                        <li><a href="{{ route('returns.index') }}" class="hover:text-blue-400 transition">Returns & Exchanges</a></li>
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