<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Arrivals | Bound & Beyond</title>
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
                        <span class="cart-badge absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">{{ $cartCount }}</span>
                    @endif
                </a>
                <a href="{{ route('wishlist.index') }}" class="relative text-gray-600 hover:text-pink-600 transition duration-150 p-2 rounded-full">
                    <i data-lucide="heart" class="w-5 h-5"></i>
                    @auth
                        @php $wishlistCount = auth()->user()->wishlist()->count(); @endphp
                        @if($wishlistCount > 0)
                            <span class="wishlist-badge absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-pink-600 rounded-full">{{ $wishlistCount }}</span>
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
                <a href="{{ route('newarrivals.index') }}" class="block px-4 py-2 text-blue-600 font-bold bg-blue-50 rounded-md">New Arrivals</a>
                <a href="{{ route('aboutus.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">About Us</a>
                <a href="{{ route('contact.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Contact</a>
            </div>
        </div>
    </header>

    <main>
        <section class="bg-gray-100 py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <i data-lucide="sparkles" class="w-12 h-12 text-amber-500 mx-auto mb-4"></i>
                <h1 class="text-5xl font-extrabold text-gray-900 mb-4">Fresh Arrivals, Boundless Ideas</h1>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Be the first to explore the newest and most innovative additions to our premium stationery and desk accessory collections.
                </p>
            </div>
        </section>

        <section id="new-arrivals" class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @forelse($products as $product)
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100 hover:shadow-xl transition duration-300">
                            @php
                                $img = $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/600x400/E5E7EB/4B5563?text=No+Image';
                            @endphp
                            <img src="{{ $img }}" alt="{{ $product->name }}" class="w-full h-48 object-cover object-center">
                            <div class="p-4">
                                <span class="inline-block bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full mb-2">NEW</span>
                                <h3 class="text-lg font-semibold text-gray-800 truncate">{{ $product->name }}</h3>
                                <p class="text-sm text-gray-500 mb-3">{{ Str::limit($product->description ?? '', 60) }}</p>
                                <div class="flex justify-between items-center">
                                    <span class="text-xl font-bold text-gray-900">${{ number_format($product->price, 2) }}</span>
                                    <div class="flex items-center space-x-2">
                                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="add-to-cart-form inline-block">
                                            @csrf
                                            <input type="hidden" name="quantity" value="1" />
                                            <button type="submit" class="inline-flex items-center bg-amber-500 text-gray-900 font-medium py-2 px-4 rounded-lg hover:bg-amber-400 transition duration-150">
                                                <i data-lucide="shopping-cart" class="w-4 h-4 inline-block mr-1"></i>
                                                Add
                                            </button>
                                        </form>

                                        <form action="{{ route('wishlist.toggle', ['product' => $product->id]) }}" method="POST" class="add-to-wishlist-form inline-block">
                                            @csrf
                                                    @if(auth()->check() && auth()->user()->wishlist()->where('product_id', $product->id)->exists())
                                                    <button type="submit" class="inline-flex items-center whitespace-nowrap bg-white text-pink-600 font-bold rounded-lg border border-pink-300 py-2 px-3 hover:bg-pink-50 transition duration-150">
                                                    <i data-lucide="heart" class="w-4 h-4 mr-2"></i>
                                                    Remove
                                                </button>
                                            @else
                                                    <button type="submit" class="inline-flex items-center whitespace-nowrap bg-white text-pink-600 font-bold rounded-lg border border-pink-300 py-2 px-3 hover:bg-pink-50 transition duration-150">
                                                    <i data-lucide="heart" class="w-4 h-4 mr-2"></i>
                                                    Add
                                                </button>
                                            @endif
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-1 sm:col-span-2 lg:col-span-4 text-center py-12">
                            <p class="text-gray-500">No new arrivals yet. Add products to New Arrivals from the admin Products page.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="py-16 bg-blue-700">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
                <h2 class="text-4xl md:text-5xl font-extrabold mb-4">
                    Never Miss a New Release.
                </h2>
                <p class="text-lg mb-8 opacity-90">
                    Subscribe to our newsletter and get exclusive previews of products before they hit the store.
                </p>
                @if(session('success'))
                    <div class="max-w-xl mx-auto mb-6">
                        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded text-center">
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                <form action="{{ route('subscribe') }}" method="POST" class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                    @csrf
                    <input type="email" name="email" placeholder="Enter your email address" required class="w-full sm:w-80 p-3 rounded-lg text-gray-900 focus:ring-amber-500 focus:border-amber-500" />
                    <button type="submit" class="px-8 py-3 bg-amber-500 text-gray-900 font-bold rounded-lg cta-button hover:bg-amber-400">
                        Subscribe Now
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
        
        // --- AJAX handlers for Add to Cart and Wishlist toggle (prevent page reload) ---
        function showPopup(message) {
            let popup = document.createElement('div');
            popup.className = 'fixed top-6 right-6 z-50 bg-white border border-blue-300 shadow-lg rounded-xl px-6 py-4 text-blue-800 font-bold text-lg flex items-center animate-fade-in';
            popup.innerHTML = `<i data-lucide='check-circle' class='w-6 h-6 mr-2 text-green-500'></i> ${message}`;
            document.body.appendChild(popup);
            lucide.createIcons();
            setTimeout(() => {
                popup.classList.add('opacity-0');
                setTimeout(() => popup.remove(), 500);
            }, 1400);
        }

        // Update header badges
        function updateHeaderCounts(data) {
            try {
                if (data.cartCount !== undefined) {
                    document.querySelectorAll('.cart-badge').forEach(el => el.textContent = data.cartCount);
                }
                if (data.wishlistCount !== undefined) {
                    document.querySelectorAll('.wishlist-badge').forEach(el => el.textContent = data.wishlistCount);
                }
            } catch (e) { /* ignore */ }
        }

        // AJAX add-to-cart
        document.querySelectorAll('.add-to-cart-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = form.querySelector('button[type="submit"]');
                btn.disabled = true;
                const action = form.getAttribute('action');
                const formData = new FormData(form);

                fetch(action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : document.querySelector('input[name="_token"]').value },
                    body: formData
                }).then(r => r.json()).then(json => {
                    showPopup(json.message || 'Added to cart!');
                    updateHeaderCounts(json);
                }).catch(err => {
                    console.error(err);
                    showPopup('Could not add to cart.');
                }).finally(() => btn.disabled = false);
            });
        });

        // AJAX wishlist toggle
        document.querySelectorAll('.add-to-wishlist-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = form.querySelector('button[type="submit"]');
                btn.disabled = true;
                const action = form.getAttribute('action');
                const formData = new FormData(form);

                fetch(action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : document.querySelector('input[name="_token"]').value },
                    body: formData
                }).then(r => r.json()).then(json => {
                    showPopup(json.message || 'Wishlist updated');
                    // toggle button text between Add/Remove
                    if (json.action === 'added') {
                        btn.innerHTML = "<i data-lucide='heart' class='w-4 h-4 mr-2'></i> Remove";
                    } else if (json.action === 'removed') {
                        btn.innerHTML = "<i data-lucide='heart' class='w-4 h-4 mr-2'></i> Add";
                    }
                    lucide.createIcons();
                    updateHeaderCounts(json);
                }).catch(err => {
                    console.error(err);
                    showPopup('Could not update wishlist.');
                }).finally(() => btn.disabled = false);
            });
        });
    </script>
</body>
</html>