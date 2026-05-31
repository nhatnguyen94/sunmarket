<div class="product-card group relative bg-white rounded-2xl overflow-hidden transition-all duration-300 hover:shadow-xl hover:-translate-y-1">

    {{-- Image container --}}
    <div class="relative overflow-hidden bg-slate-50 aspect-square">
        <a href="{{ route('products.show', $product->slug) }}" class="block w-full h-full">
            <img src="{{ $product->first_image }}"
                 alt="{{ $product->name }}"
                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                 loading="lazy">
        </a>

        {{-- Sale badge --}}
        @if($product->is_on_sale)
        <div class="absolute top-3 left-3">
            <span class="text-white text-[10px] font-black px-2.5 py-1 rounded-lg uppercase tracking-wide"
                  style="background:linear-gradient(135deg,#FF6B00,#FF8C38)">
                -{{ round((($product->price - $product->sale_price) / $product->price) * 100) }}%
            </span>
        </div>
        @endif

        {{-- Low stock badge --}}
        @if($product->stock <= 5 && $product->stock > 0)
        <div class="absolute top-3 {{ $product->is_on_sale ? 'left-16' : 'left-3' }}">
            <span class="bg-red-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-lg">Sắp hết</span>
        </div>
        @endif

        {{-- Wishlist button --}}
        <button class="absolute top-3 right-3 w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-sm
                       opacity-0 group-hover:opacity-100 translate-y-1 group-hover:translate-y-0 transition-all duration-300
                       hover:bg-red-50 hover:text-red-500 text-slate-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
        </button>

        {{-- Quick add / View CTA --}}
        <div class="absolute bottom-0 left-0 right-0 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
            @auth
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" value="1">
                <button type="submit"
                        class="w-full text-white text-xs font-bold py-3 flex items-center justify-center gap-1.5 transition-opacity hover:opacity-90"
                        style="background:#2563EB">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    Thêm vào giỏ
                </button>
            </form>
            @else
            <a href="{{ route('products.show', $product->slug) }}"
               class="block w-full text-white text-xs font-bold py-3 text-center transition-opacity hover:opacity-90"
               style="background:#2563EB">
                Xem chi tiết
            </a>
            @endauth
        </div>
    </div>

    {{-- Product info --}}
    <div class="p-4">
        <p class="text-[10px] font-black uppercase tracking-widest mb-1" style="color:#2563EB">
            {{ $product->brand ?? $product->category->name }}
        </p>
        <a href="{{ route('products.show', $product->slug) }}"
           class="text-sm font-bold text-slate-900 hover:text-blue-600 transition-colors line-clamp-2 leading-snug block mb-2.5">
            {{ $product->name }}
        </a>

        {{-- Stars --}}
        <div class="flex items-center gap-1 mb-3">
            <div class="flex items-center gap-0.5">
                @for($i = 0; $i < 5; $i++)
                <svg class="w-3 h-3 {{ $i < 4 ? '' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20"
                     style="{{ $i < 4 ? 'color:#FF6B00' : '' }}">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                @endfor
            </div>
            <span class="text-[10px] text-slate-400 font-medium">(4.0)</span>
        </div>

        {{-- Price --}}
        <div class="flex items-baseline gap-2">
            @if($product->is_on_sale)
            <span class="text-base font-black text-slate-900">{{ number_format($product->sale_price, 0, ',', '.') }}đ</span>
            <span class="text-xs text-slate-400 line-through font-medium">{{ number_format($product->price, 0, ',', '.') }}đ</span>
            @else
            <span class="text-base font-black text-slate-900">{{ number_format($product->price, 0, ',', '.') }}đ</span>
            @endif
        </div>
    </div>
</div>
