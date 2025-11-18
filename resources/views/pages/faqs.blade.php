<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQs | Bound & Beyond Stationery</title>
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
        .accordion-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }
        .accordion-item.active .accordion-content {
            max-height: 500px; /* Adjust as needed for content height */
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
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="bg-white p-6 sm:p-10 rounded-xl shadow-lg border-t-4 border-blue-600">
                <h1 class="text-4xl font-extrabold text-gray-900 mb-6 flex items-center">
                    <i data-lucide="help-circle" class="w-8 h-8 text-blue-600 mr-3"></i>
                    Frequently Asked Questions (FAQs)
                </h1>
                
                <p class="text-lg text-gray-600 mb-8">
                    Find quick answers to our most common customer queries.
                </p>

                <div id="faq-accordion" class="space-y-4">

                    <div class="accordion-item border border-gray-200 rounded-lg">
                        <button class="accordion-header w-full flex justify-between items-center p-4 text-left font-semibold text-gray-800 bg-gray-50 hover:bg-gray-100 transition duration-200" onclick="toggleAccordion(this)">
                            <span>What are your shipping options?</span>
                            <i data-lucide="chevron-down" class="w-5 h-5 transition-transform duration-300"></i>
                        </button>
                        <div class="accordion-content">
                            <div class="p-4 pt-0 text-gray-700">
                                We offer standard and expedited shipping options. Standard shipping usually takes 5-7 business days, while expedited takes 2-3 business days. Shipping costs are calculated at checkout based on your location and chosen method.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border border-gray-200 rounded-lg">
                        <button class="accordion-header w-full flex justify-between items-center p-4 text-left font-semibold text-gray-800 bg-gray-50 hover:bg-gray-100 transition duration-200" onclick="toggleAccordion(this)">
                            <span>What is your return policy?</span>
                            <i data-lucide="chevron-down" class="w-5 h-5 transition-transform duration-300"></i>
                        </button>
                        <div class="accordion-content">
                            <div class="p-4 pt-0 text-gray-700">
                                You can return most unused items within 30 days of purchase for a full refund or exchange. Custom or personalized items are generally non-returnable. Please see our <a href="{{ route('returns.index') }}" class="text-blue-600 hover:underline">Returns & Exchanges</a> page for full details.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item border border-gray-200 rounded-lg">
                        <button class="accordion-header w-full flex justify-between items-center p-4 text-left font-semibold text-gray-800 bg-gray-50 hover:bg-gray-100 transition duration-200" onclick="toggleAccordion(this)">
                            <span>Do you offer bulk or wholesale ordering?</span>
                            <i data-lucide="chevron-down" class="w-5 h-5 transition-transform duration-300"></i>
                        </button>
                        <div class="accordion-content">
                            <div class="p-4 pt-0 text-gray-700">
                                Yes, we offer special pricing for bulk and wholesale orders. Please contact our sales team at <a href="mailto:carldelacruz0321@gmail.com" class="text-blue-600 hover:underline">carldelacruz0321@gmail.com</a> with your requirements for a custom quote.
                            </div>
                        </div>
                    </div>

                </div>

                <div class="mt-10 pt-4 border-t border-gray-200">
                    <p class="text-lg font-semibold text-gray-800">Need more help?</p>
                    <p class="text-gray-700 mt-2">
                        If you can't find the answer to your question, feel free to email our support team directly at <a href="mailto:carldelacruz0321@gmail.com" class="text-blue-600 hover:text-blue-800 font-semibold">carldelacruz0321@gmail.com</a>.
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

        function toggleAccordion(button) {
            const item = button.closest('.accordion-item');
            const content = item.querySelector('.accordion-content');
            const icon = button.querySelector('i');

            if (item.classList.contains('active')) {
                item.classList.remove('active');
                content.style.maxHeight = '0';
                icon.style.transform = 'rotate(0deg)';
            } else {
                // Close all other open items
                document.querySelectorAll('.accordion-item.active').forEach(openItem => {
                    if (openItem !== item) {
                        openItem.classList.remove('active');
                        openItem.querySelector('.accordion-content').style.maxHeight = '0';
                        openItem.querySelector('.accordion-header i').style.transform = 'rotate(0deg)';
                    }
                });

                // Open the clicked item
                item.classList.add('active');
                // Set max-height to scrollHeight to allow for smooth opening
                content.style.maxHeight = content.scrollHeight + 'px'; 
                icon.style.transform = 'rotate(180deg)';
            }
        }
    </script>
</body>
</html>