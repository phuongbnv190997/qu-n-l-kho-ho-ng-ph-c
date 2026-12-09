@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow-sm border">
    <div class="flex items-center justify-between mb-4">
        <h1 class="font-bold text-lg">Đổi mật khẩu tài khoản</h1>
        <a href="{{ route('users.index') }}" class="text-sm text-slate-600 hover:underline">
            ← Quay lại danh sách
        </a>
    </div>

    <div class="mb-5 p-3.5 rounded bg-slate-50 border text-sm space-y-1">
        <div><span class="text-slate-500">Họ tên:</span> <span class="font-medium">{{ $user->name }}</span></div>
        <div><span class="text-slate-500">Email:</span> <span class="font-mono">{{ $user->email }}</span></div>
        <div>
            <span class="text-slate-500">Vai trò:</span>
            <span class="uppercase text-xs px-2 py-0.5 rounded bg-slate-200 font-semibold">{{ $user->role }}</span>
        </div>
    </div>

    <form action="{{ route('users.password.update', $user) }}" method="POST" class="space-y-4">
        @csrf
        @method('PATCH')

        <div>
            <label class="block text-sm font-medium mb-1">Mật khẩu mới (tối thiểu 6 ký tự)</label>
            <input
                type="password"
                name="password"
                class="w-full border rounded px-3 py-2 text-sm"
                required
                autofocus
            >
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Nhập lại mật khẩu mới</label>
            <input
                type="password"
                name="password_confirmation"
                class="w-full border rounded px-3 py-2 text-sm"
                required
            >
        </div>

        <div class="flex items-center gap-2 pt-1">
            <button type="submit" class="flex-1 bg-slate-900 hover:bg-slate-800 text-white font-medium py-2.5 rounded text-sm transition">
                Cập nhật mật khẩu
            </button>
            <a href="{{ route('users.index') }}" class="border px-4 py-2.5 rounded text-sm text-slate-600 hover:bg-slate-50">
                Hủy
            </a>
        </div>
    </form>
</div>
@endsection