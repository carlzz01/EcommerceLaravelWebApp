<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Bound & Beyond Stationery</title>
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
        .card-link {
            transition: all 0.3s ease;
        }
        .card-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px rgba(59, 130, 246, 0.1);
            border-color: #3b82f6;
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
                <a href="{{ route('profile.edit') }}" class="text-blue-600 font-bold transition duration-150 border-b-2 border-blue-600">Dashboard</a>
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
            
            <div class="bg-white p-6 sm:p-8 rounded-xl shadow-lg border-t-4 border-blue-600 mb-10">
                <h1 class="text-3xl font-extrabold text-gray-900 mb-2">
                    @php $user = Auth::user(); @endphp
                    @if($user && method_exists($user, 'isAdmin') && $user->isAdmin())
                        Welcome Back, Admin {{ $user->name ?? 'User' }}!
                    @else
                        Welcome Back, {{ $user->name ?? 'User' }}!
                    @endif
                </h1>
                <p class="text-gray-600">
                    This is your personal dashboard. Quick access to your store management and profile settings.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                <a href="{{ route('profile.edit') }}" class="card-link bg-white p-6 rounded-xl shadow-md border border-gray-200 flex flex-col items-center text-center">
                    <i data-lucide="user" class="w-10 h-10 text-blue-600 mb-3"></i>
                    <h2 class="text-lg font-bold text-gray-900">Profile & Security</h2>
                    <p class="text-sm text-gray-500 mt-1">Manage your account details and password.</p>
                </a>

                <a href="{{ route('wishlist.index') }}" class="card-link bg-white p-6 rounded-xl shadow-md border border-gray-200 flex flex-col items-center text-center">
                    <i data-lucide="heart" class="w-10 h-10 text-red-500 mb-3"></i>
                    <h2 class="text-lg font-bold text-gray-900">My Wishlist</h2>
                    <p class="text-sm text-gray-500 mt-1">View products you've saved for later.</p>
                </a>

                <a href="{{ route('cart.index') }}" class="card-link bg-white p-6 rounded-xl shadow-md border border-gray-200 flex flex-col items-center text-center hover:shadow-lg transition duration-200">
                    <i data-lucide="shopping-cart" class="w-10 h-10 text-blue-500 mb-3"></i>
                    <h2 class="text-lg font-bold text-gray-900">My Cart</h2>
                    <p class="text-sm text-gray-600 mt-1">Check the items you’ve added and proceed to checkout.</p>
                </a>

                @if (Auth::check() && Auth::user()->isAdmin())
                <a href="{{ route('admin.products.index') }}" class="card-link bg-white p-6 rounded-xl shadow-md border border-gray-200 flex flex-col items-center text-center">
                    <i data-lucide="package" class="w-10 h-10 text-green-600 mb-3"></i>
                    <h2 class="text-lg font-bold text-gray-900">Product Management</h2>
                    <p class="text-sm text-gray-500 mt-1">View, add, edit, or delete inventory.</p>
                </a>

                <a href="{{ route('admin.categories.index') }}" class="card-link bg-white p-6 rounded-xl shadow-md border border-gray-200 flex flex-col items-center text-center">
                    <i data-lucide="list-tree" class="w-10 h-10 text-amber-600 mb-3"></i>
                    <h2 class="text-lg font-bold text-gray-900">Category Management</h2>
                    <p class="text-sm text-gray-500 mt-1">Organize and structure your shop categories.</p>
                </a>
                @endif

            </div>
            
            <div class="mt-12">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Recent Activity</h2>
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
                    <p class="text-gray-500">No recent orders or activity to display.</p>
                    <a href="{{ route('shop.index') }}" class="mt-3 inline-block text-blue-600 hover:text-blue-800 font-semibold transition duration-150">Start Shopping</a>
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
    </script>
</body>
</html>