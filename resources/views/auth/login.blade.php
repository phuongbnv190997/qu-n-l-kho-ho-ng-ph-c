@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-sm border mt-6">
    <h1 class="text-lg font-bold mb-4">Đăng nhập hệ thống kho</h1>

    <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="w-full border rounded px-3 py-2 text-sm" required autofocus>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Mật khẩu</label>
            <input type="password" name="password"
                   class="w-full border rounded px-3 py-2 text-sm" required>
        </div>

        <label class="inline-flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember" class="rounded">
            Ghi nhớ đăng nhập
        </label>

        <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-medium py-2.5 rounded text-sm">
            Đăng nhập
        </button>
    </form>

    {{-- <p class="text-sm text-slate-500 mt-4 text-center">
        Chưa có tài khoản?
        <a href="{{ route('register') }}" class="text-sky-600 hover:underline font-medium">Đăng ký</a>
    </p> --}}
</div>
@endsection