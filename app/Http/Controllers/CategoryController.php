<?php
namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller {
    public function index(Request $request) {
        $query = Category::query();

        if ($request->filled('search')) {
            $query->where('ten_danh_muc', 'like', '%' . $request->search . '%');
        }

        $categories = $query->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create() {
        return view('admin.categories.create');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'ten_danh_muc' => 'required|string|max:255',
            'mo_ta' => 'nullable|string',
        ]);
        Category::create($validated);
        
        // Đã sửa: Thêm admin.
        return redirect()->route('admin.categories.index')->with('success', 'Thêm danh mục thành công!');
    }

    public function edit($id) {
        $dm = Category::findOrFail($id);
        return view('admin.categories.edit', compact('dm'));
    }

    public function update(Request $request, $id) {
        $validated = $request->validate([
            'ten_danh_muc' => 'required|string|max:255',
            'mo_ta' => 'nullable|string',
        ]);
        $dm = Category::findOrFail($id);
        $dm->update($validated);
        
        // Đã sửa: Thêm admin.
        return redirect()->route('admin.categories.index')->with('success', 'Cập nhật danh mục thành công!');
    }

    public function destroy($id) {
        $dm = Category::findOrFail($id);
        $dm->delete();
        
        // Đã sửa: Thêm admin.
        return redirect()->route('admin.categories.index')->with('success', 'Xóa danh mục thành công!');
    }
}