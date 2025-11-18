<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | Bound & Beyond Stationery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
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
<body class="antialiased flex flex-col min-h-screen">

    <header class="bg-white border-b border-gray-100 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
            <div class="text-2xl font-extrabold text-blue-800 tracking-wider">
                <a href="index.html">BOUND & BEYOND</a>
            </div>
            <nav class="flex items-center space-x-6 text-gray-600 font-medium">
                <a href="{{ route('shop.index') }}" class="hover:text-blue-600 transition duration-150">Shop</a>
                <a href="{{ route('login') }}" class="text-blue-600 font-bold transition duration-150 border-b-2 border-blue-600">Login</a>
            </nav>
        </div>
    </header>

    <main class="flex-grow flex items-center justify-center bg-gray-50 py-12">
        <div class="w-full max-w-md mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white p-8 sm:p-10 rounded-xl shadow-2xl border-t-4 border-blue-600">
                <div class="text-center mb-8">
                    <i data-lucide="sparkles" class="w-12 h-12 text-blue-600 mx-auto mb-3"></i>
                    <h1 class="text-3xl font-extrabold text-gray-900">
                        Create Your Account
                    </h1>
                    <p class="text-gray-600 mt-2">
                        Get started with Bound & Beyond today.
                    </p>
                </div>
                
                <form action="{{ route('register') }}" method="POST" class="space-y-6">
                    @csrf
                    @if($errors->any())
                        <div class="mb-4 text-sm text-red-700 bg-red-50 border border-red-100 px-4 py-2 rounded">
                            Please fix the errors below.
                        </div>
                    @endif
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                           <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required 
                               class="appearance-none block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               placeholder="John Doe">
                           @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email address</label>
                           <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required 
                               class="appearance-none block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               placeholder="you@example.com">
                           @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                           <input id="password" name="password" type="password" autocomplete="new-password" required 
                               class="appearance-none block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               placeholder="••••••••">
                           @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                           <input id="password_confirmation" name="password_confirmation" type="password" required 
                               class="appearance-none block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               placeholder="••••••••">
                    </div>

                    <div class="g-recaptcha" data-sitekey="6LeaTA4sAAAAAARmYakh6T360iic14DrahugvCKm"></div>

                    <div>
                        <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150">
                            Sign Up
                        </button>
                    </div>
                </form>

                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600">
                        Already have an account?
                        <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-500">
                            Log In
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-gray-900 text-white mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 border-b border-gray-700 pb-8 mb-8">
                <div><h5 class="text-xl font-extrabold mb-4 text-blue-300">Bound & Beyond</h5><p class="text-sm text-gray-400">Your source for premium, inspiring office stationery.</p></div>
                <div><h6 class="font-semibold mb-4 text-gray-200">Shop</h6><ul class="space-y-2 text-sm text-gray-400"><li><a href="shop.html" class="hover:text-blue-400 transition">All Products</a></li><li><a href="#" class="hover:text-blue-400 transition">Writing Instruments</a></li><li><a href="#" class="hover:text-blue-400 transition">Paper Products</a></li><li><a href="#" class="hover:text-blue-400 transition">Office Tools</a></li></ul></div>
                <div><h6 class="font-semibold mb-4 text-gray-200">Company</h6><ul class="space-y-2 text-sm text-gray-400"><li><a href="#" class="hover:text-blue-400 transition">About Us</a></li><li><a href="#" class="hover:text-blue-400 transition">Careers</a></li><li><a href="#" class="hover:text-blue-400 transition">Privacy Policy</a></li><li><a href="#" class="hover:text-blue-400 transition">Terms of Service</a></li></ul></div>
                <div><h6 class="font-semibold mb-4 text-gray-200">Support</h6><ul class="space-y-2 text-sm text-gray-400"><li>Email: support@boundbeyond.com</li><li><a href="#" class="hover:text-blue-400 transition">FAQs</a></li><li><a href="#" class="hover:text-blue-400 transition">Returns & Exchanges</a></li></ul></div>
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