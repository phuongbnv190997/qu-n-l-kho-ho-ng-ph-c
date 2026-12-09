@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Form tạo tài khoản --}}
    <div class="bg-white p-5 rounded-lg shadow-sm border h-fit">
        <h2 class="font-semibold text-base mb-4">Tạo tài khoản mới</h2>

        <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium mb-1">Họ và tên</label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="VD: Nguyễn Văn A"
                    class="w-full border rounded px-3 py-2 text-sm"
                    required
                >
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Email đăng nhập</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nhanvien@warehouse.local"
                    class="w-full border rounded px-3 py-2 text-sm"
                    required
                >
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Vai trò</label>
                <select name="role" class="w-full border rounded px-3 py-2 text-sm bg-white" required>
                    <option value="staff" @selected(old('role', 'staff') === 'staff')>Thủ kho / Nhân viên (staff)</option>
                    <option value="admin" @selected(old('role') === 'admin')>Quản trị viên (admin)</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Mật khẩu (tối thiểu 6 ký tự)</label>
                <input
                    type="password"
                    name="password"
                    class="w-full border rounded px-3 py-2 text-sm"
                    required
                >
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Nhập lại mật khẩu</label>
                <input
                    type="password"
                    name="password_confirmation"
                    class="w-full border rounded px-3 py-2 text-sm"
                    required
                >
            </div>

            <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-medium py-2.5 rounded text-sm transition">
                Tạo tài khoản
            </button>
        </form>
    </div>

    {{-- Danh sách tài khoản --}}
    <div class="lg:col-span-2 bg-white p-5 rounded-lg shadow-sm border">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <h2 class="font-semibold text-base">Danh sách tài khoản</h2>

            <form action="{{ route('users.index') }}" method="GET" class="flex flex-wrap gap-2">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Tìm tên hoặc email..."
                    class="border rounded px-3 py-1.5 text-sm"
                >
                <select name="role" class="border rounded px-3 py-1.5 text-sm bg-white">
                    <option value="">Tất cả quyền</option>
                    <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                    <option value="staff" @selected(request('role') === 'staff')>Staff</option>
                </select>
                <button type="submit" class="bg-slate-800 hover:bg-slate-700 text-white px-3 py-1.5 rounded text-sm">
                    Lọc
                </button>
                @if(request()->hasAny(['search', 'role']))
                    <a href="{{ route('users.index') }}" class="border px-3 py-1.5 rounded text-sm text-slate-600 hover:bg-slate-50">
                        Xóa lọc
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b text-slate-500">
                        <th class="py-2">Họ tên</th>
                        <th class="py-2">Email</th>
                        <th class="py-2">Vai trò</th>
                        <th class="py-2 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr class="border-b last:border-0">
                            <td class="py-2 font-medium">{{ $user->name }}</td>
                            <td class="py-2 text-slate-600">{{ $user->email }}</td>
                            <td class="py-2">
                                <form action="{{ route('users.update-role', $user) }}" method="POST" class="inline-flex items-center gap-1">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" class="border rounded px-2 py-1 text-xs bg-white">
                                        <option value="staff" @selected($user->role === 'staff')>staff</option>
                                        <option value="admin" @selected($user->role === 'admin')>admin</option>
                                    </select>
                                    <button type="submit" class="text-xs bg-slate-200 hover:bg-slate-300 px-2 py-1 rounded">
                                        Lưu
                                    </button>
                                </form>
                            </td>
                            <td class="py-2 text-right whitespace-nowrap">
                            
                                @if(auth()->id() !== $user->id)
                                    <form action="{{ route('users.destroy', $user) }}" method="POST"
                                          class="inline" onsubmit="return confirm('Xóa tài khoản {{ $user->email }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:bg-slate-300 text-xs px-2 py-1 rounded">
                                            Xóa
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400">Đang dùng</span>
                                @endif
                                <a href="{{ route('users.password.edit', $user) }}"
                                   class="text-xs bg-slate-200 hover:bg-slate-300 px-2 py-1 rounded">
                                    Đổi mật khẩu
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-slate-400">Không có tài khoản nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection