@extends('layouts.app')

@section('title', 'Sản phẩm - SunMarket')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Header --}}
    {{-- Hero banner --}}
    <div class="relative overflow-hidden rounded-2xl mb-10" style="background:linear-gradient(120deg,#1e40af,#2563EB 60%,#3b82f6)">
        <div class="absolute inset-0 opacity-10">
            <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=1200&auto=format&fit=crop&q=60" class="w-full h-full object-cover" alt="">
        </div>
        <div class="relative z-10 px-8 py-10">
            <p class="text-blue-200 text-xs font-black uppercase tracking-widest mb-2">SunMarket Collection</p>
            <h1 class="text-3xl md:text-4xl font-black text-white tracking-tight mb-1">
                @if(request('category'))
                    {{ $categories->where('slug', request('category'))->first()?->name ?? 'Sản phẩm' }}
                @elseif(request('brand'))
                    {{ request('brand') }}
                @else
                    Tất cả sản phẩm
                @endif
            </h1>
            <p class="text-blue-200/80 text-sm">{{ $products->total() }} sản phẩm đang có</p>
        </div>
    </div>

    <div class="flex gap-8">
        {{-- Sidebar Filter (desktop) --}}
        <aside class="hidden lg:block w-56 flex-shrink-0">
            <div class="sticky top-24 space-y-6">
                <form method="GET" action="{{ route('products.index') }}" id="filterForm">

                    {{-- Categories --}}
                    <div>
                        <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Danh mục</h4>
                        <div class="space-y-1">
                            <label class="flex items-center gap-2.5 cursor-pointer group">
                                <input type="radio" name="category" value=""
                                       class="w-4 h-4 accent-blue-600"
                                       {{ !request('category') ? 'checked' : '' }}
                                       onchange="this.form.submit()">
                                <span class="text-sm {{ !request('category') ? 'font-bold text-blue-600' : 'text-slate-600 group-hover:text-slate-900' }} transition-colors">Tất cả</span>
                            </label>
                            @foreach($categories as $cat)
                            <label class="flex items-center gap-2.5 cursor-pointer group">
                                <input type="radio" name="category" value="{{ $cat->slug }}"
                                       class="w-4 h-4 accent-blue-600"
                                       {{ request('category') === $cat->slug ? 'checked' : '' }}
                                       onchange="this.form.submit()">
                                <span class="text-sm {{ request('category') === $cat->slug ? 'font-bold text-blue-600' : 'text-slate-600 group-hover:text-slate-900' }} transition-colors">{{ $cat->name }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Brands --}}
                    @if($brands->isNotEmpty())
                    <div class="border-t border-gray-100 pt-5">
                        <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Thương hiệu</h4>
                        <div class="space-y-1 max-h-48 overflow-y-auto">
                            @foreach($brands as $brand)
                            <label class="flex items-center gap-2.5 cursor-pointer group">
                                <input type="radio" name="brand" value="{{ $brand }}"
                                       class="w-4 h-4 accent-blue-600"
                                       {{ request('brand') === $brand ? 'checked' : '' }}
                                       onchange="this.form.submit()">
                                <span class="text-sm {{ request('brand') === $brand ? 'font-bold text-blue-600' : 'text-slate-600 group-hover:text-slate-900' }} transition-colors">{{ $brand }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Price --}}
                    <div class="border-t border-gray-100 pt-5">
                        <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Khoảng giá</h4>
                        <div class="flex gap-2 items-center">
                            <input type="number" name="min_price" placeholder="Từ"
                                   value="{{ request('min_price') }}"
                                   class="input-field text-center">
                            <span class="text-gray-300 flex-shrink-0">—</span>
                            <input type="number" name="max_price" placeholder="Đến"
                                   value="{{ request('max_price') }}"
                                   class="input-field text-center">
                        </div>
                        <button type="submit"
                                class="w-full mt-3 text-white text-sm font-bold py-2.5 rounded-xl transition-all hover:opacity-90"
                                style="background:#2563EB">
                            Áp dụng
                        </button>
                    </div>

                    @if(request()->hasAny(['category', 'brand', 'min_price', 'max_price']))
                    <a href="{{ route('products.index') }}"
                       class="flex items-center gap-1.5 text-sm text-blue-600 hover:text-blue-700 font-medium pt-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        Xóa bộ lọc
                    </a>
                    @endif
                </form>
            </div>
        </aside>

        {{-- Main content --}}
        <div class="flex-1 min-w-0">

            {{-- Mobile filter pills --}}
            <div class="lg:hidden flex gap-2 mb-5 overflow-x-auto pb-1">
                <a href="{{ route('products.index') }}"
                   class="flex-shrink-0 px-4 py-2 rounded-full text-xs font-bold border transition-all {{ !request()->hasAny(['category','brand']) ? 'text-white border-transparent' : 'border-slate-300 text-slate-600 hover:border-blue-400 hover:text-blue-600' }}"
                   style="{{ !request()->hasAny(['category','brand']) ? 'background:#2563EB' : '' }}">
                    Tất cả
                </a>
                @foreach($categories as $cat)
                <a href="{{ route('products.index', ['category' => $cat->slug]) }}"
                   class="flex-shrink-0 px-4 py-2 rounded-full text-xs font-bold border transition-all {{ request('category') === $cat->slug ? 'text-white border-transparent' : 'border-slate-300 text-slate-600 hover:border-blue-400 hover:text-blue-600' }}"
                   style="{{ request('category') === $cat->slug ? 'background:#2563EB' : '' }}">
                    {{ $cat->name }}
                </a>
                @endforeach
            </div>

            @if($products->isEmpty())
            <div class="text-center py-24">
                <div class="w-20 h-20 rounded-2xl mx-auto mb-5 flex items-center justify-center text-4xl" style="background:#EEF2FF">👟</div>
                <h3 class="text-xl font-black text-slate-900 mb-2">Không tìm thấy sản phẩm</h3>
                <p class="text-sm text-slate-500 mb-6">Hãy thử điều chỉnh bộ lọc của bạn.</p>
                <a href="{{ route('products.index') }}" class="text-sm font-bold text-blue-600 hover:text-blue-700">Xóa bộ lọc →</a>
            </div>
            @else
            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
            <div class="mt-8 flex justify-center">
                {{ $products->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
