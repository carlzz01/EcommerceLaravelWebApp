<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You for Your Order! | Bound & Beyond Stationery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* [Theme Styles] */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
        
        :root {
            --primary-color: #3b82f6; 
            --success-color: #10b981; /* Emerald Green */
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

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.5s ease-out;
        }
    </style>
</head>
<body class="antialiased">

    {{-- Simplified "Secure" Header for Checkout (Keeping Brand) --}}
    <header class="bg-white border-b border-gray-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="text-3xl font-extrabold text-blue-800 tracking-wider text-center">
                <a href="{{ route('home') }}">BOUND & BEYOND</a>
            </div>
        </div>
    </header>

    <main class="bg-gray-50 py-12 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Success Notification --}}
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-lg shadow-md animate-fadeIn">
                    <div class="flex items-center">
                        <i data-lucide="check-circle" class="w-6 h-6 text-emerald-600 mr-3"></i>
                        <div>
                            <h3 class="font-bold text-emerald-800">Order Placed Successfully!</h3>
                            <p class="text-sm text-emerald-700">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if(isset($order))
            <div class="bg-white p-8 sm:p-12 rounded-2xl shadow-2xl border-t-8 border-emerald-500 text-center">
                
                {{-- Success Icon --}}
                <div class="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i data-lucide="check-circle" class="w-10 h-10 text-emerald-500"></i>
                </div>
                
                {{-- Main Message --}}
                <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-4">
                    Thank You for Your Order!
                </h1>
                <p class="text-lg text-gray-600 mb-8">
                    We have successfully received your order. Your product is on its way.
                </p>

                {{-- Order Summary Card --}}
                <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 text-left mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Order Details</h2>
                    
                    <dl class="space-y-3 text-gray-700">
                        <div class="flex justify-between items-center border-b border-gray-200 pb-2">
                            <dt class="font-medium text-gray-600">Order ID:</dt>
                            <dd class="font-semibold text-gray-900">#{{ $order->order_number }}</dd>
                        </div>
                        <div class="flex justify-between items-center border-b border-gray-200 pb-2">
                            <dt class="font-medium text-gray-600">Date:</dt>
                            <dd class="font-semibold text-gray-900">{{ \Carbon\Carbon::parse($order->created_at)->format('F j, Y') }}</dd>
                        </div>
                        <div class="flex justify-between items-center border-b border-gray-200 pb-2">
                            <dt class="font-medium text-gray-600">Payment Method:</dt>
                            {{-- Convert payment method key to readable name --}}
                            <dd class="font-semibold text-gray-900 capitalize">
                                @if($order->payment_method == 'gcash') GCash @elseif($order->payment_method == 'cod') Cash on Delivery (COD) @else Credit/Debit Card @endif
                                ({{ $order->status }})
                            </dd>
                        </div>
                        <div class="flex justify-between items-center border-b border-gray-200 pb-2">
                            <dt class="font-medium text-gray-600">Status:</dt>
                            <dd class="font-semibold">
                                @if($order->status === 'completed')
                                    <span class="px-3 py-1 bg-emerald-100 text-emerald-800 rounded-full text-sm">Completed</span>
                                @elseif($order->status === 'pending')
                                    <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm">Pending</span>
                                @elseif($order->status === 'shipped')
                                    <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">Shipped</span>
                                @else
                                    <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm capitalize">{{ $order->status }}</span>
                                @endif
                            </dd>
                        </div>
                        <div class="flex justify-between items-center pt-2">
                            <dt class="text-xl font-bold text-gray-900">Total Amount:</dt>
                            <dd class="text-2xl font-extrabold text-blue-700">${{ number_format($order->total_price, 2) }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Shipping Address --}}
                <div class="bg-blue-50 p-6 rounded-xl border border-blue-200 text-left mb-8">
                    <h3 class="text-lg font-bold text-blue-900 mb-3 flex items-center">
                        <i data-lucide="map-pin" class="w-5 h-5 mr-2"></i>
                        Shipping Address
                    </h3>
                    <p class="text-gray-700">
                        <strong>{{ $order->name }}</strong><br>
                        {{ $order->address_line_1 }}<br>
                        {{ $order->city }}, {{ $order->postal_code }}<br>
                        @if($order->phone)
                            Phone: {{ $order->phone }}
                        @endif
                    </p>
                </div>
                
                {{-- Next Steps and Email Confirmation --}}
                <div class="text-gray-700 mb-10">
                    <p class="font-semibold flex items-start justify-center mb-4">
                        <i data-lucide="mail" class="w-5 h-5 mr-2 mt-0.5 text-blue-600"></i>
                        An email confirmation has been sent to: <span class="text-blue-700 font-bold ml-1">{{ $order->email }}</span>
                    </p>
                    <p class="text-sm">
                        Please check your spam folder if you do not see it within a few minutes.
                    </p>
                </div>

                {{-- CTAs --}}
                <div class="flex flex-col sm:flex-row justify-center space-y-3 sm:space-y-0 sm:space-x-4">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-8 py-3 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition cta-button">
                        <i data-lucide="dashboard" class="w-4 h-4 mr-2"></i>
                        Return to Dashboard
                    </a>
                    <a href="{{ route('shop.index') }}" class="inline-flex items-center justify-center px-8 py-3 bg-gray-600 text-white font-bold rounded-xl hover:bg-gray-700 transition cta-button">
                        <i data-lucide="shopping-bag" class="w-4 h-4 mr-2"></i>
                        Continue Shopping
                    </a>
                </div>
                
            </div>
            @else
                {{-- Fallback message if no order is found --}}
                <div class="text-center py-16 bg-white rounded-xl shadow-lg border border-gray-100">
                    <i data-lucide="alert-triangle" class="w-16 h-16 mx-auto text-amber-500 mb-4"></i>
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Order Not Found.</h2>
                    <p class="text-gray-600 mb-6">Please check your email for the order details or contact support.</p>
                    <a href="{{ route('dashbaord') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-bold rounded-xl cta-button hover:bg-blue-700">
                        Return to Dashboard
                    </a>
                </div>
            @endif
        </div>
    </main>

    <footer class="bg-gray-900 text-white mt-12 py-8">
        {{-- Footer content here --}}
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>