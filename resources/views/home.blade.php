@extends('layouts.app')

@section('title', 'SunMarket — Premium Footwear')

@section('content')

{{-- ===== HERO ===== --}}
<section class="relative h-[92vh] min-h-[640px] overflow-hidden flex items-center">
    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=1600&auto=format&fit=crop&q=80"
         alt="Premium Footwear"
         class="absolute inset-0 w-full h-full object-cover object-center">
    <div class="absolute inset-0 bg-gradient-to-r from-slate-950/90 via-slate-900/65 to-transparent"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
        <div class="max-w-2xl">
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full px-4 py-1.5 mb-7">
                <span class="w-2 h-2 rounded-full animate-pulse" style="background:#FF6B00"></span>
                <span class="text-white/90 text-xs font-bold uppercase tracking-widest">Bộ Sưu Tập Mới 2026</span>
            </div>
            <h1 class="text-6xl md:text-7xl lg:text-[88px] font-black text-white tracking-tighter leading-[0.88] mb-6">
                MOVE<br>
                <span style="color:#60A5FA">BEYOND</span><br>
                LIMITS.
            </h1>
            <p class="text-white/70 text-lg mb-9 max-w-md leading-relaxed font-medium">
                Hơn 500 mẫu giày premium từ Nike, Adidas, New Balance và các thương hiệu hàng đầu thế giới.
            </p>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center gap-2.5 text-white font-bold px-8 py-4 rounded-xl text-sm transition-all hover:scale-105 shadow-xl"
                   style="background:#2563EB">
                    Mua sắm ngay
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm hover:bg-white/20 border border-white/25 text-white font-semibold px-8 py-4 rounded-xl text-sm transition-all">
                    Xem ưu đãi SALE
                </a>
            </div>
            <div class="flex items-center gap-8 mt-12">
                @foreach([['500+','Mẫu giày'],['10K+','Khách hàng'],['50+','Thương hiệu']] as $stat)
                <div>
                    <div class="text-2xl font-black text-white">{{ $stat[0] }}</div>
                    <div class="text-xs text-white/45 mt-0.5 uppercase tracking-wider">{{ $stat[1] }}</div>
                </div>
                @if(!$loop->last)<div class="w-px h-10 bg-white/15"></div>@endif
                @endforeach
            </div>
        </div>
    </div>
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-1.5 text-white/30 pointer-events-none">
        <span class="text-[9px] font-bold uppercase tracking-[0.2em]">Cuộn xuống</span>
        <svg class="w-4 h-4 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
    </div>
</section>

