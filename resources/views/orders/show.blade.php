@extends('layouts.app')

@section('title', 'Đơn hàng #' . $order->id . ' — SunMarket')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex items-center gap-4 mb-7">
        <a href="{{ route('orders.index') }}"
           class="p-2 text-gray-400 hover:text-gray-950 hover:bg-gray-100 rounded-xl transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div>
            <p class="text-xs font-black uppercase tracking-widest" style="color:#2563EB">Đơn hàng</p>
            <h1 class="text-2xl font-black text-gray-950 tracking-tight">#{{ $order->id }}</h1>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- Items --}}
        <div class="lg:col-span-3 space-y-4">
            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider">Sản phẩm</h2>
                </div>
                <div class="divide-y divide-gray-50">
                    @foreach($order->items as $item)
                    <div class="flex items-center gap-4 px-5 py-4">
                        <img src="{{ $item->product->first_image }}"
                             class="w-14 h-14 rounded-xl object-cover bg-gray-50 flex-shrink-0"
                             alt="{{ $item->product->name }}">
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-semibold text-gray-900 line-clamp-1">{{ $item->product->name }}</div>
                            <div class="flex flex-wrap gap-1.5 mt-1">
                                @if($item->size)
                                <span class="text-[10px] bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full font-medium">Size {{ $item->size }}</span>
                                @endif
                                @if($item->color)
                                <span class="text-[10px] bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full font-medium">{{ $item->color }}</span>
                                @endif
                            </div>
                            <div class="text-xs text-gray-400 mt-0.5">{{ number_format($item->price, 0, ',', '.') }}đ × {{ $item->quantity }}</div>
                        </div>
                        <div class="text-sm font-bold text-gray-950 flex-shrink-0">
                            {{ number_format($item->price * $item->quantity, 0, ',', '.') }}đ
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="px-5 py-4 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
                    <span class="text-sm font-bold text-gray-900">Tổng cộng</span>
                    <span class="text-lg font-black text-gray-950">{{ number_format($order->total_amount, 0, ',', '.') }}đ</span>
                </div>
            </div>
        </div>

        {{-- Order info --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider">Thông tin đơn hàng</h2>
                </div>
                <div class="px-5 py-4 space-y-3">
                    @php
                        $statusConfig = match($order->status) {
                            'pending'    => ['label' => 'Chờ xử lý',  'class' => 'bg-yellow-100 text-yellow-700'],
                            'processing' => ['label' => 'Đang xử lý', 'class' => 'bg-blue-100 text-blue-700'],
                            'shipped'    => ['label' => 'Đang giao',  'class' => 'bg-indigo-100 text-indigo-700'],
                            'delivered'  => ['label' => 'Đã giao',    'class' => 'bg-green-100 text-green-700'],
                            'cancelled'  => ['label' => 'Đã hủy',     'class' => 'bg-red-100 text-red-600'],
                            default      => ['label' => $order->status, 'class' => 'bg-gray-100 text-gray-600'],
                        };
                    @endphp
                    <div class="flex justify-between items-start">
                        <span class="text-xs text-gray-500">Trạng thái</span>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $statusConfig['class'] }}">{{ $statusConfig['label'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-xs text-gray-500">Ngày đặt</span>
                        <span class="text-xs font-medium text-gray-900">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-xs text-gray-500">Người nhận</span>
                        <span class="text-xs font-medium text-gray-900">{{ $order->recipient_name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-xs text-gray-500">Điện thoại</span>
                        <span class="text-xs font-medium text-gray-900">{{ $order->recipient_phone }}</span>
                    </div>
                    <div class="flex justify-between items-start gap-2">
                        <span class="text-xs text-gray-500 flex-shrink-0">Địa chỉ</span>
                        <span class="text-xs font-medium text-gray-900 text-right">{{ $order->shipping_address }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-xs text-gray-500">Thanh toán</span>
                        <span class="text-xs font-medium text-gray-900">{{ $order->payment_method === 'cod' ? 'Tiền mặt (COD)' : 'Chuyển khoản' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-xs text-gray-500">Trạng thái TT</span>
                        @if($order->payment_status === 'paid')
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-green-100 text-green-700">Đã thanh toán</span>
                        @else
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-gray-100 text-gray-500">Chưa thanh toán</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
