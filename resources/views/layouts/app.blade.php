<!DOCTYPE html>
<html lang="vi" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SunMarket — Premium Footwear')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
                    colors: {
                        'brand': {
                            'primary': '#2563EB',
                            'secondary': '#60A5FA',
                            'sale': '#FF6B00',
                            'bg': '#F5F9FF',
                        }
                    },
                    animation: { 
                        'marquee': 'marquee 40s linear infinite',
                        'float': 'float 3s ease-in-out infinite'
                    },
                    keyframes: { 
                        marquee: { '0%': { transform: 'translateX(0)' }, '100%': { transform: 'translateX(-50%)' } },
                        float: { '0%, 100%': { transform: 'translateY(0px)' }, '50%': { transform: 'translateY(-10px)' } }
                    }
                }
            }
        }
    </script>
    <script defer src="https://unpkg.com/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        * { -webkit-font-smoothing: antialiased; }
        body { background: #F5F9FF; }
        .product-card-img { transition: transform 0.5s cubic-bezier(0.25,0.46,0.45,0.94); }
        .product-card:hover .product-card-img { transform: scale(1.08); }
        .nav-underline::after { content:''; position:absolute; bottom:-4px; left:0; right:0; height:3px; background:#2563EB; transform:scaleX(0); transition:transform 0.2s ease; border-radius:2px; }
        .nav-underline:hover::after { transform:scaleX(1); }
        .input-field { border:2px solid #E2E8F0; border-radius:0.75rem; padding:0.75rem 1rem; font-size:0.875rem; width:100%; transition:all 0.2s; background:white; color:#1E293B; }
        .input-field:focus { outline:none; border-color:#2563EB; box-shadow:0 0 0 3px rgba(37,99,235,0.1); }
        .input-field.is-invalid { border-color:#ef4444; }
        .error-msg { color:#ef4444; font-size:0.75rem; margin-top:0.25rem; }
        .badge-sale { background: linear-gradient(135deg, #FF6B00 0%, #FF8533 100%); }
        .hover-lift { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .hover-lift:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,0.1); }
    </style>
    @stack('styles')
</head>
<body class="font-sans bg-[#F5F9FF] text-slate-900 antialiased">

{{-- Announcement bar --}}
<div class="bg-gradient-to-r from-blue-600 to-blue-500 text-white text-xs font-medium text-center py-2.5 overflow-hidden">
    <div class="inline-flex gap-16 whitespace-nowrap animate-[marquee_40s_linear_infinite]">
        <span>✦ Free shipping on orders over 500,000đ</span>
        <span>✦ New Season Collection — Up to 40% OFF</span>
        <span>✦ Authentic Products · 100% Genuine</span>
        <span>✦ Free Returns within 30 Days</span>
        <span>✦ Free shipping on orders over 500,000đ</span>
        <span>✦ New Season Collection — Up to 40% OFF</span>
        <span>✦ Authentic Products · 100% Genuine</span>
        <span>✦ Free Returns within 30 Days</span>
    </div>
</div>

{{-- Navbar --}}
<nav class="bg-white/95 backdrop-blur-md border-b border-gray-100 sticky top-0 z-50 shadow-sm"
     x-data="{ mobileOpen: false, searchOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center h-16 gap-4">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 flex-shrink-0 group">
                <div class="w-9 h-9 bg-gradient-to-br from-blue-600 to-blue-500 rounded-xl flex items-center justify-center group-hover:scale-105 transition-transform duration-200">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z"/>
                    </svg>
                </div>
                <span class="text-xl font-black tracking-tight text-slate-900">SunMarket</span>
            </a>

            {{-- Desktop nav --}}
            <div class="hidden md:flex items-center gap-8 ml-8">
                <a href="{{ route('products.index', ['category' => 'giay-the-thao']) }}" class="nav-underline relative text-sm font-semibold text-slate-700 hover:text-blue-600 transition-colors">Running</a>
                <a href="{{ route('products.index', ['category' => 'giay-sneaker']) }}" class="nav-underline relative text-sm font-semibold text-slate-700 hover:text-blue-600 transition-colors">Sneakers</a>
                <a href="{{ route('products.index', ['category' => 'giay-chay-bo']) }}" class="nav-underline relative text-sm font-semibold text-slate-700 hover:text-blue-600 transition-colors">Training</a>
                <a href="{{ route('products.index', ['category' => 'giay-cong-so']) }}" class="nav-underline relative text-sm font-semibold text-slate-700 hover:text-blue-600 transition-colors">Casual</a>
                <a href="{{ route('products.index') }}" class="text-sm font-bold badge-sale text-white px-3 py-1.5 rounded-full">SALE 🔥</a>
            </div>

            <div class="flex items-center gap-1 ml-auto">
                {{-- Search --}}
                <button @click="searchOpen = !searchOpen"
                        class="p-2.5 text-slate-600 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>

                @auth
                {{-- Cart --}}
                <a href="{{ route('cart.index') }}" class="relative p-2.5 text-slate-600 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    @php $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity'); @endphp
                    @if($cartCount > 0)
                    <span class="absolute -top-0.5 -right-0.5 min-w-[1.1rem] h-[1.1rem] bg-gradient-to-r from-blue-600 to-blue-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center shadow-sm">{{ $cartCount > 9 ? '9+' : $cartCount }}</span>
                    @endif
                </a>

                {{-- User dropdown --}}
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.outside="open = false"
                            class="flex items-center gap-1.5 p-1.5 hover:bg-blue-50 rounded-xl transition-all">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-blue-500 rounded-full flex items-center justify-center text-white text-xs font-bold shadow-sm">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <svg class="w-3.5 h-3.5 text-slate-400 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden z-50">
                        <div class="px-4 py-3 bg-gray-50 border-b border-gray-100">
                            <p class="text-sm font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                        </div>
                        <div class="py-1">
                            <a href="{{ route('orders.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                Đơn hàng của tôi
                            </a>
                        </div>
                        <div class="border-t border-gray-100 py-1">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="flex items-center gap-3 w-full px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    Đăng xuất
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @else
                <div class="hidden sm:flex items-center gap-2 ml-1">
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 hover:text-blue-600 px-4 py-2 rounded-xl hover:bg-blue-50 transition-all">Đăng nhập</a>
                    <a href="{{ route('register') }}" class="text-sm font-bold bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-700 hover:to-blue-600 text-white px-5 py-2 rounded-xl transition-all shadow-sm hover:shadow-md">Đăng ký</a>
                </div>
                @endauth

                {{-- Mobile burger --}}
                <button @click="mobileOpen = !mobileOpen"
                        class="md:hidden p-2 text-gray-500 hover:text-gray-950 hover:bg-gray-50 rounded-xl transition-all ml-1">
                    <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Search bar --}}
        <div x-show="searchOpen" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="pb-3 pt-0.5">
            <form action="{{ route('products.search') }}" method="GET">
                <div class="relative">
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" name="q" value="{{ request('q') }}" autofocus
                           placeholder="Tìm Nike, Adidas, Sneaker, Sandal..."
                           class="input-field pl-10 py-3">
                </div>
            </form>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div x-show="mobileOpen" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="md:hidden border-t border-gray-100">
        <div class="px-4 py-3 space-y-0.5">
            <a href="{{ route('products.index', ['category' => 'giay-the-thao']) }}" class="block px-3 py-2.5 text-sm font-medium text-gray-700 hover:text-gray-950 hover:bg-gray-50 rounded-xl">Thể Thao</a>
            <a href="{{ route('products.index', ['category' => 'giay-sneaker']) }}" class="block px-3 py-2.5 text-sm font-medium text-gray-700 hover:text-gray-950 hover:bg-gray-50 rounded-xl">Sneaker</a>
            <a href="{{ route('products.index', ['category' => 'giay-chay-bo']) }}" class="block px-3 py-2.5 text-sm font-medium text-gray-700 hover:text-gray-950 hover:bg-gray-50 rounded-xl">Chạy Bộ</a>
            <a href="{{ route('products.index', ['category' => 'dep-sandal']) }}" class="block px-3 py-2.5 text-sm font-medium text-gray-700 hover:text-gray-950 hover:bg-gray-50 rounded-xl">Dép & Sandal</a>
            <a href="{{ route('products.index') }}" class="block px-3 py-2.5 text-sm font-bold text-orange-500 hover:bg-orange-50 rounded-xl">SALE 🔥</a>
            @guest
            <div class="pt-2 flex gap-2 border-t border-gray-100 mt-1">
                <a href="{{ route('login') }}" class="flex-1 text-center text-sm font-medium border border-gray-300 py-2.5 rounded-xl hover:bg-gray-50">Đăng nhập</a>
                <a href="{{ route('register') }}" class="flex-1 text-center text-sm font-semibold bg-gray-950 text-white py-2.5 rounded-xl hover:bg-gray-800">Đăng ký</a>
            </div>
            @endguest
        </div>
    </div>
</nav>

{{-- Toast Notifications --}}
@if(session('success'))
<div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4500)" x-cloak
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 translate-y-4 scale-95"
     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0 translate-y-2"
     class="fixed bottom-6 right-6 z-[100] flex items-center gap-3 bg-white text-slate-900 px-5 py-4 rounded-2xl shadow-2xl border border-gray-100 max-w-sm">
    <div class="w-8 h-8 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center flex-shrink-0">
        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
    </div>
    <p class="text-sm font-semibold flex-1">{{ session('success') }}</p>
    <button @click="show = false" class="text-slate-400 hover:text-slate-600 flex-shrink-0 ml-1">
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
    </button>
</div>
@endif

@if(session('error'))
<div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4500)" x-cloak
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 translate-y-4"
     x-transition:enter-end="opacity-100 translate-y-0"
     class="fixed bottom-6 right-6 z-[100] flex items-center gap-3 bg-white text-slate-900 px-5 py-4 rounded-2xl shadow-2xl border border-gray-100 max-w-sm">
    <div class="w-8 h-8 bg-gradient-to-br from-red-500 to-red-600 rounded-full flex items-center justify-center flex-shrink-0">
        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
    </div>
    <p class="text-sm font-semibold">{{ session('error') }}</p>
</div>
@endif

<main>
    @yield('content')
</main>

{{-- Footer --}}
<footer class="bg-white border-t border-gray-100 mt-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 py-14">
            <div class="col-span-2 md:col-span-1">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-9 h-9 bg-gradient-to-br from-blue-600 to-blue-500 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z"/></svg>
                    </div>
                    <span class="text-slate-900 font-black text-lg tracking-tight">SunMarket</span>
                </div>
                <p class="text-sm text-slate-600 leading-relaxed mb-4">Premium footwear for every occasion. Authentic brands, best prices, fast delivery.</p>
                <div class="flex items-center gap-3">
                    <a href="#" class="w-9 h-9 rounded-full bg-slate-100 hover:bg-blue-600 text-slate-600 hover:text-white flex items-center justify-center transition-all"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg></a>
                    <a href="#" class="w-9 h-9 rounded-full bg-slate-100 hover:bg-blue-600 text-slate-600 hover:text-white flex items-center justify-center transition-all"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg></a>
                    <a href="#" class="w-9 h-9 rounded-full bg-slate-100 hover:bg-blue-600 text-slate-600 hover:text-white flex items-center justify-center transition-all"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg></a>
                </div>
            </div>
            <div>
                <h5 class="text-slate-900 text-xs font-bold uppercase tracking-widest mb-4">Danh mục</h5>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('products.index', ['category' => 'giay-the-thao']) }}" class="text-slate-600 hover:text-blue-600 transition-colors">Giày Thể Thao</a></li>
                    <li><a href="{{ route('products.index', ['category' => 'giay-sneaker']) }}" class="text-slate-600 hover:text-blue-600 transition-colors">Sneaker</a></li>
                    <li><a href="{{ route('products.index', ['category' => 'giay-chay-bo']) }}" class="text-slate-600 hover:text-blue-600 transition-colors">Chạy Bộ</a></li>
                    <li><a href="{{ route('products.index', ['category' => 'giay-cong-so']) }}" class="text-slate-600 hover:text-blue-600 transition-colors">Công Sở</a></li>
                    <li><a href="{{ route('products.index', ['category' => 'dep-sandal']) }}" class="text-slate-600 hover:text-blue-600 transition-colors">Dép & Sandal</a></li>
                </ul>
            </div>
            <div>
                <h5 class="text-slate-900 text-xs font-bold uppercase tracking-widest mb-4">Hỗ trợ</h5>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="#" class="text-slate-600 hover:text-blue-600 transition-colors">Chính sách đổi trả</a></li>
                    <li><a href="#" class="text-slate-600 hover:text-blue-600 transition-colors">Hướng dẫn chọn size</a></li>
                    <li><a href="#" class="text-slate-600 hover:text-blue-600 transition-colors">Thông tin giao hàng</a></li>
                    <li><a href="#" class="text-slate-600 hover:text-blue-600 transition-colors">Liên hệ</a></li>
                </ul>
            </div>
            <div>
                <h5 class="text-slate-900 text-xs font-bold uppercase tracking-widest mb-4">Nhận ưu đãi</h5>
                <p class="text-sm text-slate-600 mb-4">Đăng ký để nhận ưu đãi độc quyền.</p>
                <div class="flex gap-2">
                    <input type="email" placeholder="your@email.com"
                           class="flex-1 min-w-0 bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-500 transition-colors">
                    <button class="bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-700 hover:to-blue-600 text-white px-4 py-2.5 rounded-xl text-sm font-bold transition-all shadow-sm hover:shadow-md flex-shrink-0">OK</button>
                </div>
            </div>
        </div>
        <div class="py-6 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="text-xs text-slate-500">© {{ date('Y') }} SunMarket. All rights reserved.</p>
            <div class="flex items-center gap-2">
                <span class="text-[10px] font-semibold text-slate-400 bg-slate-50 px-3 py-1.5 rounded-full">VISA</span>
                <span class="text-[10px] font-semibold text-slate-400 bg-slate-50 px-3 py-1.5 rounded-full">Mastercard</span>
                <span class="text-[10px] font-semibold text-slate-400 bg-slate-50 px-3 py-1.5 rounded-full">COD</span>
                <span class="text-[10px] font-semibold text-slate-400 bg-slate-50 px-3 py-1.5 rounded-full">MoMo</span>
            </div>
        </div>
    </div>
</footer>

@stack('scripts')
</body>
</html>