{{-- ===== BRAND STRIP ===== --}}
<section class="bg-white border-y border-slate-100 py-4 overflow-hidden">
    <div class="flex gap-14 items-center whitespace-nowrap">
        <div class="flex gap-14 items-center animate-[marquee_30s_linear_infinite] shrink-0">
            @foreach(['NIKE','ADIDAS','PUMA','NEW BALANCE','CONVERSE','VANS','ASICS','REEBOK','CLARKS','BIRKENSTOCK','ECCO','SKECHERS','NIKE','ADIDAS','PUMA','NEW BALANCE','CONVERSE','VANS','ASICS','REEBOK','CLARKS','BIRKENSTOCK','ECCO','SKECHERS'] as $brand)
            <span class="text-slate-200 font-black text-sm tracking-[0.22em] uppercase select-none">{{ $brand }}</span>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== SHOP BY CATEGORY ===== --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <p class="text-xs font-bold uppercase tracking-widest mb-2" style="color:#2563EB">Danh Mục</p>
            <h2 class="text-4xl md:text-5xl font-black text-slate-900 tracking-tight">Shop By Category</h2>
        </div>
        @php
        $catImages = [
            'giay-chay-bo'  => ['img' => 'https://images.unsplash.com/photo-1571945153237-4929e783af4a?w=600&auto=format&fit=crop&q=80', 'tag' => 'RUNNING'],
            'giay-sneaker'  => ['img' => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=600&auto=format&fit=crop&q=80', 'tag' => 'STREETWEAR'],
            'giay-the-thao' => ['img' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=600&auto=format&fit=crop&q=80', 'tag' => 'TRAINING'],
            'giay-cao-got'  => ['img' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=600&auto=format&fit=crop&q=80', 'tag' => 'HEELS'],
            'dep-sandal'    => ['img' => 'https://images.unsplash.com/photo-1561861422-a549073e547a?w=600&auto=format&fit=crop&q=80', 'tag' => 'CASUAL'],
            'giay-cong-so'  => ['img' => 'https://images.unsplash.com/photo-1600269452121-4f2416e55c28?w=600&auto=format&fit=crop&q=80', 'tag' => 'FORMAL'],
        ];
        @endphp
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 md:gap-5">
            @foreach($categories as $cat)
            @php $meta = $catImages[$cat->slug] ?? ['img' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&auto=format&fit=crop&q=80', 'tag' => 'SHOES']; @endphp
            <a href="{{ route('products.index', ['category' => $cat->slug]) }}"
               class="group relative overflow-hidden rounded-2xl aspect-[3/4] block">
                <img src="{{ $meta['img'] }}" alt="{{ $cat->name }}"
                     class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-slate-900/15 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-5">
                    <p class="text-[9px] font-black text-white/55 uppercase tracking-widest mb-1">{{ $meta['tag'] }}</p>
                    <h3 class="text-xl font-black text-white leading-tight">{{ $cat->name }}</h3>
                    <span class="inline-flex items-center gap-1.5 mt-2.5 text-xs font-bold text-white/75 group-hover:text-white transition-colors">
                        Xem ngay
                        <svg class="w-3.5 h-3.5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== NEW ARRIVALS ===== --}}
<section class="py-20" style="background:#F5F9FF">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-10">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest mb-2" style="color:#2563EB">Mới Nhất</p>
                <h2 class="text-4xl font-black text-slate-900 tracking-tight">New Arrivals</h2>
            </div>
            <a href="{{ route('products.index') }}"
               class="hidden sm:inline-flex items-center gap-1.5 text-sm font-bold text-slate-600 hover:text-blue-600 transition-colors border-b-2 border-transparent hover:border-blue-600 pb-0.5">
                Xem tất cả
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-5">
            @foreach($featured as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>

{{-- ===== PROMO BANNER — RUN YOUR WORLD ===== --}}
<section class="relative overflow-hidden" style="min-height:480px">
    <img src="https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=1400&auto=format&fit=crop&q=80"
         alt="Running Collection" class="absolute inset-0 w-full h-full object-cover object-center">
    <div class="absolute inset-0" style="background:linear-gradient(100deg,rgba(37,99,235,0.92) 0%,rgba(37,99,235,0.55) 55%,transparent 100%)"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 flex items-center min-h-[480px]">
        <div class="max-w-lg">
            <p class="text-blue-200 text-xs font-black uppercase tracking-widest mb-4">Bộ Sưu Tập Chạy Bộ</p>
            <h2 class="text-5xl md:text-6xl font-black text-white tracking-tighter leading-[0.9] mb-5">
                RUN<br>YOUR<br>WORLD.
            </h2>
            <p class="text-white/80 text-base mb-8 leading-relaxed max-w-sm">
                Giày chạy bộ chuyên nghiệp. Nâng cao hiệu suất, vượt qua giới hạn của chính bạn.
            </p>
            <a href="{{ route('products.index', ['category' => 'giay-chay-bo']) }}"
               class="inline-flex items-center gap-2.5 bg-white font-bold px-8 py-4 rounded-xl text-sm hover:bg-blue-50 transition-all hover:scale-105 shadow-xl"
               style="color:#2563EB">
                Khám phá Running
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- ===== BEST SELLERS ===== --}}
<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-10">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest mb-2" style="color:#FF6B00">Bán Chạy</p>
                <h2 class="text-4xl font-black text-slate-900 tracking-tight">Best Sellers</h2>
            </div>
            <a href="{{ route('products.index') }}"
               class="hidden sm:inline-flex items-center gap-1.5 text-sm font-bold text-slate-600 hover:text-blue-600 transition-colors border-b-2 border-transparent hover:border-blue-600 pb-0.5">
                Xem tất cả
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-5">
            @if($sale->isNotEmpty())
                @foreach($sale->take(4) as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            @else
                @foreach($featured->take(4) as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            @endif
        </div>
    </div>
</section>

{{-- ===== STREETWEAR BANNER ===== --}}
<section class="bg-slate-950">
    <div class="grid md:grid-cols-2 min-h-[400px]">
        <div class="flex flex-col justify-center px-10 py-16 md:px-16 order-2 md:order-1">
            <p class="text-xs font-black uppercase tracking-widest mb-3" style="color:#60A5FA">Phong Cách Đường Phố</p>
            <h2 class="text-4xl md:text-5xl font-black text-white tracking-tight leading-tight mb-5">
                THE<br><span style="color:#60A5FA">STREETWEAR</span><br>EDIT.
            </h2>
            <p class="text-slate-400 text-sm mb-8 leading-relaxed max-w-xs">
                Sneakers, boots và những đôi giày định nghĩa phong cách đường phố 2026.
            </p>
            <a href="{{ route('products.index', ['category' => 'giay-sneaker']) }}"
               class="inline-flex items-center gap-2 text-white font-bold px-7 py-3.5 rounded-xl text-sm transition-all hover:scale-105 self-start"
               style="background:#2563EB">
                Shop Now
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
        <div class="relative overflow-hidden min-h-[300px] order-1 md:order-2">
            <img src="https://images.unsplash.com/photo-1607522370275-f14206abe5d3?w=800&auto=format&fit=crop&q=80"
                 alt="Streetwear Edit"
                 class="absolute inset-0 w-full h-full object-cover">
        </div>
    </div>
</section>

{{-- ===== TRUST INDICATORS ===== --}}
<section class="py-16 border-b border-slate-100" style="background:#F5F9FF">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
            @foreach([
                ['svg' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/></svg>', 'title' => 'Free Shipping', 'desc' => 'Miễn phí vận chuyển cho đơn từ 500.000đ'],
                ['svg' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>', 'title' => 'Đổi Trả 30 Ngày', 'desc' => 'Hoàn tiền 100% nếu không hài lòng'],
                ['svg' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.745 3.745 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.745 3.745 0 013.296-1.043A3.745 3.745 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.745 3.745 0 013.296 1.043 3.745 3.745 0 011.043 3.296A3.745 3.745 0 0121 12z"/></svg>', 'title' => 'Hàng Chính Hãng', 'desc' => '100% Authentic — Cam kết hàng thật'],
                ['svg' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>', 'title' => 'Thanh Toán Bảo Mật', 'desc' => 'SSL 256-bit encryption, an toàn tuyệt đối'],
            ] as $item)
            <div class="flex flex-col items-center text-center p-6 bg-white rounded-2xl shadow-sm border border-slate-100">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-4" style="background:#EEF2FF;color:#2563EB">
                    {!! $item['svg'] !!}
                </div>
                <h4 class="text-sm font-bold text-slate-900 mb-1.5">{{ $item['title'] }}</h4>
                <p class="text-xs text-slate-500 leading-relaxed">{{ $item['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== TESTIMONIALS ===== --}}
<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <p class="text-xs font-bold uppercase tracking-widest mb-2" style="color:#2563EB">Khách Hàng Nói Gì</p>
            <h2 class="text-4xl font-black text-slate-900 tracking-tight">Đánh Giá Từ Cộng Đồng</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach([
                ['name' => 'Nguyễn Văn Hùng', 'role' => 'Đã mua Nike Air Max 270', 'text' => 'Sản phẩm chất lượng tuyệt vời, giao hàng siêu nhanh chỉ sau 1 ngày. Đây là lần thứ 3 tôi mua giày tại SunMarket. Hàng chính hãng 100%, không lo hàng giả!', 'rating' => 5, 'av' => 'NH'],
                ['name' => 'Trần Thị Minh Thu', 'role' => 'Đã mua Adidas Ultraboost 23', 'text' => 'Shop uy tín, hàng chính hãng có tem kiểm định. Giá tốt hơn nhiều so với nơi khác. Dịch vụ chăm sóc khách hàng rất chuyên nghiệp, sẽ tiếp tục ủng hộ!', 'rating' => 5, 'av' => 'MT'],
                ['name' => 'Lê Hoàng Minh', 'role' => 'Đã mua Converse Chuck Taylor', 'text' => 'Mua lần đầu rất hài lòng. Đóng gói cẩn thận, giày đúng size, màu sắc đẹp y hình. Nhân viên tư vấn nhiệt tình, sẽ quay lại mua thêm.', 'rating' => 5, 'av' => 'HM'],
            ] as $review)
            <div class="bg-white rounded-2xl p-7 border border-slate-100 shadow-sm hover:shadow-md transition-shadow duration-300">
                <div class="flex items-center gap-0.5 mb-4">
                    @for($i = 0; $i < 5; $i++)
                    <svg class="w-4 h-4 {{ $i < $review['rating'] ? '' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20" style="{{ $i < $review['rating'] ? 'color:#FF6B00' : '' }}">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    @endfor
                </div>
                <p class="text-sm text-slate-600 leading-relaxed mb-6">"{{ $review['text'] }}"</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white text-sm font-black flex-shrink-0"
                         style="background:linear-gradient(135deg,#2563EB,#60A5FA)">{{ $review['av'] }}</div>
                    <div>
                        <div class="text-sm font-bold text-slate-900">{{ $review['name'] }}</div>
                        <div class="text-xs text-slate-400">{{ $review['role'] }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== FINAL CTA ===== --}}
<section class="relative overflow-hidden py-24" style="background:linear-gradient(135deg,#1e40af 0%,#2563EB 50%,#3b82f6 100%)">
    <div class="absolute inset-0 opacity-[0.07]">
        <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=1400&auto=format&fit=crop&q=80"
             alt="" class="w-full h-full object-cover">
    </div>
    <div class="relative z-10 max-w-3xl mx-auto px-4 text-center">
        <p class="text-blue-200 text-xs font-black uppercase tracking-widest mb-3">Không Bỏ Lỡ</p>
        <h2 class="text-4xl md:text-5xl font-black text-white tracking-tight leading-tight mb-5">
            Tìm Đôi Giày<br>Hoàn Hảo Của Bạn
        </h2>
        <p class="text-blue-100/80 text-base mb-9 leading-relaxed max-w-md mx-auto">
            Hơn 500 mẫu từ các thương hiệu hàng đầu. Giao hàng toàn quốc. Đổi trả miễn phí.
        </p>
        <a href="{{ route('products.index') }}"
           class="inline-flex items-center gap-2.5 bg-white font-bold px-12 py-4 rounded-xl text-sm transition-all hover:scale-105 shadow-2xl"
           style="color:#2563EB">
            Mua Sắm Ngay
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </a>
    </div>
</section>
@endsection
