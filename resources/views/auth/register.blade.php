@extends('layouts.app')

@section('title', 'Đăng ký — SunMarket')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">

        {{-- Logo --}}
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 group">
                <div class="w-10 h-10 rounded-2xl flex items-center justify-center transition-colors" style="background:#2563EB">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z"/>
                    </svg>
                </div>
                <span class="text-xl font-black tracking-tight text-gray-950">SunMarket</span>
            </a>
            <h1 class="text-2xl font-black text-gray-950 tracking-tight mt-5">Tạo tài khoản</h1>
            <p class="text-sm text-gray-500 mt-1.5">Tham gia cộng đồng SunMarket ngay hôm nay</p>
        </div>

        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-8">
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">Họ tên</label>
                    <input type="text" name="name"
                           class="input-field {{ $errors->has('name') ? 'is-invalid' : '' }}"
                           value="{{ old('name') }}" autofocus required
                           placeholder="Nguyễn Văn A">
                    @error('name')<p class="error-msg">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">Email</label>
                    <input type="email" name="email"
                           class="input-field {{ $errors->has('email') ? 'is-invalid' : '' }}"
                           value="{{ old('email') }}" required
                           placeholder="your@email.com">
                    @error('email')<p class="error-msg">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">Số điện thoại <span class="text-gray-300 font-normal normal-case">(tùy chọn)</span></label>
                    <input type="text" name="phone"
                           class="input-field"
                           value="{{ old('phone') }}"
                           placeholder="0912 345 678">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">Mật khẩu</label>
                    <input type="password" name="password"
                           class="input-field {{ $errors->has('password') ? 'is-invalid' : '' }}"
                           required placeholder="Ít nhất 8 ký tự">
                    @error('password')<p class="error-msg">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">Xác nhận mật khẩu</label>
                    <input type="password" name="password_confirmation"
                           class="input-field"
                           required placeholder="Nhập lại mật khẩu">
                </div>

                <button type="submit"
                        class="w-full text-white font-bold py-3.5 rounded-xl transition-all hover:opacity-90 mt-2"
                        style="background:#2563EB">
                    Tạo tài khoản
                </button>
            </form>

            <div class="mt-5 pt-5 border-t border-gray-100 text-center">
                <p class="text-sm text-gray-500">
                    Đã có tài khoản?
                    <a href="{{ route('login') }}" class="font-bold transition-colors" style="color:#2563EB">Đăng nhập</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
