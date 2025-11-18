<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart | Bound & Beyond Stationery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* [Theme Styles] */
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
                <a href="{{ route('shop.index') }}">BOUND & BEYOND</a>
            </div>
            
            <nav class="hidden md:flex flex-grow justify-center space-x-8 text-gray-600 font-medium">
                <a href="{{ route('shop.index') }}" class="hover:text-blue-600 transition duration-150">Shop</a>
                {{-- Add other main navigation links here --}}
            </nav>

            <div class="flex items-center space-x-4 ml-8"> 
                <a href="{{ route('cart.index') }}" class="relative text-blue-600 font-bold transition duration-150 p-2 rounded-full border-b-2 border-blue-600">
                    <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                    {{-- Displaying cart count (using Darryldecode\Cart) --}}
                    <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">{{ \Darryldecode\Cart\Facades\CartFacade::getContent()->count() }}</span>
                </a>
                <button id="mobile-menu-button" class="md:hidden text-gray-600 hover:text-blue-600 transition duration-150 p-2 rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
        
        <div id="mobile-menu" class="hidden md:hidden bg-white shadow-lg border-t border-gray-100 py-2 w-full">
            {{-- Mobile navigation content here --}}
        </div>
    </header>

    <main class="bg-gray-50">
        <section class="bg-blue-50 py-8 text-center border-b border-blue-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-2">
                    Your Shopping Cart
                </h1>
                <p class="text-base text-gray-600">
                    Review your items and proceed to checkout.
                </p>
            </div>
        </section>

        <section class="py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                @php
                    // Get cart items from the Cart facade
                    $cartItems = \Darryldecode\Cart\Facades\CartFacade::getContent();
                    $subtotal = \Darryldecode\Cart\Facades\CartFacade::getTotal();
                    $shipping = 5.00; // Placeholder value
                    $taxRate = 0.08; // Placeholder rate
                    $tax = $subtotal * $taxRate;
                    $total = $subtotal + $shipping + $tax;
                @endphp
                
                @if ($cartItems->count() == 0)
                    <div class="text-center py-16 bg-white rounded-xl shadow-lg border border-gray-100">
                        <i data-lucide="shopping-cart" class="w-16 h-16 mx-auto text-gray-400 mb-4"></i>
                        <h2 class="text-2xl font-bold text-gray-800 mb-2">Your cart is empty.</h2>
                        <p class="text-gray-600 mb-6">Start exploring our beautiful stationery collection!</p>
                        <a href="{{ route('shop.index') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-bold rounded-xl cta-button hover:bg-blue-700">
                            Continue Shopping
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        
                        <div class="lg:col-span-2 space-y-6">
                            <h2 class="text-2xl font-bold text-gray-800 mb-4">Items ({{ $cartItems->count() }})</h2>
                            
                            @foreach ($cartItems as $item)
                                <div class="flex flex-col sm:flex-row items-start sm:items-center bg-white p-4 sm:p-6 rounded-xl shadow-md border border-gray-100">
                                    
                                    <div class="flex-shrink-0 w-20 h-20 sm:w-24 sm:h-24 mr-4 bg-gray-100 rounded-lg overflow-hidden">
                                        @php
                                            $imagePath = null;
                                            if (isset($item->attributes->image) && $item->attributes->image) {
                                                $imagePath = $item->attributes->image;
                                            } else {
                                                $prod = \App\Models\Product::find($item->id);
                                                if ($prod && isset($prod->image) && $prod->image) {
                                                    $imagePath = $prod->image;
                                                }
                                            }
                                            $imgUrl = $imagePath ? asset('storage/' . $imagePath) : ('https://placehold.co/100x100/D1D5DB/1F2937?text=' . urlencode($item->name));
                                        @endphp
                                        <img src="{{ $imgUrl }}" alt="{{ $item->name }}" class="object-cover w-full h-full">
                                    </div>
                                    
                                    <div class="flex-grow flex justify-between items-start w-full sm:w-auto mt-3 sm:mt-0">
                                        
                                        <div class="space-y-1 pr-4">
                                            <h3 class="text-base sm:text-lg font-bold text-gray-900 line-clamp-2">
                                                <a href="{{ route('shop.show', ['product' => $item->id]) }}" class="hover:text-blue-600 transition duration-150">
                                                    {{ $item->name }}
                                                </a>
                                            </h3>
                                            <p class="text-sm text-gray-600">Unit Price: ${{ number_format($item->price, 2) }}</p>
                                        </div>

                                        <div class="flex flex-col items-end space-y-2">
                                            {{-- FIX 1: Ensure 'product' is used for the route parameter --}}
                                            <form action="{{ route('cart.update', ['id' => $item->id]) }}" method="POST" class="flex items-center space-x-2">
                                                @csrf
                                                @method('PATCH')
                                                <label for="qty-{{ $item->id }}" class="text-sm text-gray-700 sr-only">Quantity</label>
                                                <input type="number" id="qty-{{ $item->id }}" name="quantity" value="{{ $item->quantity }}" min="1" 
                                                       class="w-16 text-center border border-gray-300 rounded-lg py-1 focus:ring-blue-500 focus:border-blue-500"
                                                       onchange="this.form.submit()">
                                                <button type="submit" class="hidden sm:inline-block text-sm text-blue-600 hover:text-blue-800 transition duration-150">
                                                    Update
                                                </button>
                                            </form>

                                            <p class="text-lg font-extrabold text-blue-700">${{ number_format($item->getPriceSum(), 2) }}</p>
                                            
                                            {{-- FIX 2: Ensure 'product' is used for the route parameter, and rename 'cart.destroy' to 'cart.remove' for clarity/consistency if possible --}}
                                            <form action="{{ route('cart.remove', ['id' => $item->id]) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs text-red-500 hover:text-red-700 transition duration-150 flex items-center">
                                                    <i data-lucide="x" class="w-4 h-4 mr-1"></i> Remove
                                                </button>
                                            </form>

                                        </div>
                                    </div>

                                </div>
                            @endforeach
                            
                            <div class="text-right pt-4">
                                <a href="{{ route('shop.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-semibold transition duration-150">
                                    <i data-lucide="arrow-left" class="w-4 h-4 mr-1"></i> Continue Shopping
                                </a>
                            </div>

                        </div>

                        <div class="lg:col-span-1">
                            <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 sticky top-24">
                                <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-2">Order Summary</h2>

                                <dl class="space-y-4 text-gray-700">
                                    <div class="flex justify-between">
                                        <dt class="text-sm">Subtotal ({{ $cartItems->count() }} items)</dt>
                                        <dd class="text-sm font-medium">${{ number_format($subtotal, 2) }}</dd>
                                    </div>
                                    <div class="flex justify-between">
                                        <dt class="text-sm">Shipping Estimate</dt>
                                        <dd class="text-sm font-medium">${{ number_format($shipping, 2) }}</dd>
                                    </div>
                                    <div class="flex justify-between">
                                        <dt class="text-sm">Tax ({{ $taxRate * 100 }}%)</dt>
                                        <dd class="text-sm font-medium">${{ number_format($tax, 2) }}</dd>
                                    </div>
                                    <div class="border-t border-gray-200 pt-4 flex justify-between">
                                        <dt class="text-xl font-bold text-gray-900">Order Total</dt>
                                        <dd class="text-xl font-bold text-blue-700">${{ number_format($total, 2) }}</dd>
                                    </div>
                                </dl>

                                {{-- Link to Checkout (assuming checkout.index exists) --}}
                                <a href="{{ route('checkout.index') }}" class="w-full mt-6 inline-flex justify-center items-center px-6 py-4 bg-amber-500 text-gray-900 font-bold rounded-xl cta-button hover:bg-amber-400 text-lg">
                                    Proceed to Checkout
                                    <i data-lucide="chevron-right" class="w-5 h-5 ml-2"></i>
                                </a>
                                
                                <p class="text-xs text-center text-gray-500 mt-4">Shipping and tax calculated at checkout.</p>
                            </div>
                        </div>
                    </div>
                @endif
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
        
        // ** JAVASCRIPT FOR MOBILE MENU TOGGLE **
        const menuButton = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');

        menuButton.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>