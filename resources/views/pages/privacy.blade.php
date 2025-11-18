<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy | Bound & Beyond Stationery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* [Theme Styles] */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f9fafb;
            color: #1f2937;
            line-height: 1.6;
        }
    </style>
</head>
<body class="antialiased">

    <header class="sticky top-0 z-50 bg-white border-b border-gray-100 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
            <div class="text-2xl font-extrabold text-blue-800 tracking-wider">
                <a href="{{ route('aboutus.index') }}">BOUND & BEYOND</a>
            </div>
            <nav class="flex items-center space-x-6 text-gray-600 font-medium">
                <a href="{{ route('shop.index') }}" class="hover:text-blue-600 transition duration-150">Shop</a>
                <a href="{{ route('profile.edit') }}" class="hover:text-blue-600 transition duration-150">Dashboard</a>
                {{-- Add Logout Form --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-600 hover:text-red-800 transition duration-150">Log Out</button>
                </form>
            </nav>
        </div>
    </header>

    <main class="bg-gray-50 py-12 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="bg-white p-6 sm:p-10 rounded-xl shadow-lg border-t-4 border-blue-600">
                <h1 class="text-4xl font-extrabold text-gray-900 mb-6 flex items-center">
                    <i data-lucide="shield" class="w-8 h-8 text-blue-600 mr-3"></i>
                    Privacy Policy
                </h1>
                
                <p class="text-sm text-gray-500 mb-8">
                    *Last updated: November 18, 2025*
                </p>

                <div class="space-y-8 text-gray-700">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-3">1. Information We Collect</h2>
                        <p>We collect personal information you voluntarily provide to us when registering, making purchases, or contacting us. This includes your **name, email address, shipping address, and payment information** (processed securely by third-party processors).</p>
                    </div>

                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-3">2. How We Use Your Information</h2>
                        <ul class="list-disc ml-6 space-y-2">
                            <li>To **process and fulfill your orders**.</li>
                            <li>To **communicate with you** about your orders, products, services, and promotional offers.</li>
                            <li>To **improve our website and services**.</li>
                        </ul>
                    </div>

                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-3">3. Data Sharing and Disclosure</h2>
                        <p>We do not sell or trade your personal information. We may share data with **third-party service providers** necessary to perform services on our behalf, such as payment processing and shipping.</p>
                    </div>

                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-3">4. Security of Your Information</h2>
                        <p>We use administrative, technical, and physical security measures to protect your personal information. However, no electronic transmission over the internet can be guaranteed to be 100% secure.</p>
                    </div>

                    <p class="pt-4 border-t text-sm text-gray-600">
                        For any questions regarding this policy, please contact us at <a href="mailto:carldelacruz0321@gmail.com" class="text-blue-600 hover:text-blue-800 font-semibold">carldelacruz0321@gmail.com</a>.
                    </p>
                </div>

            </div>
            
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
                        <li><a href="{{ route('shop.index') }}" class="hover:text-blue-400 transition">All Products</a></li>
                        <li><a href="http://127.0.0.1:8000/shop?category=3" class="hover:text-blue-400 transition">Writing Instruments</a></li>
                        <li><a href="http://127.0.0.1:8000/shop?category=4" class="hover:text-blue-400 transition">Paper Products</a></li>
                        <li><a href="http://127.0.0.1:8000/shop?category=5" class="hover:text-blue-400 transition">Office Tools &amp; Accessories</a></li>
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
    </script>
</body>
</html>