<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Models\Product;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::query();

        if ($request->filled('keyword')) {
            $kw = $request->keyword;
            $query->where('ten_ncc', 'like', '%' . $kw . '%')
                ->orWhere('email', 'like', '%' . $kw . '%')
                ->orWhere('sdt', 'like', '%' . $kw . '%');
        }

        $suppliers = $query->paginate(10);

        return view('admin.suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('admin.suppliers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'ten_ncc' => 'required',
            'dia_chi' => 'required',
            'sdt' => 'required',
            'email' => 'required|email|unique:nha_cung_cap,email',
        ]);
        
        Supplier::create($request->all());
        
        // Đã sửa: Thêm admin. vào route
        return redirect()->route('admin.suppliers.index')->with('success', 'Thêm nhà cung cấp thành công');
    }

    public function edit(Supplier $supplier)
    {
        return view('admin.suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'ten_ncc' => 'required',
            'dia_chi' => 'required',
            'sdt' => 'required',
            'email' => 'required|email|unique:nha_cung_cap,email,' . $supplier->id_ncc . ',id_ncc',
        ]);
        
        $supplier->update($request->all());
        
        // Đã sửa: Thêm admin. vào route
        return redirect()->route('admin.suppliers.index')->with('success', 'Cập nhật thành công');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        
        // Đã sửa: Thêm admin. vào route
        return redirect()->route('admin.suppliers.index')->with('success', 'Xóa thành công');
    }

    public function getProducts($id)
    {
        $products = Product::where('id_nha_cung_cap', $id)->get();
        return response()->json($products);
    }
}