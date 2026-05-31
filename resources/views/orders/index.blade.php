@extends('layouts.app')

@section('title', 'Đơn hàng của tôi — SunMarket')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-7">
        <p class="text-xs font-black uppercase tracking-widest mb-1" style="color:#2563EB">Đầu khoản</p>
        <h1 class="text-2xl font-black text-gray-950 tracking-tight">Đơn hàng của tôi</h1>
    </div>

    @if($orders->isEmpty())
    <div class="text-center py-24">
        <div class="text-6xl mb-5">📦</div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Chưa có đơn hàng nào</h3>
        <p class="text-sm text-gray-500 mb-8">Hãy bắt đầu mua sắm và tận hưởng trải nghiệm premium!</p>
        <a href="{{ route('products.index') }}"
           class="inline-flex items-center gap-2 text-white font-bold text-sm px-8 py-3.5 rounded-xl transition-all hover:opacity-90"
           style="background:#2563EB">
            Mua sắm ngay
        </a>
    </div>
    @else
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest px-5 py-4">Đơn hàng</th>
                        <th class="text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest px-5 py-4">Ngày đặt</th>
                        <th class="text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest px-5 py-4">Tổng tiền</th>
                        <th class="text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest px-5 py-4">Trạng thái</th>
                        <th class="text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest px-5 py-4">Thanh toán</th>
                        <th class="px-5 py-4"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($orders as $order)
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
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-5 py-4">
                            <span class="text-sm font-bold text-gray-950">#{{ $order->id }}</span>
                        </td>
                        <td class="px-5 py-4 text-sm text-gray-600">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-4">
                            <span class="text-sm font-bold text-gray-950">{{ number_format($order->total_amount, 0, ',', '.') }}đ</span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $statusConfig['class'] }}">
                                {{ $statusConfig['label'] }}
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            @if($order->payment_status === 'paid')
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-green-100 text-green-700">Đã thanh toán</span>
                            @else
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-gray-100 text-gray-500">Chưa thanh toán</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <a href="{{ route('orders.show', $order->id) }}"
                               class="text-xs font-bold transition-colors hover:underline" style="color:#2563EB">
                                Chi tiết →
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6 flex justify-center">
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection
