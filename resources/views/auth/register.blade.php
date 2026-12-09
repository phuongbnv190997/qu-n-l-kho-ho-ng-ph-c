@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-sm border mt-6">
    <h1 class="text-lg font-bold mb-4">Tạo tài khoản mới</h1>

    <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">Họ và tên</label>
            <input type="text" name="name" value="{{ old('name') }}"
                   class="w-full border rounded px-3 py-2 text-sm" required>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="w-full border rounded px-3 py-2 text-sm" required>
        </div>

        @if(auth()->check() && auth()->user()->isAdmin())
            <div>
                <label class="block text-sm font-medium mb-1">Vai trò</label>
                <select name="role" class="w-full border rounded px-3 py-2 text-sm bg-white">
                    <option value="staff" @selected(old('role') === 'staff')>Thủ kho (staff)</option>
                    <option value="admin" @selected(old('role') === 'admin')>Quản trị viên (admin)</option>
                </select>
            </div>
        @endif

        <div>
            <label class="block text-sm font-medium mb-1">Mật khẩu (tối thiểu 6 ký tự)</label>
            <input type="password" name="password"
                   class="w-full border rounded px-3 py-2 text-sm" required>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Nhập lại mật khẩu</label>
            <input type="password" name="password_confirmation"
                   class="w-full border rounded px-3 py-2 text-sm" required>
        </div>

        <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-medium py-2.5 rounded text-sm">
            Tạo tài khoản
        </button>
    </form>
</div>
@endsection