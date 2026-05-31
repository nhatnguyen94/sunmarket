@extends('layouts.app')

@section('title', $product->name . ' — SunMarket')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
     x-data="{ activeImg: '{{ $product->first_image }}', activeSize: '', activeColor: '' }">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-xs text-gray-400 mb-7">
        <a href="{{ route('home') }}" class="hover:text-gray-700 transition-colors">Trang chủ</a>
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-gray-700 transition-colors">{{ $product->category->name }}</a>
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-600 truncate max-w-xs">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 xl:gap-16">

        {{-- Image gallery --}}
        <div class="space-y-3">
            <div class="relative bg-gray-50 rounded-3xl overflow-hidden aspect-square">
                <img :src="activeImg" alt="{{ $product->name }}"
                     class="w-full h-full object-contain p-8 transition-opacity duration-300">
                @if($product->is_on_sale)
                <div class="absolute top-5 left-5 text-white text-xs font-bold px-3 py-1.5 rounded-lg" style="background:linear-gradient(135deg,#FF6B00,#FF8C38)">
                    -{{ round((($product->price - $product->sale_price) / $product->price) * 100) }}% OFF
                </div>
                @endif
            </div>
            @if(is_array($product->images) && count($product->images) > 1)
            <div class="flex gap-2 overflow-x-auto pb-1">
                @foreach($product->images as $img)
                <button @click="activeImg = '{{ $img }}'"
                        :class="activeImg === '{{ $img }}' ? 'ring-2 ring-blue-500' : 'ring-1 ring-slate-200 hover:ring-slate-400'"
                        class="w-16 h-16 rounded-xl overflow-hidden bg-gray-50 flex-shrink-0 transition-all">
                    <img src="{{ $img }}" class="w-full h-full object-cover" loading="lazy">
                </button>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Product Info --}}
        <div class="flex flex-col">
            <div class="mb-1">
                <span class="text-[10px] font-bold uppercase tracking-widest" style="color:#2563EB">{{ $product->brand ?? $product->category->name }}</span>
            </div>
            <h1 class="text-2xl md:text-3xl font-black text-gray-950 tracking-tight leading-tight mb-3">{{ $product->name }}</h1>

            {{-- Rating --}}
            <div class="flex items-center gap-2 mb-5">
                <div class="flex items-center gap-0.5">
                    @for($i = 0; $i < 5; $i++)
                    <svg class="w-4 h-4 {{ $i < 4 ? '' : 'text-slate-200' }}" fill="currentColor" style="{{ $i < 4 ? 'color:#FF6B00' : '' }}" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    @endfor
                </div>
                <span class="text-sm text-gray-500">4.0 <span class="text-gray-400">(128 đánh giá)</span></span>
                @if($product->stock > 0)
                <span class="ml-1 text-xs font-semibold text-green-600 bg-green-50 px-2 py-0.5 rounded-full">✓ Còn hàng</span>
                @else
                <span class="ml-1 text-xs font-semibold text-gray-500 bg-gray-100 px-2 py-0.5 rounded-full">Hết hàng</span>
                @endif
            </div>

            {{-- Price --}}
            <div class="flex items-end gap-3 mb-6 pb-6 border-b border-gray-100">
                @if($product->is_on_sale)
                <span class="text-4xl font-black text-gray-950">{{ number_format($product->sale_price, 0, ',', '.') }}đ</span>
                <span class="text-lg text-gray-400 line-through mb-1">{{ number_format($product->price, 0, ',', '.') }}đ</span>
                @else
                <span class="text-4xl font-black text-gray-950">{{ number_format($product->price, 0, ',', '.') }}đ</span>
                @endif
            </div>

            @auth
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                {{-- Size selector --}}
                @if(is_array($product->sizes) && count($product->sizes) > 0)
                <div class="mb-5">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-sm font-semibold text-gray-900">Size</h3>
                        <a href="#" class="text-xs font-semibold" style="color:#2563EB">Hướng dẫn chọn size</a>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($product->sizes as $size)
                        <label class="cursor-pointer">
                            <input type="radio" name="size" value="{{ $size }}" class="sr-only peer">
                            <span class="flex items-center justify-center w-12 h-12 text-sm font-semibold border-2 rounded-xl transition-all cursor-pointer
                                         border-slate-200 text-slate-700 hover:border-blue-400
                                         peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-600">
                                {{ $size }}
                            </span>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Color selector --}}
                @if(is_array($product->colors) && count($product->colors) > 0)
                <div class="mb-6">
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Màu sắc</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($product->colors as $color)
                        <label class="cursor-pointer">
                            <input type="radio" name="color" value="{{ $color }}" class="sr-only peer">
                            <span class="px-4 py-2 text-xs font-medium border-2 rounded-xl transition-all cursor-pointer inline-block
                                         border-slate-200 text-slate-700 hover:border-blue-400
                                         peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-600">
                                {{ $color }}
                            </span>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Quantity + CTA --}}
                <div class="flex gap-3 mb-3">
                    <div class="flex items-center border-2 border-gray-200 rounded-xl overflow-hidden">
                        <button type="button"
                                onclick="const i=this.nextElementSibling; if(parseInt(i.value)>1) i.value=parseInt(i.value)-1"
                                class="px-4 py-3 text-gray-600 hover:text-gray-950 hover:bg-gray-50 transition-colors text-lg font-bold leading-none">−</button>
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                               class="w-14 text-center text-sm font-semibold border-none focus:outline-none bg-transparent">
                        <button type="button"
                                onclick="const i=this.previousElementSibling; i.value=parseInt(i.value)+1"
                                class="px-4 py-3 text-gray-600 hover:text-gray-950 hover:bg-gray-50 transition-colors text-lg font-bold leading-none">+</button>
                    </div>
                    <button type="submit"
                            class="flex-1 text-white font-bold text-sm py-3 rounded-xl transition-all hover:shadow-lg flex items-center justify-center gap-2 {{ $product->stock == 0 ? 'opacity-50 cursor-not-allowed' : 'hover:opacity-90' }}"
                            style="background:#2563EB"
                            {{ $product->stock == 0 ? 'disabled' : '' }}>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        {{ $product->stock > 0 ? 'Thêm vào giỏ hàng' : 'Hết hàng' }}
                    </button>
                </div>
                <a href="{{ route('checkout') }}"
                   class="w-full text-white font-bold text-sm py-3.5 rounded-xl transition-all hover:opacity-90 flex items-center justify-center gap-2"
                   style="background:linear-gradient(135deg,#FF6B00,#FF8C38)">
                    Mua ngay →
                </a>
            </form>
            @else
            <a href="{{ route('login') }}"
               class="w-full text-white font-bold text-sm py-3.5 rounded-xl transition-all hover:opacity-90 flex items-center justify-center gap-2"
               style="background:#2563EB">
                Đăng nhập để mua hàng
            </a>
            @endauth

            {{-- Trust indicators --}}
            <div class="grid grid-cols-3 gap-3 mt-5 pt-5 border-t border-gray-100">
                <div class="text-center">
                    <div class="text-xl mb-1">🚀</div>
                    <div class="text-xs text-gray-500">Giao nhanh</div>
                </div>
                <div class="text-center">
                    <div class="text-xl mb-1">🔄</div>
                    <div class="text-xs text-gray-500">Đổi trả 30N</div>
                </div>
                <div class="text-center">
                    <div class="text-xl mb-1">✅</div>
                    <div class="text-xs text-gray-500">Chính hãng</div>
                </div>
            </div>

            {{-- Description --}}
            @if($product->description)
            <div class="mt-5 pt-5 border-t border-gray-100">
                <details class="group">
                    <summary class="flex items-center justify-between cursor-pointer list-none">
                        <h3 class="text-sm font-semibold text-gray-900">Mô tả sản phẩm</h3>
                        <svg class="w-4 h-4 text-gray-400 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <p class="mt-3 text-sm text-gray-600 leading-relaxed">{{ $product->description }}</p>
                </details>
            </div>
            @endif
        </div>
    </div>

    {{-- Related products --}}
    @if($related->isNotEmpty())
    <div class="mt-16 pt-10 border-t border-gray-100">
        <h2 class="text-xl font-black text-gray-950 tracking-tight mb-6">Sản phẩm liên quan</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($related as $relProduct)
                @include('partials.product-card', ['product' => $relProduct])
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
