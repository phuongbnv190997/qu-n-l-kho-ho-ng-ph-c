@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Form Thêm / Sửa danh mục --}}
    <div class="bg-white p-5 rounded-lg shadow-sm border h-fit">
        <h2 class="font-semibold text-base mb-4">
            {{ $editingCategory ? 'Cập nhật danh mục' : 'Thêm danh mục mới' }}
        </h2>

        <form
            action="{{ $editingCategory ? route('categories.update', $editingCategory) : route('categories.store') }}"
            method="POST"
            class="space-y-4"
        >
            @csrf
            @if($editingCategory)
                @method('PUT')
            @endif

            <div>
                <label class="block text-sm font-medium mb-1">Mã danh mục</label>
                <input
                    type="text"
                    name="code"
                    value="{{ old('code', $editingCategory->code ?? '') }}"
                    placeholder="VD: BAOBI, THIETBI"
                    class="w-full border rounded px-3 py-2 text-sm font-mono uppercase"
                    required
                >
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Tên danh mục</label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $editingCategory->name ?? '') }}"
                    placeholder="VD: Bao bì & Đóng gói"
                    class="w-full border rounded px-3 py-2 text-sm"
                    required
                >
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Mô tả</label>
                <textarea
                    name="description"
                    rows="3"
                    placeholder="Mô tả ngắn gọn về nhóm hàng..."
                    class="w-full border rounded px-3 py-2 text-sm"
                >{{ old('description', $editingCategory->description ?? '') }}</textarea>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 bg-slate-900 hover:bg-slate-800 text-white font-medium py-2.5 rounded text-sm transition">
                    {{ $editingCategory ? 'Lưu thay đổi' : 'Thêm danh mục' }}
                </button>

                @if($editingCategory)
                    <a href="{{ route('categories.index') }}" class="border px-3 py-2.5 rounded text-sm text-slate-600 hover:bg-slate-50">
                        Hủy
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Danh sách danh mục --}}
    <div class="lg:col-span-2 bg-white p-5 rounded-lg shadow-sm border">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <h2 class="font-semibold text-base">Danh sách danh mục</h2>

            <form action="{{ route('categories.index') }}" method="GET" class="flex gap-2">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Tìm tên hoặc mã..."
                    class="border rounded px-3 py-1.5 text-sm"
                >
                <button type="submit" class="bg-slate-800 hover:bg-slate-700 text-white px-3 py-1.5 rounded text-sm">
                    Tìm
                </button>
                @if(request()->filled('search'))
                    <a href="{{ route('categories.index') }}" class="border px-3 py-1.5 rounded text-sm text-slate-600 hover:bg-slate-50">
                        Xóa lọc
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b text-slate-500">
                        <th class="py-2">Mã</th>
                        <th class="py-2">Tên danh mục</th>
                        <th class="py-2">Mô tả</th>
                        <th class="py-2 text-right">Số SP</th>
                        <th class="py-2 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr class="border-b last:border-0">
                            <td class="py-2 font-mono text-xs">{{ $category->code }}</td>
                            <td class="py-2 font-medium">{{ $category->name }}</td>
                            <td class="py-2 text-slate-600">{{ $category->description ?? '-' }}</td>
                            <td class="py-2 text-right font-semibold">{{ number_format($category->products_count) }}</td>
                            <td class="py-2 text-right whitespace-nowrap">
                                <a href="{{ route('categories.index', ['edit' => $category->id]) }}"
                                   class="text-sky-600 hover:underline mr-3">
                                    Sửa
                                </a>

                                <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                      class="inline" onsubmit="return confirm('Xóa danh mục này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">
                                        Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-slate-400">Chưa có danh mục nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $categories->links() }}
        </div>
    </div>
</div>
@endsection