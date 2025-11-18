<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop All Products | Bound & Beyond Stationery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* [Theme Styles] (Same as previous files) */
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
                <a href="{{ route('shop.index') }}" class="text-blue-600 font-bold transition duration-150 border-b-2 border-blue-600">Shop</a>
                @if(Auth::check() && Auth::user()->isAdmin())
                    <a href="{{ route('admin.products.index') }}" class="hover:text-blue-600 transition duration-150">Admin Products</a>
                    <a href="{{ route('admin.categories.index') }}" class="hover:text-blue-600 transition duration-150">Admin Categories</a>
                @endif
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
                <a href="{{ route('shop.index') }}" class="block px-4 py-2 text-blue-600 font-bold bg-blue-50 rounded-md">Shop</a>
                @if(Auth::check() && Auth::user()->isAdmin())
                    <a href="{{ route('admin.products.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Admin Products</a>
                    <a href="{{ route('admin.categories.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Admin Categories</a>
                @endif
                <a href="{{ route('newarrivals.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">New Arrivals</a>
                <a href="{{ route('aboutus.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">About Us</a>
                <a href="{{ route('contact.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Contact</a>
            </div>
        </div>
    </header>

    <main class="bg-gray-50">
        <section class="bg-blue-50 py-8 text-center border-b border-blue-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-2">
                    Explore Our Stationery Collection
                </h1>
                <p class="text-base text-gray-600">
                    Find the perfect tool for your next creative endeavor.
                </p>
            </div>
        </section>

        <section class="py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <div class="lg:grid lg:grid-cols-4 lg:gap-8">
                    
                    <aside class="hidden lg:block lg:col-span-1 space-y-8">
                        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100">
                            <h3 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Filter Products</h3>
                            
                            <form action="{{ route('shop.index') }}" method="GET" class="space-y-4" id="filter-form">
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                                    <select name="category" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-blue-500 focus:border-blue-500">
                                        <option value="">All Categories</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Price Range</label>
                                    <div class="flex items-center space-x-2">
                                        <input type="range" id="price-range" name="max_price" min="5" max="1000" value="{{ request('max_price', 1000) }}" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer" onchange="updatePriceLabel(this.value)">
                                    </div>
                                    <p class="text-xs text-gray-500 mt-2">Max: $<span id="price-label">{{ request('max_price', 1000) }}</span>.00</p>
                                </div>
                                
                                <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition duration-150">
                                    Apply Filters
                                </button>
                            </form>
                        </div>
                    </aside>

                    <div class="lg:col-span-3">
                        
                        <div class="flex justify-between items-center mb-6 block lg:hidden">
                            <h2 class="text-lg font-bold text-gray-700">Displaying {{ $products->count() }} Products</h2>
                            <button type="button" id="mobile-filter-button" class="inline-flex items-center px-3 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50">
                                <i data-lucide="filter" class="w-4 h-4 mr-1"></i>
                                Filters
                            </button>
                        </div>
                        
                        <div id="mobile-filter-panel" class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 mb-6 hidden lg:hidden">
                            <h3 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Filter Products</h3>
                            <form action="{{ route('shop.index') }}" method="GET" class="space-y-4" id="mobile-filter-form">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                                    <select name="category" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-blue-500 focus:border-blue-500">
                                        <option value="">All Categories</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Price Range</label>
                                    <div class="flex items-center space-x-2">
                                        <input type="range" id="mobile-price-range" name="max_price" min="5" max="1000" value="{{ request('max_price', 1000) }}" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer" onchange="updateMobilePriceLabel(this.value)">
                                    </div>
                                    <p class="text-xs text-gray-500 mt-2">Max: $<span id="mobile-price-label">{{ request('max_price', 1000) }}</span>.00</p>
                                </div>
                                <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition duration-150">
                                    Apply Filters
                                </button>
                            </form>
                        </div>

                        <div id="products-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                            
                            {{-- Display real products from database --}}
                            @if($products->count() > 0)
                                @foreach ($products as $product)
                                <div class="relative bg-white rounded-xl shadow-lg hover:shadow-xl transition duration-300 overflow-hidden border border-gray-100">
                                    
                                    @php
                                        $pid = $product->id ?? $product['id'] ?? null;
                                        $pname = $product->name ?? $product['name'] ?? '';
                                        $pprice = $product->price ?? $product['price'] ?? 0;
                                        $pimage = $product->image ?? $product['image'] ?? null;
                                        $pcategory = ($product->category->name ?? $product['category'] ?? '');
                                    @endphp

                                    {{-- Low Stock Ribbon --}}
    @if($product->stock < 5)
        <div class="absolute top-2 left-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded">
            Low Stock
        </div>
    @endif

                                    <a href="{{ route('shop.show', ['product' => $pid]) }}">
                                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-500 font-bold overflow-hidden">
                                            @if($pimage)
                                                <img src="{{ asset('storage/' . $pimage) }}" alt="{{ $pname }}" class="object-cover w-full h-full">
                                            @else
                                                <img src="https://placehold.co/400x300?text={{ urlencode($pname) }}" alt="{{ $pname }}" class="object-cover w-full h-full">
                                            @endif
                                        </div>
                                    </a>

                                    <div class="p-4 sm:p-6 text-center space-y-3">
                                        <p class="text-xs font-semibold uppercase text-amber-600">{{ $pcategory }}</p>
                                        
                                        <h3 class="text-lg font-bold text-gray-900 line-clamp-2">
                                            <a href="{{ route('shop.show', ['product' => $pid]) }}" class="hover:text-blue-600 transition duration-150">
                                                {{ $pname }}
                                            </a>
                                        </h3>
                                        
                                        <p class="text-xl font-extrabold text-blue-700">${{ number_format($pprice, 2) }}</p>

                                        <div class="flex flex-col space-y-2">
                                            <form action="{{ route('cart.add', ['product' => $product->id]) }}" method="POST" class="add-to-cart-form">
                                                @csrf
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 bg-amber-500 text-gray-900 font-bold rounded-lg cta-button hover:bg-amber-400">
                                                    <i data-lucide="shopping-cart" class="w-5 h-5 mr-2"></i>
                                                    Add to Cart
                                                </button>
                                            </form>
                                            <form action="{{ route('wishlist.toggle', ['product' => $product->id]) }}" method="POST" class="add-to-wishlist-form">
                                                @csrf
                                                <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 bg-white text-pink-600 font-bold rounded-lg border border-pink-300 cta-button hover:bg-pink-50">
                                                    <i data-lucide="heart" class="w-5 h-5 mr-2"></i>
                                                    Add to Wishlist
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <div class="col-span-1 sm:col-span-2 lg:col-span-3 text-center py-12">
                                    <p class="text-gray-500 text-lg">No products found.</p>
                                </div>
                            @endif

                        </div>
                        
                        <div id="products-pagination" class="mt-12">
                            {{-- Laravel pagination links --}}
                            {{ $products->links() }}
                        </div>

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
                        {{-- Display first 4 categories dynamically --}}
                        @forelse($categories->take(4) as $cat)
                            <li><a href="{{ route('shop.index', ['category' => $cat->id]) }}" class="hover:text-blue-400 transition">{{ $cat->name }}</a></li>
                        @empty
                            <li><a href="{{ route('shop.index') }}" class="hover:text-blue-400 transition">All Products</a></li>
                            
                        @endforelse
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

        // Pop-up notification logic
        function showPopup(message) {
            let popup = document.createElement('div');
            popup.className = 'fixed top-6 right-6 z-50 bg-white border border-blue-300 shadow-lg rounded-xl px-6 py-4 text-blue-800 font-bold text-lg flex items-center animate-fade-in';
            popup.innerHTML = `<i data-lucide='check-circle' class='w-6 h-6 mr-2 text-green-500'></i> ${message}`;
            document.body.appendChild(popup);
            lucide.createIcons();
            setTimeout(() => {
                popup.classList.add('opacity-0');
                setTimeout(() => popup.remove(), 500);
            }, 1800);
        }

        // Intercept Add to Cart form submit
        // Intercept Add to Cart form submit and perform AJAX (no reload)
        document.querySelectorAll('.add-to-cart-form').forEach(form => {
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                const action = form.action;
                const formData = new FormData(form);
                try {
                    const res = await fetch(action, {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        body: formData
                    });
                    if (res.ok) {
                        showPopup('Added to cart!');
                        const badge = document.querySelector('.cart-badge');
                        if (badge) {
                            const cur = parseInt(badge.textContent || '0');
                            badge.textContent = cur + 1;
                        }
                    } else {
                        showPopup('Could not add to cart.');
                    }
                } catch (err) {
                    showPopup('Error adding to cart.');
                }
            });
        });

        // Intercept Add to Wishlist form submit and perform AJAX (no reload)
        document.querySelectorAll('.add-to-wishlist-form').forEach(form => {
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                const action = form.action;
                const formData = new FormData(form);
                try {
                    const res = await fetch(action, {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        body: formData
                    });
                    if (res.ok) {
                        showPopup('Added to wishlist!');
                        const badge = document.querySelector('.wishlist-badge');
                        if (badge) {
                            const cur = parseInt(badge.textContent || '0');
                            badge.textContent = cur + 1;
                        }
                    } else {
                        showPopup('Could not add to wishlist.');
                    }
                } catch (err) {
                    showPopup('Error adding to wishlist.');
                }
            });
        });

        // ...existing code...

        // MOBILE MENU TOGGLE, FILTER PANEL, PRICE LABELS
        // Toggle mobile nav menu
        (function() {
            const menuButton = document.getElementById('mobile-menu-button');
            const menu = document.getElementById('mobile-menu');
            if (menuButton && menu) {
                menuButton.addEventListener('click', () => {
                    menu.classList.toggle('hidden');
                });
            }

            // Mobile filter panel
            const filterBtn = document.getElementById('mobile-filter-button');
            const filterPanel = document.getElementById('mobile-filter-panel');
            if (filterBtn && filterPanel) {
                filterBtn.addEventListener('click', () => {
                    filterPanel.classList.toggle('hidden');
                });
            }

            // Price label helpers used by range inputs
            window.updatePriceLabel = function(val) {
                const el = document.getElementById('price-label');
                if (el) el.textContent = val;
            }
            window.updateMobilePriceLabel = function(val) {
                const el = document.getElementById('mobile-price-label');
                if (el) el.textContent = val;
            }

            // Initialize labels if inputs exist
            const pr = document.getElementById('price-range');
            if (pr) updatePriceLabel(pr.value);
            const mpr = document.getElementById('mobile-price-range');
            if (mpr) updateMobilePriceLabel(mpr.value);

            // Intercept filter forms (desktop and mobile) and fetch filtered HTML fragment
            const filterForm = document.getElementById('filter-form');
            const mobileFilterForm = document.getElementById('mobile-filter-form');
            async function submitFilterForm(e, form) {
                e.preventDefault();
                const qs = new URLSearchParams(new FormData(form)).toString();
                const url = form.action + (qs ? ('?' + qs) : '');
                try {
                    const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                    if (!res.ok) return showPopup('Error applying filters.');
                    const html = await res.text();
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newGrid = doc.getElementById('products-grid');
                    const newPagination = doc.getElementById('products-pagination');
                    if (newGrid) document.getElementById('products-grid').innerHTML = newGrid.innerHTML;
                    if (newPagination) document.getElementById('products-pagination').innerHTML = newPagination.innerHTML;
                    showPopup('Filters applied');
                } catch (err) {
                    showPopup('Error applying filters.');
                }
            }

            if (filterForm) filterForm.addEventListener('submit', function(e) { submitFilterForm(e, filterForm); });
            if (mobileFilterForm) mobileFilterForm.addEventListener('submit', function(e) { submitFilterForm(e, mobileFilterForm); });
        })();
    </script>
</body>
</html>