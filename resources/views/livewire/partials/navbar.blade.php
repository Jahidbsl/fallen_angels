<header class="sticky top-0 z-50 bg-white shadow">
    <!-- Top Search Bar -->
    <div class="bg-gray-100 px-4 py-2">
        <div class="max-w-7xl mx-auto flex justify-center relative">
            <!-- Search Input -->
            <input wire:model="search" id="search-input" type="text" placeholder="Search or enter Product name"
                class="w-full max-w-xl border border-gray-300 rounded-md px-4 py-2 pr-10 focus:outline-none focus:border-blue-700">

            <!-- Loading Spinner -->
            <div id="search-spinner" class="absolute right-2 top-1/2 -translate-y-1/2 hidden">
                <svg class="w-5 h-5 text-blue-700 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v2a6 6 0 00-6 6H4z">
                    </path>
                </svg>
            </div>
        </div>

        
    </div>
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <!-- Logo -->
            <div class="flex items-center">
                <span class="text-2xl font-bold text-black">
                    Fallen <span class="text-blue-700 italic">Angels</span>
                </span>
            </div>

            <!-- Desktop Navigation Links -->
            <div class="hidden md:flex items-center space-x-6">
                <a wire:navigate href="/"
                    class="font-medium {{ request()->is('/') ? 'text-blue-600' : 'text-gray-500' }} py-3 md:py-6">
                    Home
                </a>

                <a wire:navigate href="/categories"
                    class="font-medium {{ request()->is('categories') ? 'text-blue-600' : 'text-gray-500' }} hover:text-gray-400 py-3 md:py-6">
                    Categories
                </a>

                <a wire:navigate href="/products"
                    class="font-medium {{ request()->is('products') ? 'text-blue-600' : 'text-gray-500' }} hover:text-gray-400 py-3 md:py-6">
                    Products
                </a>

                <!-- Cart -->
                <a wire:navigate href="/cart"
                    class="font-medium flex items-center {{ request()->is('cart') ? 'text-blue-600' : 'text-gray-500' }} hover:text-gray-400 py-3 md:py-6">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-5 h-5 mr-1">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                    </svg>
                    <span class="mr-1">Cart</span>
                    <span
                        class="py-0.5 px-1.5 rounded-full text-xs font-medium bg-blue-50 border border-blue-200 text-blue-600">
                        {{ $total_count }}
                    </span>
                </a>
            </div>
            

            <!-- Desktop Right Side (Login or User Menu) -->
            <div class="hidden md:flex items-center space-x-4">
                @guest
                    <a wire:navigate href="/login"
                        class="py-2.5 px-4 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z" />
                        </svg>
                        Log in
                    </a>
                @endguest

                @auth
                    <!-- User Dropdown -->
                    <div  class="relative">
                        <button id="user-menu-button"
                            class="flex items-center text-gray-500 hover:text-gray-700 font-medium focus:outline-none">
                            {{ auth()->user()->name }}
                            <svg class="ml-2 w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                        <div id="user-dropdown"
                            class="absolute right-0 mt-2 w-40 bg-white border rounded-lg shadow-lg hidden">
                            <a  wire:navigate href="/my-orders" class="block px-4 py-2 text-sm hover:bg-gray-100">My
                                Orders</a>
                            <a  wire:navigate href="/account" class="block px-4 py-2 text-sm hover:bg-gray-100">My
                                Account</a>
                            <a  wire:navigate href="/logout" class="block px-4 py-2 text-sm hover:bg-gray-100">Logout</a>
                        </div>
                    </div>
                @endauth
            </div>
            

            <!-- Mobile Menu Button -->
            <div class="md:hidden flex items-center">
                <button id="mobile-menu-button" class="text-gray-800 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Dropdown Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white shadow-md">
        <div class="space-y-2 px-4 py-3">
            <a wire:navigate href="/"
                class="block {{ request()->is('/') ? 'text-blue-600' : 'text-gray-500' }}">Home</a>
            <a wire:navigate href="/categories"
                class="block {{ request()->is('categories') ? 'text-blue-600' : 'text-gray-500' }}">Categories</a>
            <a wire:navigate href="/products"
                class="block {{ request()->is('products') ? 'text-blue-600' : 'text-gray-500' }}">Products</a>
            <a wire:navigate href="/cart"
                class="block flex items-center {{ request()->is('cart') ? 'text-blue-600' : 'text-gray-500' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-1" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                </svg>
                Cart
                <span
                    class="ml-2 py-0.5 px-1.5 rounded-full text-xs font-medium bg-blue-50 border border-blue-200 text-blue-600">
                    {{ $total_count }}
                </span>
            </a>

            @guest
                <a wire:navigate href="/login"
                    class="block bg-blue-600 text-white text-center px-4 py-2 rounded-md hover:bg-blue-700">
                    Log in
                </a>
            @endguest

            @auth
                <div class="border-t pt-2">
                    <a wire:navigate href="/my-orders" class="block px-4 py-2 hover:bg-gray-100">My Orders</a>
                    <a wire:navigate href="/account" class="block px-4 py-2 hover:bg-gray-100">My Account</a>
                    <a wire:navigate href="/logout" class="block px-4 py-2 hover:bg-gray-100">Logout</a>
                </div>
            @endauth
        </div>
    </div>
</header>

<script>
    // Mobile menu toggle
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    mobileMenuButton.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });

    // User dropdown toggle
    const userMenuButton = document.getElementById('user-menu-button');
    const userDropdown = document.getElementById('user-dropdown');

    if (userMenuButton) {
        userMenuButton.addEventListener('click', (e) => {
            e.stopPropagation();
            userDropdown.classList.toggle('hidden');
        });

        // Close when clicking outside
        window.addEventListener('click', (e) => {
            if (!userDropdown.contains(e.target) && !userMenuButton.contains(e.target)) {
                userDropdown.classList.add('hidden');
            }
        });
    }
</script>
