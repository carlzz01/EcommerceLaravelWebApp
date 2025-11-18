<nav x-data="{ open: false }" class="bg-white border-b border-gray-200 shadow-sm sticky top-0 z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            
            <!-- Left Section: Logo & Brand Name -->
            <div class="shrink-0 flex items-center">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                    {{-- Logo/Image (Maaari mong palitan ito ng text na "BOUND & BEYOND" para mas minimalist) --}}
                    {{-- <img src="{{ asset('images/bound_beyond_logo.png') }}" alt="Bound & Beyond Logo" class="h-12 sm:h-16 md:h-20 w-auto object-contain"> --}}
                    
                    {{-- Brand Name - Ipinagpalit ang logo ng text para maging eksakto sa design --}}
                    <span class="text-xl font-extrabold tracking-widest text-gray-900 leading-none">BOUND & BEYOND</span>
                    
                    {{-- Tinanggal ang tagline para mas maging malinis ang look --}}
                </a>
            </div>

            <!-- Center Section: Navigation Links -->
            {{-- Inilipat ang navigation links sa gitna ng parent flex container --}}
            <div class="hidden lg:flex items-center space-x-8"> 
                @if(Auth::check() && Auth::user()->isAdmin())
                    <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="text-gray-700 hover:text-blue-600 transition duration-150 py-5 border-b-2 border-transparent hover:border-blue-600">
                        {{ __('Admin Dashboard') }}
                    </x-nav-link>
                @else
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-gray-700 hover:text-blue-600 transition duration-150 py-5 border-b-2 border-transparent hover:border-blue-600">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                @endif
                <x-nav-link :href="route('shop.index')" :active="request()->routeIs('shop.*')" class="text-gray-700 hover:text-blue-600 transition duration-150 py-5 border-b-2 border-transparent hover:border-blue-600">
                    {{ __('Shop') }}
                </x-nav-link>
                @if(Auth::check() && Auth::user()->isAdmin())
                    <x-nav-link :href="route('admin.products.index')" :active="request()->routeIs('admin.products.*')" class="text-gray-700 hover:text-blue-600 transition duration-150 py-5 border-b-2 border-transparent hover:border-blue-600">
                        {{ __('Admin Products') }}
                    </x-nav-link>
                    <x-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')" class="text-gray-700 hover:text-blue-600 transition duration-150 py-5 border-b-2 border-transparent hover:border-blue-600">
                        {{ __('Admin Categories') }}
                    </x-nav-link>
                    <x-nav-link :href="route('admin.wishlists.index')" :active="request()->routeIs('admin.wishlists.*')" class="text-gray-700 hover:text-blue-600 transition duration-150 py-5 border-b-2 border-transparent hover:border-blue-600">
                        {{ __('User Wishlists') }}
                    </x-nav-link>
                @endif
                <x-nav-link href="#" :active="false" class="text-gray-700 hover:text-blue-600 transition duration-150 py-5 border-b-2 border-transparent hover:border-blue-600">
                    {{ __('New Arrivals') }}
                </x-nav-link>
                <x-nav-link href="#" :active="false" class="text-gray-700 hover:text-blue-600 transition duration-150 py-5 border-b-2 border-transparent hover:border-blue-600">
                    {{ __('About Us') }}
                </x-nav-link>
                <x-nav-link href="#" :active="false" class="text-gray-700 hover:text-blue-600 transition duration-150 py-5 border-b-2 border-transparent hover:border-blue-600">
                    {{ __('Contact') }}
                </x-nav-link>
            </div>

            <!-- Right Section: Icons + Settings Dropdown -->
            <div class="flex items-center space-x-4">
                {{-- Search Icon (Idagdag ito para kumpleto ang minimalist icons) --}}
                <button class="text-gray-600 hover:text-blue-600 p-2 rounded-full hover:bg-gray-100 transition">
                    <i data-lucide="search" class="w-5 h-5"></i>
                </button>

                <!-- Wishlist (heart) - Using Lucide for consistency -->
                <a href="{{ route('wishlist.index') }}" class="text-gray-600 hover:text-blue-600 p-2 rounded-full hover:bg-gray-100 transition" aria-label="Wishlist">
                    <i data-lucide="heart" class="w-5 h-5"></i>
                </a>

                <!-- Cart (shopping bag) - Using Lucide for consistency -->
                <a href="{{ route('cart.index') }}" class="text-gray-600 hover:text-blue-600 p-2 rounded-full hover:bg-gray-100 transition" aria-label="Cart">
                    <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                </a>

                <!-- Settings Dropdown (User Profile) -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        {{-- User Icon (Pinalitan ang name dropdown ng user icon para sa minimalist look) --}}
                        <button class="text-gray-600 hover:text-blue-600 p-2 rounded-full hover:bg-gray-100 transition">
                            <i data-lucide="user" class="w-5 h-5"></i>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-2 text-sm text-gray-700 font-semibold border-b border-gray-100">
                            {{ Auth::user()->name }}
                        </div>
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger (for mobile view) -->
            <div class="-me-2 flex items-center lg:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
            <div :class="{'block': open, 'hidden': ! open}" class="hidden lg:hidden">
        {{-- Responsive Links --}}
        <div class="pt-2 pb-3 space-y-1">
            @if(Auth::check() && Auth::user()->isAdmin())
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                    {{ __('Admin Dashboard') }}
                </x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
            @endif
            <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                {{ __('Home') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('shop.index')" :active="request()->routeIs('shop.*')">
                {{ __('Shop') }}
            </x-responsive-nav-link>
            @if(Auth::check() && Auth::user()->isAdmin())
                <x-responsive-nav-link :href="route('admin.products.index')" :active="request()->routeIs('admin.products.*')">
                    {{ __('Admin Products') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">
                    {{ __('Admin Categories') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.wishlists.index')" :active="request()->routeIs('admin.wishlists.*')">
                    {{ __('User Wishlists') }}
                </x-responsive-nav-link>
            @endif
            {{-- Added the rest of the links --}}
            <x-responsive-nav-link :href="route('newarrivals.index')" :active="request()->routeIs('newarrivals.*')">
    {{ __('New Arrivals') }}
</x-responsive-nav-link>

<x-responsive-nav-link :href="route('aboutus.index')" :active="request()->routeIs('aboutus.*')">
    {{ __('About Us') }}
</x-responsive-nav-link>

<x-responsive-nav-link :href="route('contact.index')" :active="request()->routeIs('contact.*')">
    {{ __('Contact') }}
</x-responsive-nav-link>
        </div>

        {{-- Responsive Icons (Wishlist, Cart) --}}
        <div class="px-4 py-3 border-t border-gray-200 flex space-x-6">
            <a href="{{ route('wishlist.index') }}" class="flex items-center text-sm font-medium text-gray-600 hover:text-gray-800">
                <i data-lucide="heart" class="w-5 h-5 mr-2"></i> {{ __('Wishlist') }}
            </a>
            <a href="{{ route('cart.index') }}" class="flex items-center text-sm font-medium text-gray-600 hover:text-gray-800">
                <i data-lucide="shopping-cart" class="w-5 h-5 mr-2"></i> {{ __('Cart') }}
            </a>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
    
    {{-- I-include ito sa dulo ng Blade file para gumana ang Lucide icons --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
             if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
</nav>