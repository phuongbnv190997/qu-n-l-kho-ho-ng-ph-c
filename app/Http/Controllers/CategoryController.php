<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::withCount('products');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $categories = $query->latest()->paginate(15)->withQueryString();

        $editingCategory = null;
        if ($request->filled('edit')) {
            $editingCategory = Category::find($request->edit);
        }

        return view('categories.index', compact('categories', 'editingCategory'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:30|unique:categories,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));

        Category::create($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Đã thêm danh mục mới.');
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:30|unique:categories,code,' . $category->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));

        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Đã cập nhật danh mục.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return redirect()->route('categories.index')
                ->withErrors(['delete' => 'Không thể xóa danh mục đang có sản phẩm.']);
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Đã xóa danh mục.');
    }
}