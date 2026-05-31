@extends('layouts.app')

@section('title', 'Tìm kiếm: ' . $term . ' — SunMarket')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Header --}}
    <div class="mb-8">
        <p class="text-xs font-black uppercase tracking-widest mb-1" style="color:#2563EB">Kết quả tìm kiếm</p>
        <h1 class="text-2xl font-black text-gray-950 tracking-tight">
            "{{ $term }}"
        </h1>
        <p class="text-sm text-gray-500 mt-0.5">
            Tìm thấy <strong>{{ $products->total() }}</strong> sản phẩm — PostgreSQL Full Text Search
        </p>
    </div>

    @if($products->isEmpty())
    <div class="text-center py-24">
        <div class="text-6xl mb-5">🔍</div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Không tìm thấy sản phẩm</h3>
        <p class="text-sm text-gray-500 mb-2">Không có kết quả nào cho "<strong>{{ $term }}</strong>"</p>
        <p class="text-sm text-gray-400 mb-8">Thử từ khóa khác hoặc kiểm tra chính tả.</p>
        <a href="{{ route('products.index') }}"
           class="inline-flex items-center gap-2 text-white font-bold text-sm px-7 py-3.5 rounded-xl transition-all hover:opacity-90"
           style="background:#2563EB">
            Xem tất cả sản phẩm
        </a>
    </div>
    @else
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach($products as $product)
            @include('partials.product-card', ['product' => $product])
        @endforeach
    </div>
    <div class="mt-8 flex justify-center">
        {{ $products->links() }}
    </div>
    @endif
</div>
@endsection
