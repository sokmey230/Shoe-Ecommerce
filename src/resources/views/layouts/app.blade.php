<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SneakPeak - @yield('title', 'Shoe Store')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { primary: '#00d4d4' }
                }
            }
        }
    </script>
    <style>
        body { background-color: #0a0a0a; color: white; }

        #main-nav {
            transition: background-color 0.3s ease, backdrop-filter 0.3s ease, box-shadow 0.3s ease;
        }

        #main-nav.nav-scrolled {
            background-color: rgba(0, 0, 0, 0.85) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 1px 20px rgba(0, 212, 212, 0.08);
        }
    </style>
</head>
<body>
    <nav id="main-nav" class="bg-black text-white px-8 py-4 sticky top-0 z-50 border-b border-gray-800">
        <div class="flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-xl font-black tracking-widest text-[#00d4d4]">
                SNEAKPEAK
            </a>

            <div class="hidden md:flex items-center gap-8 text-sm uppercase tracking-wide">
                <a href="{{ route('home') }}" class="hover:text-[#00d4d4] transition">Home</a>
                <a href="{{ route('products.index') }}" class="hover:text-[#00d4d4] transition">Shop</a>

                @auth
                    <a href="{{ route('cart.index') }}" class="hover:text-[#00d4d4] transition relative">
                        Cart
                        @php $cartCount = count(session()->get('cart', [])); @endphp
                        @if($cartCount > 0)
                            <span class="absolute -top-2 -right-3 bg-[#00d4d4] text-black text-xs font-black rounded-full w-5 h-5 flex items-center justify-center">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    <div class="relative" id="dropdown-wrapper">
                        <button onclick="toggleDropdown()"
                            class="flex items-center gap-2 hover:text-[#00d4d4] transition">
                            <div class="w-8 h-8 bg-[#00d4d4] rounded-full flex items-center justify-center text-black font-black text-sm">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <span>{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div id="user-dropdown"
                            class="hidden absolute right-0 mt-2 w-52 bg-[#111] border border-gray-800 rounded-xl shadow-xl py-2 z-50">
                            <div class="px-4 py-3 border-b border-gray-800">
                                <p class="text-white font-medium text-sm">{{ auth()->user()->name }}</p>
                                <p class="text-gray-500 text-xs">{{ auth()->user()->email }}</p>
                                <span class="text-xs text-[#00d4d4] uppercase">{{ auth()->user()->role }}</span>
                            </div>

                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}"
                                    class="block px-4 py-2 text-sm text-gray-400 hover:text-[#00d4d4] hover:bg-[#1a1a1a] transition">
                                    Dashboard
                                </a>
                                <a href="{{ route('admin.products.index') }}"
                                    class="block px-4 py-2 text-sm text-gray-400 hover:text-[#00d4d4] hover:bg-[#1a1a1a] transition">
                                    Manage Products
                                </a>
                                <a href="{{ route('admin.orders.index') }}"
                                    class="block px-4 py-2 text-sm text-gray-400 hover:text-[#00d4d4] hover:bg-[#1a1a1a] transition">
                                    Manage Orders
                                </a>
                            @else
                                <a href="{{ route('orders.index') }}"
                                    class="block px-4 py-2 text-sm text-gray-400 hover:text-[#00d4d4] hover:bg-[#1a1a1a] transition">
                                    My Orders
                                </a>
                            @endif

                            <div class="border-t border-gray-800 mt-2 pt-2">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-[#1a1a1a] transition">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="hover:text-[#00d4d4] transition">Login</a>
                    <a href="{{ route('register') }}"
                        class="bg-[#00d4d4] text-black px-5 py-1.5 rounded font-bold hover:opacity-90 transition">
                        Register
                    </a>
                @endauth
            </div>

            <button onclick="toggleMenu()" class="md:hidden text-white">
                <svg id="menu-icon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg id="close-icon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div id="mobile-menu" class="hidden md:hidden mt-4 pb-4 border-t border-gray-800 pt-4 space-y-3">
            <a href="{{ route('home') }}" class="block text-sm uppercase tracking-wide hover:text-[#00d4d4] transition">Home</a>
            <a href="{{ route('products.index') }}" class="block text-sm uppercase tracking-wide hover:text-[#00d4d4] transition">Shop</a>

            @auth
                @php $cartCount = count(session()->get('cart', [])); @endphp
                <a href="{{ route('cart.index') }}" class="block text-sm uppercase tracking-wide hover:text-[#00d4d4] transition">
                    Cart
                    @if($cartCount > 0)
                        <span class="bg-[#00d4d4] text-black text-xs font-black rounded-full px-2 py-0.5 ml-2">{{ $cartCount }}</span>
                    @endif
                </a>

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="block text-sm uppercase tracking-wide hover:text-[#00d4d4] transition">Dashboard</a>
                    <a href="{{ route('admin.products.index') }}" class="block text-sm uppercase tracking-wide hover:text-[#00d4d4] transition">Manage Products</a>
                    <a href="{{ route('admin.orders.index') }}" class="block text-sm uppercase tracking-wide hover:text-[#00d4d4] transition">Manage Orders</a>
                @else
                    <a href="{{ route('orders.index') }}" class="block text-sm uppercase tracking-wide hover:text-[#00d4d4] transition">My Orders</a>
                @endif

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-sm uppercase tracking-wide text-red-400 hover:text-red-300 transition">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block text-sm uppercase tracking-wide hover:text-[#00d4d4] transition">Login</a>
                <a href="{{ route('register') }}" class="block text-sm uppercase tracking-wide hover:text-[#00d4d4] transition">Register</a>
            @endauth
        </div>
    </nav>

    @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/20 text-green-400 px-6 py-3 text-sm text-center">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-500/10 border border-red-500/20 text-red-400 px-6 py-3 text-sm text-center">
            {{ session('error') }}
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="bg-black border-t border-gray-800 px-12 py-8 text-center text-gray-500 text-sm mt-20">
        © 2026 SneakPeak. All rights reserved.
    </footer>

    <script>
        function toggleMenu() {
            const menu = document.getElementById('mobile-menu');
            const menuIcon = document.getElementById('menu-icon');
            const closeIcon = document.getElementById('close-icon');
            menu.classList.toggle('hidden');
            menuIcon.classList.toggle('hidden');
            closeIcon.classList.toggle('hidden');
        }

        function toggleDropdown() {
            document.getElementById('user-dropdown').classList.toggle('hidden');
        }

        document.addEventListener('click', function(e) {
            const wrapper = document.getElementById('dropdown-wrapper');
            const dropdown = document.getElementById('user-dropdown');
            if (wrapper && dropdown && !wrapper.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });

        window.addEventListener('scroll', function () {
            const nav = document.getElementById('main-nav');
            if (window.scrollY > 10) {
                nav.classList.add('nav-scrolled');
            } else {
                nav.classList.remove('nav-scrolled');
            }
        });
    </script>

    @yield('scripts')
</body>
</html>