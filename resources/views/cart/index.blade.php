@extends('layouts.app')

@section('title', 'Giỏ hàng — SunMarket')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-7">
        <p class="text-xs font-black uppercase tracking-widest mb-1" style="color:#2563EB">Mua sắm</p>
        <h1 class="text-2xl font-black text-gray-950 tracking-tight">Giỏ hàng của bạn</h1>
    </div>

    @if($items->isEmpty())
    <div class="text-center py-24">
        <div class="text-6xl mb-5">🛒</div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Giỏ hàng đang trống</h3>
        <p class="text-sm text-gray-500 mb-8">Hãy khám phá và thêm sản phẩm vào giỏ hàng của bạn.</p>
        <a href="{{ route('products.index') }}"
           class="inline-flex items-center gap-2 text-white font-bold text-sm px-8 py-3.5 rounded-xl transition-all hover:opacity-90"
           style="background:#2563EB">
            Tiếp tục mua sắm
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </a>
    </div>
    @else
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Cart items --}}
        <div class="lg:col-span-2 space-y-3">
            @foreach($items as $item)
            <div class="bg-white rounded-2xl border border-gray-100 p-4 flex items-start gap-4 hover:shadow-sm transition-shadow">
                <a href="{{ route('products.show', $item->product->slug) }}" class="flex-shrink-0">
                    <img src="{{ $item->product->first_image }}"
                         class="w-20 h-20 rounded-xl object-cover bg-gray-50"
                         alt="{{ $item->product->name }}">
                </a>
                <div class="flex-1 min-w-0">
                    <a href="{{ route('products.show', $item->product->slug) }}"
                       class="text-sm font-bold text-slate-900 hover:text-blue-600 transition-colors line-clamp-2 leading-snug">
                        {{ $item->product->name }}
                    </a>
                    <div class="flex flex-wrap gap-2 mt-1.5">
                        @if($item->size)
                        <span class="text-[10px] font-medium bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">Size {{ $item->size }}</span>
                        @endif
                        @if($item->color)
                        <span class="text-[10px] font-medium bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">{{ $item->color }}</span>
                        @endif
                    </div>
                    <div class="text-base font-black text-gray-950 mt-1">
                        {{ number_format($item->product->current_price, 0, ',', '.') }}đ
                    </div>
                </div>
                <div class="flex flex-col items-end gap-2 flex-shrink-0">
                    <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="text-gray-300 hover:text-red-500 transition-colors p-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                    <form action="{{ route('cart.update', $item->id) }}" method="POST">
                        @csrf @method('PATCH')
                        <div class="flex items-center border-2 border-gray-200 rounded-xl overflow-hidden">
                            <button type="button"
                                    onclick="const i=this.nextElementSibling; if(parseInt(i.value)>1){i.value=parseInt(i.value)-1; i.closest('form').submit();}"
                                    class="px-2.5 py-1.5 text-gray-500 hover:text-gray-950 hover:bg-gray-50 transition-colors text-sm font-bold">−</button>
                            <input type="number" name="quantity" value="{{ $item->quantity }}"
                                   min="1" max="99"
                                   class="w-10 text-center text-sm font-semibold border-none focus:outline-none bg-transparent"
                                   onchange="this.form.submit()">
                            <button type="button"
                                    onclick="const i=this.previousElementSibling; i.value=parseInt(i.value)+1; i.closest('form').submit();"
                                    class="px-2.5 py-1.5 text-gray-500 hover:text-gray-950 hover:bg-gray-50 transition-colors text-sm font-bold">+</button>
                        </div>
                    </form>
                    <div class="text-sm font-bold text-gray-950">
                        {{ number_format($item->subtotal, 0, ',', '.') }}đ
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Order summary --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-gray-100 p-6 sticky top-24">
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-5">Tóm tắt đơn hàng</h3>
                <div class="space-y-2.5 mb-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Sản phẩm ({{ $items->count() }})</span>
                        <span class="font-medium text-gray-900">{{ number_format($total, 0, ',', '.') }}đ</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Phí vận chuyển</span>
                        <span class="font-medium text-green-600">Miễn phí</span>
                    </div>
                </div>
                <div class="border-t border-gray-100 pt-4 mb-5">
                    <div class="flex justify-between">
                        <span class="font-bold text-gray-900">Tổng cộng</span>
                        <span class="text-xl font-black text-gray-950">{{ number_format($total, 0, ',', '.') }}đ</span>
                    </div>
                </div>
                <a href="{{ route('checkout') }}"
                   class="w-full text-white font-bold text-sm py-4 rounded-xl transition-all flex items-center justify-center gap-2 hover:opacity-90 hover:shadow-lg"
                   style="background:#2563EB">
                    Thanh toán ngay
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <a href="{{ route('products.index') }}"
                   class="w-full mt-2.5 border border-gray-200 hover:border-gray-400 text-gray-600 hover:text-gray-950 font-medium text-sm py-3 rounded-2xl transition-all flex items-center justify-center">
                    Tiếp tục mua sắm
                </a>
                <div class="mt-4 flex items-center justify-center gap-4 text-xs text-gray-400">
                    <span>🔒 Thanh toán an toàn</span>
                    <span>🚚 Ship toàn quốc</span>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
