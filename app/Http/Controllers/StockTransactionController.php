<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockTransactionController extends Controller
{
    public function create()
    {
        $products = Product::orderBy('name')->get();
        $transactions = StockTransaction::with('product')->latest()->paginate(15);

        return view('transactions.create', compact('products', 'transactions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:import,export',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
            'partner_name' => 'nullable|string|max:255',
            'note' => 'nullable|string|max:1000',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                // Khóa bản ghi sản phẩm để tránh race condition khi nhiều người xuất cùng lúc
                $product = Product::lockForUpdate()->findOrFail($validated['product_id']);

                if ($validated['type'] === 'export' && $product->stock_quantity < $validated['quantity']) {
                    throw ValidationException::withMessages([
                        'quantity' => "Tồn kho không đủ! Hiện chỉ còn {$product->stock_quantity} {$product->unit}.",
                    ]);
                }

                $prefix = $validated['type'] === 'import' ? 'PN' : 'PX';
                $refCode = $prefix . '-' . now()->format('Ymd-His') . '-' . rand(10, 99);

                StockTransaction::create([
                    'reference_code' => $refCode,
                    'product_id' => $product->id,
                    'type' => $validated['type'],
                    'quantity' => $validated['quantity'],
                    'unit_price' => $validated['unit_price'],
                    'partner_name' => $validated['partner_name'] ?? null,
                    'note' => $validated['note'] ?? null,
                ]);

                if ($validated['type'] === 'import') {
                    $product->increment('stock_quantity', $validated['quantity']);
                } else {
                    $product->decrement('stock_quantity', $validated['quantity']);
                }
            });
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        return redirect()->route('transactions.create')
            ->with('success', 'Đã ghi nhận phiếu nhập/xuất và cập nhật tồn kho.');
    }
}