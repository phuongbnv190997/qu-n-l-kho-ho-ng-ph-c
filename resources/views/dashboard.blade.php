@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white p-5 rounded-lg shadow-sm border">
        <div class="text-sm text-slate-500">Tổng mã sản phẩm</div>
        <div class="text-2xl font-bold mt-1">{{ number_format($totalProducts) }}</div>
    </div>
    <div class="bg-white p-5 rounded-lg shadow-sm border">
        <div class="text-sm text-slate-500">Tổng số lượng tồn kho</div>
        <div class="text-2xl font-bold mt-1">{{ number_format($totalStockUnits) }}</div>
    </div>
    <div class="bg-white p-5 rounded-lg shadow-sm border">
        <div class="text-sm text-slate-500">Sản phẩm sắp hết hàng</div>
        <div class="text-2xl font-bold mt-1 text-amber-600">{{ $lowStockProducts->count() }}</div>
    </div>
</div>

<div class="bg-white rounded-lg shadow-sm border p-5">
    <h2 class="font-semibold text-base mb-4">Giao dịch nhập / xuất gần đây</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b text-slate-500">
                    <th class="py-2">Mã phiếu</th>
                    <th class="py-2">Sản phẩm</th>
                    <th class="py-2">Loại</th>
                    <th class="py-2 text-right">Số lượng</th>
                    <th class="py-2 text-right">Thời gian</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentTransactions as $tx)
                    <tr class="border-b last:border-0">
                        <td class="py-2 font-mono">{{ $tx->reference_code }}</td>
                        <td class="py-2">{{ $tx->product->name }}</td>
                        <td class="py-2">
                            @if($tx->type === 'import')
                                <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-700 text-xs">Nhập kho</span>
                            @else
                                <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-700 text-xs">Xuất kho</span>
                            @endif
                        </td>
                        <td class="py-2 text-right font-semibold">{{ number_format($tx->quantity) }}</td>
                        <td class="py-2 text-slate-500 text-right">{{ $tx->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-4 text-center text-slate-400">Chưa có giao dịch nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection