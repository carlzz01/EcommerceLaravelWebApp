<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Careers | Bound & Beyond Stationery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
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
                    <i data-lucide="briefcase" class="w-8 h-8 text-blue-600 mr-3"></i>
                    Join the Bound & Beyond Team
                </h1>
                
                <p class="text-lg text-gray-600 mb-8">
                    We're a passionate team dedicated to crafting premium stationery that inspires creativity and productivity. If you're ready to make a mark, check out our current openings.
                </p>

                <div class="space-y-6">
                    <h2 class="text-2xl font-bold text-gray-800 border-b pb-2">Current Openings</h2>
                    
                    <div class="border border-gray-200 p-4 rounded-lg bg-gray-50 hover:shadow-md transition duration-200">
                        <h3 class="text-xl font-semibold text-blue-600">E-commerce Marketing Specialist</h3>
                        <p class="text-gray-700 mt-1">Location: Malabon City / Flexible | Full-Time</p>
                        <p class="text-gray-500 text-sm mt-2">
                            Plan and execute online marketing campaigns across social media and email platforms. Optimize website content and product listings for SEO. Analyze traffic and sales metrics. Collaborate with design and product teams.
                        </p>
                        <p class="text-gray-700 mt-2"><strong>Salary:</strong> ₱25,000–₱40,000 per month</p>
                    </div>

                    <div class="border border-gray-200 p-4 rounded-lg bg-gray-50 hover:shadow-md transition duration-200">
                        <h3 class="text-xl font-semibold text-blue-600">Product Designer (Stationery Focus)</h3>
                        <p class="text-gray-700 mt-1">Location: Main Office | Full-Time</p>
                        <p class="text-gray-500 text-sm mt-2">
                            Design creative and functional stationery products. Develop prototypes and mockups. Work with suppliers for quality and timely delivery. Maintain brand consistency.
                        </p>
                        <p class="text-gray-700 mt-2"><strong>Salary:</strong> ₱22,000–₱35,000 per month</p>
                    </div>

                    <div class="border border-gray-200 p-4 rounded-lg bg-gray-50 hover:shadow-md transition duration-200">
                        <h3 class="text-xl font-semibold text-blue-600">Customer Support Associate</h3>
                        <p class="text-gray-700 mt-1">Location: Malabon City | Part-Time</p>
                        <p class="text-gray-500 text-sm mt-2">
                            Respond to customer inquiries via email, chat, or social media. Assist with order tracking, returns, and product information. Maintain high customer satisfaction.
                        </p>
                        <p class="text-gray-700 mt-2"><strong>Salary:</strong> ₱500–₱600 per hour</p>
                    </div>

                    <div class="mt-8 pt-4 border-t">
                        <p class="text-gray-700">
                            Don't see a role for you? Send your resume to <a href="mailto:carldelacruz0321@gmail.com" class="text-blue-600 hover:text-blue-800 font-semibold">carldelacruz0321@gmail.com</a>. We're always looking for talented individuals!
                        </p>
                    </div>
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
