@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Form thêm sản phẩm mới --}}
    <div class="bg-white p-5 rounded-lg shadow-sm border h-fit">
        <h2 class="font-semibold text-base mb-4">
            {{ $editingProduct ? 'Chỉnh sửa sản phẩm' : 'Thêm sản phẩm mới' }}
        </h2>
    
        @if($categories->isEmpty())
            <div class="p-3 rounded bg-amber-50 border border-amber-200 text-amber-800 text-xs mb-4">
                Chưa có danh mục nào. Hãy thêm ít nhất 1 danh mục trước khi lưu sản phẩm.
            </div>
        @endif
    
        <form
            action="{{ $editingProduct ? route('products.update', $editingProduct) : route('products.store') }}"
            method="POST"
            class="space-y-4"
        >
            @csrf
            @if($editingProduct)
                @method('PUT')
            @endif
    
            <div>
                <label class="block text-sm font-medium mb-1">Danh mục</label>
                <select name="category_id" class="w-full border rounded px-3 py-2 text-sm bg-white" required>
                    <option value="">-- Chọn danh mục --</option>
                    @foreach($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            @selected(old('category_id', $editingProduct->category_id ?? '') == $category->id)
                        >
                            {{ $category->code }} - {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
    
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium mb-1">Mã SKU</label>
                    <input
                        type="text"
                        name="sku"
                        value="{{ old('sku', $editingProduct->sku ?? '') }}"
                        placeholder="VD: SP-001"
                        class="w-full border rounded px-3 py-2 text-sm font-mono"
                        required
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Đơn vị tính</label>
                    <input
                        type="text"
                        name="unit"
                        value="{{ old('unit', $editingProduct->unit ?? 'cái') }}"
                        placeholder="cái, hộp, thùng..."
                        class="w-full border rounded px-3 py-2 text-sm"
                        required
                    >
                </div>
            </div>
    
            <div>
                <label class="block text-sm font-medium mb-1">Tên sản phẩm</label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $editingProduct->name ?? '') }}"
                    placeholder="VD: Thùng carton 5 lớp"
                    class="w-full border rounded px-3 py-2 text-sm"
                    required
                >
            </div>
            
            <div class="grid grid-cols-2 gap-3 hidden">
                <div>
                    <label class="block text-sm font-medium mb-1">Giá nhập (VNĐ)</label>
                    <input
                        type="number"
                        name="cost_price"
                        min="0"
                        step="0.01"
                        value="{{ old('cost_price', $editingProduct->cost_price ?? 0) }}"
                        class="w-full border rounded px-3 py-2 text-sm"
                        required
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Giá bán (VNĐ)</label>
                    <input
                        type="number"
                        name="sale_price"
                        min="0"
                        step="0.01"
                        value="{{ old('sale_price', $editingProduct->sale_price ?? 0) }}"
                        class="w-full border rounded px-3 py-2 text-sm"
                        required
                    >
                </div>
            </div>
    
            @if(!$editingProduct)
                <div class="">
                    <div>
                        <label class="block text-sm font-medium mb-1">Tồn đầu kỳ</label>
                        <input
                            type="number"
                            name="stock_quantity"
                            min="0"
                            value="{{ old('stock_quantity', 0) }}"
                            class="w-full border rounded px-3 py-2 text-sm"
                        >
                    </div>
                    <div class="hidden">
                        <label class="block text-sm font-medium mb-1">Ngưỡng cảnh báo</label>
                        <input
                            type="number"
                            name="min_stock"
                            min="0"
                            value="{{ old('min_stock', 10) }}"
                            class="w-full border rounded px-3 py-2 text-sm"
                            required
                        >
                    </div>
                </div>
            @else
                <div class="hidden">
                    <label class="block text-sm font-medium mb-1">Ngưỡng cảnh báo</label>
                    <input
                        type="number"
                        name="min_stock"
                        min="0"
                        value="{{ old('min_stock', $editingProduct->min_stock) }}"
                        class="w-full border rounded px-3 py-2 text-sm"
                        required
                    >
                </div>
            @endif
    
            <div>
                <label class="block text-sm font-medium mb-1">Hạn sử dụng (nếu có)</label>
                <input
                    type="date"
                    name="expired_at"
                    value="{{ old('expired_at', optional($editingProduct->expired_at ?? null)->format('Y-m-d')) }}"
                    class="w-full border rounded px-3 py-2 text-sm bg-white"
                >
            </div>
    
            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 bg-slate-900 hover:bg-slate-800 text-white font-medium py-2.5 rounded text-sm transition">
                    {{ $editingProduct ? 'Lưu thay đổi' : 'Lưu sản phẩm' }}
                </button>
    
                @if($editingProduct)
                    <a href="{{ route('products.index') }}" class="border px-3 py-2.5 rounded text-sm text-slate-600 hover:bg-slate-50">
                        Hủy
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Danh sách sản phẩm & tồn kho --}}
    <div class="lg:col-span-2 bg-white p-5 rounded-lg shadow-sm border">
        <div>
            <h2 class="font-semibold text-base">Danh sách sản phẩm & tồn kho</h2>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">

            <form action="{{ route('products.index') }}" method="GET" class="flex flex-wrap gap-2">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Tìm tên hoặc SKU..."
                       class="border rounded px-3 py-1.5 text-sm">

                <select name="category_id" class="border rounded px-3 py-1.5 text-sm bg-white">
                    <option value="">Tất cả danh mục</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <select name="expiry_status" class="border rounded px-3 py-1.5 text-sm bg-white">
                    <option value="">Tất cả hạn SD</option>
                    <option value="expiring_soon" @selected(request('expiry_status') === 'expiring_soon')>Sắp hết hạn (<= 30 ngày)</option>
                    <option value="expired" @selected(request('expiry_status') === 'expired')>Đã hết hạn</option>
                </select>

                <button type="submit" class="bg-slate-800 hover:bg-slate-700 text-white px-3 py-1.5 rounded text-sm">
                    Lọc
                </button>
                @if(request()->hasAny(['search', 'category_id']))
                    <a href="{{ route('products.index') }}" class="border px-3 py-1.5 rounded text-sm text-slate-600 hover:bg-slate-50">
                        Xóa lọc
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b text-slate-500">
                        <th class="py-2">SKU</th>
                        <th class="py-2">Sản phẩm</th>
                        <th class="py-2">Danh mục</th>
                        <th class="py-2 text-right">Giá nhập</th>
                        <th class="py-2 text-right">Tồn kho</th>
                        <th class="py-2 text-center">Hạn sử dụng</th>
                        <th class="py-2">Trạng thái</th>
                        <th class="py-2">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr class="border-b last:border-0">
                            <td class="py-2 font-mono text-xs">{{ $product->sku }}</td>
                            <td class="py-2 font-medium">{{ $product->name }}</td>
                            <td class="py-2 text-slate-600">{{ $product->category->name ?? '-' }}</td>
                            <td class="py-2 text-right">{{ number_format($product->cost_price) }}đ</td>
                            <td class="py-2 text-right font-semibold">
                                {{ number_format($product->stock_quantity) }} {{ $product->unit }}
                            </td>
                            <td class="py-2 text-xs text-center">
                                @if($product->expired_at)
                                    <span class="font-mono">{{ $product->expired_at->format('d/m/Y') }}</span>
                                    @if($product->isExpired())
                                        <span class="ml-1 px-1.5 py-0.5 rounded bg-rose-100 text-rose-700 font-medium">Hết hạn</span>
                                    @elseif($product->isExpiringSoon(30))
                                        <span class="ml-1 px-1.5 py-0.5 rounded bg-amber-100 text-amber-700 font-medium">Sắp hết hạn</span>
                                    @endif
                                @else
                                    <span class="text-slate-400">Không có</span>
                                @endif
                            </td>
                            <td class="py-2">
                                @if($product->stock_quantity <= 0)
                                    <span class="px-2 py-0.5 rounded bg-rose-100 text-rose-700 text-xs font-medium">Hết hàng</span>
                                @elseif($product->isLowStock())
                                    <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-700 text-xs font-medium">Sắp hết (<= {{ $product->min_stock }})</span>
                                @else
                                    <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-700 text-xs font-medium">Ổn định</span>
                                @endif
                            </td>
                            <td class="py-2 text-right whitespace-nowrap">
                                <a href="{{ route('products.index', array_merge(request()->query(), ['edit' => $product->id])) }}"
                                   class="text-sky-600 hover:underline mr-3">
                                    Sửa
                                </a>
                            
                                <form action="{{ route('products.destroy', $product) }}" method="POST"
                                      class="inline" onsubmit="return confirm('Xóa sản phẩm {{ $product->sku }}?');">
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
                            <td colspan="7" class="py-6 text-center text-slate-400">Không tìm thấy sản phẩm phù hợp.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection