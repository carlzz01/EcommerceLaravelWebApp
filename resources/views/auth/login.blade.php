<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Bound & Beyond Stationery</title>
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
                <a href="#">BOUND & BEYOND</a>
            </div>
            <nav class="flex items-center space-x-6 text-gray-600 font-medium">
                <a href="{{ route('shop.index') }}" class="hover:text-blue-600 transition duration-150">Shop</a>
                <a href="{{ route('register') }}" class="text-blue-600 font-bold transition duration-150 border-b-2 border-blue-600">Sign In</a>
            </nav>
        </div>
    </header>

    <main class="flex-grow flex items-center justify-center bg-gray-50 py-12">
        <div class="w-full max-w-md mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white p-8 sm:p-10 rounded-xl shadow-2xl border-t-4 border-blue-600">
                <div class="text-center mb-8">
                    <i data-lucide="user-circle" class="w-12 h-12 text-blue-600 mx-auto mb-3"></i>
                    <h1 class="text-3xl font-extrabold text-gray-900">
                        Sign In to Your Account
                    </h1>
                    <p class="text-gray-600 mt-2">
                        Welcome back! Please enter your credentials.
                    </p>
                </div>
                
                <form action="{{ route('login') }}" method="POST" class="space-y-6">
                    @csrf
                    @if(session('status'))
                        <div class="mb-4 text-sm text-green-700 bg-green-50 border border-green-100 px-4 py-2 rounded">{{ session('status') }}</div>
                    @endif
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email address</label>
                           <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required 
                               class="appearance-none block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               placeholder="Carlpogi@example.com">
                           @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                           <input id="password" name="password" type="password" autocomplete="current-password" required 
                               class="appearance-none block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               placeholder="••••••••">
                           @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    {{-- If you use Google reCAPTCHA, show the widget when a site key is configured. --}}
                    @if(config('services.recaptcha.site_key'))
                        <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                    @endif

                    <div class="flex items-center justify-between mt-2">
                        <div class="flex items-center">
                            <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" {{ old('remember') ? 'checked' : '' }}>
                            <label for="remember" class="ml-2 block text-sm text-gray-700">Remember me</label>
                        </div>
                        <div class="text-sm">
                            <a href="{{ route('password.request') }}" class="font-medium text-blue-600 hover:text-blue-500">Forgot your password?</a>
                        </div>
                    </div>

                    <div>
                        <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150">
                            Log In
                        </button>
                    </div>
                </form>

                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600">
                        Don't have an account?
                        <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-500">
                            Sign up now
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </main>

        
    <script>
        lucide.createIcons();
    </script>
</body>
</html>