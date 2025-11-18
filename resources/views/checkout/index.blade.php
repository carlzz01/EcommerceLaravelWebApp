<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Checkout | Bound & Beyond Stationery</title>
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

        /* Custom focus styles for form inputs */
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="tel"]:focus,
        select:focus,
        .radio-card:has(input:checked) {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.3);
            outline: none;
        }

        .radio-card {
            cursor: pointer;
            transition: all 0.2s;
        }
        .radio-card:hover {
            background-color: #f3f4f6;
        }
    </style>
</head>
<body class="antialiased">

    {{-- Simplified "Secure" Header for Checkout --}}
    <header class="bg-white border-b border-gray-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex justify-between items-center">
            <div class="text-3xl font-extrabold text-blue-800 tracking-wider">
                <a href="{{ route('home') }}">BOUND & BEYOND</a>
            </div>
            <div class="flex items-center text-green-600 font-semibold">
                <i data-lucide="lock" class="w-5 h-5 mr-2"></i>
                Secure Checkout
            </div>
        </div>
    </header>

    <main class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @php
                // Placeholder Data: Use actual Cart facade for real implementation
                $cartItems = \Darryldecode\Cart\Facades\CartFacade::getContent();
                $subtotal = \Darryldecode\Cart\Facades\CartFacade::getTotal();
                $shipping = 5.00; // Placeholder
                $taxRate = 0.08; // Placeholder
                $tax = $subtotal * $taxRate;
                $total = $subtotal + $shipping + $tax;
            @endphp

            @if ($cartItems->count() == 0)
                <div class="text-center py-16 bg-white rounded-xl shadow-lg border border-gray-100">
                    <i data-lucide="alert-triangle" class="w-16 h-16 mx-auto text-amber-500 mb-4"></i>
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Walang laman ang iyong cart.</h2>
                    <p class="text-gray-600 mb-6">Hindi ka pwedeng mag-checkout kung walang laman ang iyong cart.</p>
                    <a href="{{ route('shop.index') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-bold rounded-xl cta-button hover:bg-blue-700">
                        Bumalik sa Tindahan
                    </a>
                </div>
            @elseif ($errors->any())
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <h3 class="text-lg font-bold text-red-800 mb-2">Form Errors:</h3>
                    <ul class="list-disc list-inside text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @else
                
                {{-- Form submits to checkout.store which processes order and redirects to thankyou.index --}}
                <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
                    @csrf
                    
                    <div class="flex flex-col-reverse lg:grid lg:grid-cols-3 lg:gap-8">

                        {{-- Order Summary --}}
                        <div class="lg:col-span-1">
                            <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 lg:sticky lg:top-24">
                                <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-2">Order Summary</h2>
                                
                                <div class="space-y-4 max-h-64 overflow-y-auto mb-4">
                                    @foreach ($cartItems as $item)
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
                                            $imgUrl = $imagePath ? asset('storage/' . $imagePath) : ('https://placehold.co/100x100/D1D5DB/1F2937?text=' . urlencode($item->name[0] ?? ''));
                                        @endphp

                                        <div class="flex items-center space-x-3" data-item-id="{{ $item->id }}">
                                            <div class="flex-shrink-0 w-16 h-16 bg-gray-100 rounded-lg overflow-hidden border">
                                                <img src="{{ $imgUrl }}" alt="{{ $item->name }}" class="object-cover w-full h-full">
                                            </div>

                                            <div class="flex-grow">
                                                <h3 class="text-sm font-semibold text-gray-800 line-clamp-1">{{ $item->name }}</h3>

                                                <div class="mt-1 flex items-center space-x-2">
                                                    <button type="button" class="decrease inline-flex items-center justify-center w-8 h-8 bg-gray-100 text-gray-700 rounded-md" data-id="{{ $item->id }}">-</button>
                                                    <input type="number" readonly class="qty-input w-16 text-center border border-gray-300 rounded-md" data-id="{{ $item->id }}" value="{{ $item->quantity }}" min="1">
                                                    <button type="button" class="increase inline-flex items-center justify-center w-8 h-8 bg-gray-100 text-gray-700 rounded-md" data-id="{{ $item->id }}">+</button>
                                                    <button type="button" class="remove-item inline-flex items-center text-xs text-red-600 hover:text-red-800 ml-3" data-id="{{ $item->id }}">
                                                        <i data-lucide="trash" class="w-4 h-4 mr-1"></i> Remove
                                                    </button>
                                                </div>
                                            </div>

                                            <p class="text-sm font-semibold text-gray-800">${{ number_format($item->getPriceSum(), 2) }}</p>
                                        </div>
                                    @endforeach
                                </div>

                                <dl class="space-y-3 border-t pt-4 text-gray-700">
                                    <div class="flex justify-between">
                                        <dt class="text-sm">Subtotal</dt>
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
                                    <div class="border-t border-gray-200 pt-3 mt-2 flex justify-between">
                                        <dt class="text-lg font-bold text-gray-900">Total Amount Due</dt>
                                        <dd class="text-lg font-bold text-blue-700">${{ number_format($total, 2) }}</dd>
                                    </div>
                                </dl>
                                
                                <input type="hidden" name="total_amount" value="{{ $total }}">
                                <input type="hidden" name="payment_method_input" id="payment_method_input" value="">
                            </div>
                        </div>

                        {{-- Shipping & Payment Form --}}
                        <div class="lg:col-span-2 mb-8 lg:mb-0">
                            <div class="bg-white p-6 sm:p-8 rounded-xl shadow-lg border border-gray-100 space-y-8">
                                
                                {{-- 1. Contact Information --}}
                                <div>
                                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Contact Information</h2>
                                    <div>
                                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-red-500">*</span></label>
                                        <input type="email" id="email" name="email" required autocomplete="email"
                                               value="{{ Auth::user()->email ?? old('email') }}"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg transition duration-150"
                                               placeholder="example@email.com">
                                    </div>
                                </div>

                                {{-- 2. Shipping Address --}}
                                <div>
                                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Shipping Address</h2>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
                                            <input type="text" id="name" name="name" required autocomplete="name"
                                                   value="{{ Auth::user()->name ?? old('name') }}"
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg transition duration-150"
                                                   placeholder="John Doe">
                                        </div>
                                        <div>
                                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number (Opsyonal)</label>
                                            <input type="tel" id="phone" name="phone" autocomplete="tel"
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg transition duration-150"
                                                   placeholder="+63 9xx xxx xxxx">
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label for="address_line_1" class="block text-sm font-medium text-gray-700 mb-1">Street & Baranggay<span class="text-red-500">*</span></label>
                                            <input type="text" id="address_line_1" name="address_line_1" required autocomplete="address-line1"
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg transition duration-150"
                                                   placeholder="123 Journal Ave">
                                        </div>
                                        <div>
                                            <label for="city" class="block text-sm font-medium text-gray-700 mb-1">City <span class="text-red-500">*</span></label>
                                            <input type="text" id="city" name="city" required autocomplete="address-level2"
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg transition duration-150"
                                                   placeholder="Caloocan">
                                        </div>
                                        <div>
                                            <label for="postal_code" class="block text-sm font-medium text-gray-700 mb-1">Postal Code <span class="text-red-500">*</span></label>
                                            <input type="text" id="postal_code" name="postal_code" required autocomplete="postal-code"
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg transition duration-150"
                                                   placeholder="1400">
                                        </div>
                                    </div>
                                </div>
                                
                                {{-- 3. Payment Details (With GCash and COD) --}}
                                <div>
                                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Payment Method</h2>
                                    
                                    <div class="space-y-4" id="payment-methods">

                                        {{-- Payment Option: GCash --}}
                                        <label for="payment_gcash" class="radio-card block p-4 bg-white border-2 border-gray-200 rounded-xl hover:border-blue-400">
                                            <input type="radio" id="payment_gcash" name="payment_method" value="gcash" class="hidden" required>
                                            <div class="flex items-center justify-between">
                                                <span class="flex items-center">
                                                    <i data-lucide="scan-line" class="w-6 h-6 text-green-500 mr-3"></i>
                                                    <span class="font-bold text-lg">GCash</span>
                                                </span>
                                                <img src="https://logodix.com/logo/2206207.png" alt="GCash Logo" class="h-6">
                                            </div>
                                        </label>

                                        {{-- Payment Option: Credit/Debit Card --}}
                                        <label for="payment_card" class="radio-card block p-4 bg-white border-2 border-gray-200 rounded-xl hover:border-blue-400">
                                            <input type="radio" id="payment_card" name="payment_method" value="card" class="hidden">
                                            <div class="flex items-center justify-between">
                                                <span class="flex items-center">
                                                    <i data-lucide="credit-card" class="w-6 h-6 text-blue-500 mr-3"></i>
                                                    <span class="font-bold text-lg">Credit/Debit Card</span>
                                                </span>
                                                <img src="https://thumbs.dreamstime.com/b/kiev-ukraine-september-visa-mastercard-logos-printed-white-paper-visa-mastercard-american-multinational-102631953.jpg" alt="GCash Logo" class="h-6">
                                                
                                            </div>
                                        </label>

                                        {{-- Payment Option: Cash on Delivery (COD) --}}
                                        <label for="payment_cod" class="radio-card block p-4 bg-white border-2 border-gray-200 rounded-xl hover:border-blue-400">
                                            <input type="radio" id="payment_cod" name="payment_method" value="cod" class="hidden">
                                            <div class="flex items-center">
                                                <i data-lucide="wallet" class="w-6 h-6 text-gray-600 mr-3"></i>
                                                <span class="font-bold text-lg">Cash on Delivery (COD)</span>
                                            </div>
                                        </label>
                                    </div>

                                    {{-- Conditional Payment Forms (Displayed via JavaScript) --}}
                                    <div id="payment-details-container" class="mt-6 border p-4 rounded-lg bg-gray-50 space-y-4">
                                        <div id="details-default" class="payment-details-form text-center text-gray-500">
                                            <p>Please select a payment method from the options above.</p>
                                        </div>
                                        
                                        <div id="details-gcash" class="payment-details-form hidden">
                                            <h3 class="text-lg font-semibold text-green-600 mb-3">GCash Payment</h3>
                                            <div class="p-4 bg-green-100 rounded-lg text-green-800 border border-green-300">
                                                <p class="font-medium">In the actual system, this section will display the GCash QR code or the mobile number where the payment should be sent.</p>
                                                <p class="text-sm mt-1">Once you submit, you will be redirected to the GCash portal to confirm and complete your payment.</p>
                                            </div>
                                        </div>

                                        <div id="details-card" class="payment-details-form hidden">
                                            <h3 class="text-lg font-semibold text-blue-600 mb-3">Card Details</h3>
                                            <div class="space-y-3">
                                                <div>
                                                    <label for="card_number" class="block text-sm font-medium text-gray-700 mb-1">Card Number <span class="text-red-500">*</span></label>
                                                    <input type="text" id="card_number" name="card_number" placeholder="XXXX XXXX XXXX XXXX" class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                                                </div>
                                                <div class="grid grid-cols-3 gap-3">
                                                    <div class="col-span-2">
                                                        <label for="expiry" class="block text-sm font-medium text-gray-700 mb-1">Expiry Date <span class="text-red-500">*</span></label>
                                                        <input type="text" id="expiry" name="expiry" placeholder="MM/YY" class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                                                    </div>
                                                    <div>
                                                        <label for="cvc" class="block text-sm font-medium text-gray-700 mb-1">CVC <span class="text-red-500">*</span></label>
                                                        <input type="text" id="cvc" name="cvc" placeholder="123" class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div id="details-cod" class="payment-details-form hidden">
                                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Cash on Delivery (COD)</h3>
                                            <div class="p-4 bg-gray-200 rounded-lg text-gray-700 border border-gray-300 flex items-center">
                                                <i data-lucide="alert-triangle" class="w-5 h-5 mr-3 text-amber-500"></i>
                                                <p class="text-sm">Please ensure that you have the exact payment amount ready when your order arrives.</p>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="border-t pt-6">
                                    <button 
                                        type="submit" 
                                        id="place-order-btn" 
                                        class="w-full px-6 py-3 sm:py-4 bg-amber-500 text-gray-900 font-bold text-base sm:text-lg rounded-xl hover:bg-amber-400 active:bg-amber-600 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200 inline-flex justify-center items-center gap-2">
                                        <i data-lucide="shield-check" class="w-5 h-5"></i>
                                        <span class="hidden sm:inline">Place Order</span>
                                        <span class="sm:hidden">Order</span>
                                        <span>(${{ number_format($total, 2) }})</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </form>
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

    document.addEventListener('DOMContentLoaded', function () {
        const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
        const detailsForms = document.querySelectorAll('.payment-details-form');
        const detailsContainer = document.getElementById('payment-details-container');
        const defaultDetails = document.getElementById('details-default');
        const paymentMethodInput = document.getElementById('payment_method_input');
        const checkoutForm = document.getElementById('checkout-form');
        const placeOrderBtn = document.querySelector('button[type="submit"]');

        function updatePaymentDetails(selectedMethod) {
            // Hide all forms
            detailsForms.forEach(form => form.classList.add('hidden'));

            // Show the selected form
            const targetForm = document.getElementById('details-' + selectedMethod);
            if (targetForm) {
                targetForm.classList.remove('hidden');
                detailsContainer.classList.remove('bg-gray-50');
            } else {
                defaultDetails.classList.remove('hidden');
                detailsContainer.classList.add('bg-gray-50');
            }

            // Update hidden input
            paymentMethodInput.value = selectedMethod;
        }

        // Payment method change listener
        paymentRadios.forEach(radio => {
            radio.addEventListener('change', (event) => {
                updatePaymentDetails(event.target.value);
            });
        });

        // Initial check for pre-selected payment method
        const initialChecked = document.querySelector('input[name="payment_method"]:checked');
        updatePaymentDetails(initialChecked ? initialChecked.value : '');

        // Checkout form submission
        checkoutForm.addEventListener('submit', function (e) {
            if (!paymentMethodInput.value) {
                e.preventDefault();
                alert("Pumili muna ng paraan ng pagbayad bago mag-submit!");
                return;
            }

            // Show loading state on Place Order button
            if (placeOrderBtn) {
                placeOrderBtn.disabled = true;
                placeOrderBtn.classList.add('opacity-50', 'cursor-not-allowed');
                placeOrderBtn.innerHTML = '<span class="inline-flex items-center"><svg class="animate-spin h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>Processing...</span>';
            }

            // Show confirmation toast
            showOrderConfirmationToast();
            // Allow form to submit normally to checkout.store
        });

        // Show order confirmation toast
        function showOrderConfirmationToast() {
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-6 right-6 z-50 bg-emerald-500 text-white p-4 rounded-xl shadow-2xl flex items-center gap-3 animate-slide-up';
            toast.innerHTML = `
                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span class="font-bold">Order confirmed! Redirecting...</span>
            `;
            document.body.appendChild(toast);
            lucide.createIcons();
        };

        // --- Quantity +/- and Remove handlers ---
        const csrfToken = document.querySelector('input[name="_token"]').value;

        function updateCartQuantity(id, quantity) {
            const url = "{{ url('/cart/update') }}/" + id;
            const fd = new FormData();
            fd.append('_token', csrfToken);
            fd.append('_method', 'PATCH');
            fd.append('quantity', quantity);

            return fetch(url, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: fd
            }).then(r => r.json());
        }

        function removeCartItem(id) {
            const url = "{{ url('/cart/remove') }}/" + id;
            const fd = new FormData();
            fd.append('_token', csrfToken);
            fd.append('_method', 'DELETE');

            return fetch(url, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: fd
            }).then(r => r.json());
        }

        function recalculateTotals() {
            const cartItems = document.querySelectorAll('[data-item-id]');
            let subtotal = 0;
            cartItems.forEach(item => {
                const priceText = item.querySelector('p.text-sm.font-semibold:last-child')?.textContent || '$0.00';
                subtotal += parseFloat(priceText.replace(/[^\d.]/g, ''));
            });
            const shipping = 5.00;
            const taxRate = 0.08;
            const tax = subtotal * taxRate;
            const total = subtotal + shipping + tax;

            // Update totals in the summary
            const dtElements = document.querySelectorAll('dd.text-sm.font-medium');
            if (dtElements.length >= 3) {
                dtElements[0].textContent = '$' + subtotal.toFixed(2);
                dtElements[2].textContent = '$' + tax.toFixed(2);
            }
            const totalEl = document.querySelector('dd.text-lg.font-bold.text-blue-700');
            if (totalEl) totalEl.textContent = '$' + total.toFixed(2);

            // Update Place Order button
            if (placeOrderBtn) {
                placeOrderBtn.innerHTML = '<i data-lucide="shield-check" class="w-5 h-5 mr-2"></i>Place Order ($' + total.toFixed(2) + ')';
                lucide.createIcons();
            }
        }

        // Increase quantity
        document.querySelectorAll('.increase').forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const id = this.dataset.id;
                const input = document.querySelector('.qty-input[data-id="' + id + '"]');
                const newQty = parseInt(input.value) + 1;
                this.disabled = true;

                updateCartQuantity(id, newQty).then(data => {
                    input.value = newQty;
                    const priceEl = document.querySelector('[data-item-id="' + id + '"] p.text-sm.font-semibold:last-child');
                    if (priceEl && data.itemSubtotal) priceEl.textContent = '$' + data.itemSubtotal;
                    recalculateTotals();
                }).catch(() => alert('Could not update quantity'))
                  .finally(() => this.disabled = false);
            });
        });

        // Decrease quantity
        document.querySelectorAll('.decrease').forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const id = this.dataset.id;
                const input = document.querySelector('.qty-input[data-id="' + id + '"]');
                const newQty = Math.max(1, parseInt(input.value) - 1);
                this.disabled = true;

                updateCartQuantity(id, newQty).then(data => {
                    input.value = newQty;
                    const priceEl = document.querySelector('[data-item-id="' + id + '"] p.text-sm.font-semibold:last-child');
                    if (priceEl && data.itemSubtotal) priceEl.textContent = '$' + data.itemSubtotal;
                    recalculateTotals();
                }).catch(() => alert('Could not update quantity'))
                  .finally(() => this.disabled = false);
            });
        });

        // Remove item
        document.querySelectorAll('.remove-item').forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                if (!confirm('Remove this item from cart?')) return;
                const id = this.dataset.id;
                this.disabled = true;

                removeCartItem(id).then(() => {
                    const itemContainer = document.querySelector('[data-item-id="' + id + '"]');
                    if (itemContainer) itemContainer.remove();

                    if (document.querySelectorAll('[data-item-id]').length === 0) {
                        alert('Your cart is now empty!');
                        window.location.href = '{{ route("cart.index") }}';
                        return;
                    }
                    recalculateTotals();
                }).catch(() => alert('Could not remove item'))
                  .finally(() => this.disabled = false);
            });
        });
    });
</script>

</body>
</html>