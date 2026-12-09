<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->expiry_status === 'expired') {
            $query->whereNotNull('expired_at')
                  ->whereDate('expired_at', '<', now()->toDateString());
        } elseif ($request->expiry_status === 'expiring_soon') {
            $query->whereNotNull('expired_at')
                  ->whereDate('expired_at', '>=', now()->toDateString())
                  ->whereDate('expired_at', '<=', now()->addDays(30)->toDateString());
        }

        $products = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();

        $editingProduct = null;
        if ($request->filled('edit')) {
            $editingProduct = Product::find($request->edit);
        }

        return view('products.index', compact('products', 'categories', 'editingProduct'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sku' => 'required|string|max:50|unique:products,sku',
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:30',
            'cost_price' => 'required|numeric|min:0',
            'sale_price' => 'required|numeric|min:0',
            'stock_quantity' => 'nullable|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'expired_at' => 'nullable|date',
        ]);

        $validated['stock_quantity'] = $validated['stock_quantity'] ?? 0;

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Đã thêm sản phẩm mới vào danh mục.');
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sku' => 'required|string|max:50|unique:products,sku,' . $product->id,
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:30',
            'cost_price' => 'required|numeric|min:0',
            'sale_price' => 'required|numeric|min:0',
            'min_stock' => 'required|integer|min:0',
            'expired_at' => 'nullable|date',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', "Đã cập nhật sản phẩm {$product->sku}.");
    }

    public function destroy(Product $product)
    {
        if ($product->transactions()->exists()) {
            return redirect()->route('products.index')
                ->withErrors(['delete' => "Không thể xóa sản phẩm {$product->sku} vì đã có lịch sử nhập/xuất kho."]);
        }

        $sku = $product->sku;
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', "Đã xóa sản phẩm {$sku}.");
    }
}