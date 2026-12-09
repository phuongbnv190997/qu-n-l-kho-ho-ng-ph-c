@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Form tạo phiếu Nhập / Xuất --}}
    <div class="bg-white p-5 rounded-lg shadow-sm border h-fit">
        <h2 class="font-semibold text-base mb-4">Lập phiếu Nhập / Xuất kho</h2>

        <form action="{{ route('transactions.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium mb-1">Loại phiếu</label>
                <select name="type" id="tx-type" class="w-full border rounded px-3 py-2 text-sm bg-white" required>
                    <option value="import" @selected(old('type') === 'import')>Nhập kho (+ tồn kho)</option>
                    <option value="export" @selected(old('type') === 'export')>Xuất kho (- tồn kho)</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Sản phẩm</label>
                <select name="product_id" id="tx-product" class="w-full border rounded px-3 py-2 text-sm bg-white" required>
                    <option value="">-- Chọn sản phẩm --</option>
                    @foreach($products as $product)
                        <option
                            value="{{ $product->id }}"
                            data-stock="{{ $product->stock_quantity }}"
                            data-unit="{{ $product->unit }}"
                            data-cost="{{ $product->cost_price }}"
                            data-sale="{{ $product->sale_price }}"
                            @selected(old('product_id') == $product->id)
                        >
                            {{ $product->sku }} - {{ $product->name }} (Tồn: {{ $product->stock_quantity }} {{ $product->unit }})
                        </option>
                    @endforeach
                </select>
                <p id="stock-hint" class="text-xs text-slate-500 mt-1"></p>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium mb-1">Số lượng</label>
                    <input type="number" name="quantity" min="1" value="{{ old('quantity', 1) }}"
                           class="w-full border rounded px-3 py-2 text-sm" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Đơn giá (VNĐ)</label>
                    <input type="number" name="unit_price" id="tx-price" min="0" step="0.01" value="{{ old('unit_price', 0) }}"
                           class="w-full border rounded px-3 py-2 text-sm" required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Nhà cung cấp / Khách hàng</label>
                <input type="text" name="partner_name" value="{{ old('partner_name') }}"
                       placeholder="VD: Công ty ABC hoặc Khách lẻ"
                       class="w-full border rounded px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Ghi chú</label>
                <textarea name="note" rows="2" class="w-full border rounded px-3 py-2 text-sm"
                          placeholder="Số hóa đơn, biển số xe, lý do xuất...">{{ old('note') }}</textarea>
            </div>

            <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-medium py-2.5 rounded text-sm transition">
                Xác nhận lưu phiếu
            </button>
        </form>
    </div>

    {{-- Danh sách lịch sử nhập / xuất --}}
    <div class="lg:col-span-2 bg-white p-5 rounded-lg shadow-sm border">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-semibold text-base">Lịch sử phiếu nhập / xuất</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b text-slate-500">
                        <th class="py-2">Mã phiếu</th>
                        <th class="py-2">Loại</th>
                        <th class="py-2">Sản phẩm</th>
                        <th class="py-2 text-right">SL</th>
                        <th class="py-2 text-right">Đơn giá</th>
                        <th class="py-2 text-center">Đối tác</th>
                        <th class="py-2">Ngày lập</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $tx)
                        <tr class="border-b last:border-0">
                            <td class="py-2 font-mono text-xs">{{ $tx->reference_code }}</td>
                            <td class="py-2">
                                @if($tx->type === 'import')
                                    <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-700 text-xs font-medium">Nhập</span>
                                @else
                                    <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-700 text-xs font-medium">Xuất</span>
                                @endif
                            </td>
                            <td class="py-2">{{ $tx->product->name }}</td>
                            <td class="py-2 text-right font-semibold">
                                {{ $tx->type === 'import' ? '+' : '-' }}{{ number_format($tx->quantity) }}
                            </td>
                            <td class="py-2 text-right">{{ number_format($tx->unit_price) }}</td>
                            <td class="py-2 text-slate-600 text-center">{{ $tx->partner_name ?? '-' }}</td>
                            <td class="py-2 text-slate-500 text-xs">{{ $tx->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-slate-400">Chưa có phiếu nhập / xuất nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $transactions->links() }}
        </div>
    </div>
</div>

<script>
    const typeSelect = document.getElementById('tx-type');
    const productSelect = document.getElementById('tx-product');
    const priceInput = document.getElementById('tx-price');
    const stockHint = document.getElementById('stock-hint');

    function syncProductInfo() {
        const opt = productSelect.options[productSelect.selectedIndex];
        if (!opt || !opt.value) {
            stockHint.textContent = '';
            return;
        }
        const stock = opt.dataset.stock;
        const unit = opt.dataset.unit;
        const price = typeSelect.value === 'import' ? opt.dataset.cost : opt.dataset.sale;

        stockHint.textContent = `Tồn kho khả dụng: ${stock} ${unit}`;
        if (price) {
            priceInput.value = price;
        }
    }

    typeSelect.addEventListener('change', syncProductInfo);
    productSelect.addEventListener('change', syncProductInfo);
</script>
@endsection