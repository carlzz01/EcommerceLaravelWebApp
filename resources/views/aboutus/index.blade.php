<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Bound & Beyond</title>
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
                <a href="{{ route('aboutus.index') }}" class="text-blue-600 font-bold transition duration-150 border-b-2 border-blue-600">About Us</a>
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

                @auth
                    <form method="POST" action="{{ route('logout') }}" class="ml-2">
                        @csrf
                        <button type="submit" class="text-gray-600 hover:text-red-600 p-2 rounded-full" title="Log out">
                            <i data-lucide="log-out" class="w-5 h-5"></i>
                        </button>
                    </form>
                @endauth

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
                @if(Auth::check() && Auth::user()->isAdmin())
                    <a href="{{ route('admin.products.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Admin Products</a>
                    <a href="{{ route('admin.categories.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Admin Categories</a>
                @endif
                <a href="{{ route('newarrivals.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">New Arrivals</a>
                <a href="{{ route('aboutus.index') }}" class="block px-4 py-2 text-blue-600 font-bold bg-blue-50 rounded-md">About Us</a>
                <a href="{{ route('contact.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Contact</a>
            </div>
        </div>
    </header>

    <main>
        <section class="bg-blue-600 py-16 md:py-20 text-white shadow-xl">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-4xl md:text-6xl font-extrabold mb-4">
                    Our Mission: Inspire Better Work.
                </h1>
                <p class="text-xl md:text-2xl font-light max-w-3xl mx-auto opacity-90">
                    We believe the right tools can transform routine tasks into meaningful creation. Bound & Beyond is where quality meets purpose.
                </p>
            </div>
        </section>

        <section class="py-16 md:py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                
                <div class="lg:order-2">
                    <img src="https://i.etsystatic.com/7037602/r/il/a7340b/1434266817/il_fullxfull.1434266817_eqa7.jpg" 
                            alt="A high-quality, open leather-bound notebook with an elegant pen resting on it." 
                            class="rounded-xl shadow-2xl w-full h-auto object-cover transform rotate-1 hover:rotate-0 transition duration-500"
                    >
                </div>

                <div class="lg:order-1">
                    <span class="text-sm font-semibold uppercase text-amber-600 mb-2 block tracking-widest">Our Heritage</span>
                    <h2 class="text-4xl font-bold text-gray-900 mb-6">
                        From Clutter to Craftsmanship.
                    </h2>
                    <p class="mb-6 text-gray-600 text-lg">
                        Bound & Beyond began with a simple belief: the tools you use should elevate the way you work.
In 2025, inside a small workshop, we grew tired of disposable, uninspired office supplies. We wanted pieces that felt intentional—beautiful, durable, and made to last.
                    </p>
                    <p class="text-gray-600 text-lg">
                        Today, we curate some of the world’s finest stationery and desk accessories, focusing on timeless design and sustainable craftsmanship. Our mission is to help you slow down, find clarity, and rediscover the joy of putting pen to paper.
                    </p>
                </div>
            </div>
        </section>
        
        <section class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Our Core Values</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    
                    <div class="bg-white p-8 rounded-xl shadow-lg border-t-4 border-blue-500 text-center">
                        <i data-lucide="hand-metal" class="w-10 h-10 text-blue-600 mx-auto mb-4"></i>
                        <h4 class="text-xl font-bold mb-2 text-gray-800">Uncompromising Quality</h4>
                        <p class="text-sm text-gray-500">We source materials and products built to last, reducing waste and honoring craftsmanship.</p>
                    </div>

                    <div class="bg-white p-8 rounded-xl shadow-lg border-t-4 border-amber-500 text-center">
                        <i data-lucide="leaf" class="w-10 h-10 text-amber-600 mx-auto mb-4"></i>
                        <h4 class="text-xl font-bold mb-2 text-gray-800">Conscious Sourcing</h4>
                        <p class="text-sm text-gray-500">Prioritizing sustainable, recycled, and responsibly harvested wood and paper goods.</p>
                    </div>

                    <div class="bg-white p-8 rounded-xl shadow-lg border-t-4 border-blue-500 text-center">
                        <i data-lucide="lightbulb" class="w-10 h-10 text-blue-600 mx-auto mb-4"></i>
                        <h4 class="text-xl font-bold mb-2 text-gray-800">A Catalyst for Creativity</h4>
                        <p class="text-sm text-gray-500">Every product is selected to inspire focus, creativity, and thoughtful work.</p>
                    </div>

                    <div class="bg-white p-8 rounded-xl shadow-lg border-t-4 border-amber-500 text-center">
                        <i data-lucide="users" class="w-10 h-10 text-amber-600 mx-auto mb-4"></i>
                        <h4 class="text-xl font-bold mb-2 text-gray-800">Customer Partnership</h4>
                        <p class="text-sm text-gray-500">We are a community of creators and offer dedicated support for your every stationery need.</p>
                    </div>

                </div>
            </div>
        </section>

        <section class="py-16 md:py-24 bg-white">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div class="w-32 h-32 mx-auto mb-6">
                    <img src="https://lh3.googleusercontent.com/a/ACg8ocIopbGxs4PEtBafhjHhcOaDU5G1i9ugh_AI2d3jslqrdpdE8kO7Ig=s288-c-no" 
                            alt="Portrait of the Founder" 
                            class="rounded-full object-cover shadow-xl border-4 border-amber-500"
                    >
                </div>
                <h3 class="text-2xl font-semibold text-gray-900 mb-3">A Note From Our Founder, Carl Angelo E. Dela cruz</h3>
                <blockquote class="text-lg italic text-gray-600 mb-8 border-l-4 border-blue-500 pl-4 mx-auto max-w-2xl">
                    "I started Bound & Beyond because I believe in the power of an uncluttered desk and a beautiful notebook. It's not just about supplies; it's about making space for your best ideas to flourish. Thank you for joining our journey."
                </blockquote>

                {{-- Success message goes here --}}
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="space-y-4 max-w-xl mx-auto">
                    @csrf
                    <input type="text" name="name" placeholder="Your Name" class="w-full p-3 rounded-lg border">
                    <input type="email" name="email" placeholder="Your Email" class="w-full p-3 rounded-lg border">
                    <textarea name="message" placeholder="Your Message" class="w-full p-3 rounded-lg border"></textarea>
                    <button type="submit" class="px-8 py-3 bg-blue-600 text-white rounded-xl cta-button hover:bg-blue-700">
                        Send Message
                    </button>
                </form>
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