@extends('layouts.app')

@section('title', 'Thanh toán — SunMarket')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-7">
        <p class="text-xs font-black uppercase tracking-widest mb-1" style="color:#2563EB">Gần xong rồi!</p>
        <h1 class="text-2xl font-black text-gray-950 tracking-tight">Thanh toán</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- Checkout form --}}
        <div class="lg:col-span-3">
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-5">Thông tin giao hàng</h2>
                <form action="{{ route('orders.store') }}" method="POST">
                    @csrf

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">
                                Họ tên người nhận <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="recipient_name"
                                   class="input-field {{ $errors->has('recipient_name') ? 'is-invalid' : '' }}"
                                   value="{{ old('recipient_name', auth()->user()->name) }}" required>
                            @error('recipient_name')<p class="error-msg">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">
                                Số điện thoại <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="recipient_phone"
                                   class="input-field {{ $errors->has('recipient_phone') ? 'is-invalid' : '' }}"
                                   value="{{ old('recipient_phone', auth()->user()->phone) }}" required>
                            @error('recipient_phone')<p class="error-msg">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">
                                Địa chỉ giao hàng <span class="text-red-400">*</span>
                            </label>
                            <textarea name="shipping_address" rows="2"
                                      class="input-field {{ $errors->has('shipping_address') ? 'is-invalid' : '' }}"
                                      required>{{ old('shipping_address', auth()->user()->address) }}</textarea>
                            @error('shipping_address')<p class="error-msg">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="mt-6">
                        <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider mb-3">Phương thức thanh toán</h3>
                        <div class="space-y-2">
                            <label class="flex items-center gap-3 p-3.5 rounded-xl border-2 cursor-pointer transition-all has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50 border-slate-200 hover:border-slate-300">
                                <input type="radio" name="payment_method" value="cod" checked class="w-4 h-4 accent-blue-600">
                                <span class="text-sm">💵</span>
                                <div>
                                    <div class="text-sm font-semibold text-gray-900">Thanh toán khi nhận hàng (COD)</div>
                                    <div class="text-xs text-gray-500">Trả tiền mặt khi nhận hàng</div>
                                </div>
                            </label>
                            <label class="flex items-center gap-3 p-3.5 rounded-xl border-2 cursor-pointer transition-all has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50 border-slate-200 hover:border-slate-300">
                                <input type="radio" name="payment_method" value="bank_transfer" class="w-4 h-4 accent-blue-600">
                                <span class="text-sm">🏦</span>
                                <div>
                                    <div class="text-sm font-semibold text-gray-900">Chuyển khoản ngân hàng</div>
                                    <div class="text-xs text-gray-500">Chuyển khoản trước khi giao hàng</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="mt-5">
                        <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">Ghi chú (tùy chọn)</label>
                        <textarea name="notes" rows="2" placeholder="Ghi chú cho đơn hàng..."
                                  class="input-field"></textarea>
                    </div>

                    <button type="submit"
                            class="w-full mt-6 text-white font-bold py-4 rounded-xl transition-all hover:opacity-90 hover:shadow-lg flex items-center justify-center gap-2"
                            style="background:#2563EB">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Đặt hàng ngay
                    </button>
                </form>
            </div>
        </div>

        {{-- Order summary --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-gray-100 p-6 sticky top-24">
                <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-5">Đơn hàng của bạn</h2>
                <div class="space-y-3 max-h-72 overflow-y-auto pr-1">
                    @foreach($items as $item)
                    <div class="flex items-center gap-3">
                        <div class="relative flex-shrink-0">
                            <img src="{{ $item->product->first_image }}"
                                 class="w-12 h-12 rounded-xl object-cover bg-gray-50"
                                 alt="">
                            <span class="absolute -top-1.5 -right-1.5 min-w-[1.1rem] h-[1.1rem] bg-gray-950 text-white text-[9px] font-bold rounded-full flex items-center justify-center">{{ $item->quantity }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-xs font-semibold text-gray-900 line-clamp-1">{{ $item->product->name }}</div>
                            @if($item->size || $item->color)
                            <div class="text-[10px] text-gray-400">
                                @if($item->size)Size {{ $item->size }}@endif
                                @if($item->size && $item->color) · @endif
                                @if($item->color){{ $item->color }}@endif
                            </div>
                            @endif
                        </div>
                        <div class="text-xs font-bold text-gray-950 flex-shrink-0">{{ number_format($item->subtotal, 0, ',', '.') }}đ</div>
                    </div>
                    @endforeach
                </div>
                <div class="border-t border-gray-100 mt-4 pt-4 space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Tạm tính</span>
                        <span class="font-medium">{{ number_format($total, 0, ',', '.') }}đ</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Vận chuyển</span>
                        <span class="font-medium text-green-600">Miễn phí</span>
                    </div>
                </div>
                <div class="border-t border-gray-100 mt-3 pt-3">
                    <div class="flex justify-between">
                        <span class="font-bold text-gray-900">Tổng cộng</span>
                        <span class="text-xl font-black text-gray-950">{{ number_format($total, 0, ',', '.') }}đ</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
