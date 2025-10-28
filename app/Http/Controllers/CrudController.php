<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CrudController extends Controller
{
    // Show Products
    public function index()
    {
        $products = Product::all();
        return view('products', compact('products'));
    }

    // Add Product
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'category' => 'required|string|max:20',
            'amount' => 'required|integer'
        ]);

        Product::create($request->only(['name', 'category', 'amount']));

        return redirect('/products')->with('success', 'Produk berhasil ditambahkan.');
    }

    // Update Product
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'sometimes|string|max:100',
            'category' => 'sometimes|string|max:20',
            'amount' => 'sometimes|integer'
        ]);

        $product = Product::find($id);

        if (!$product) {
            return back()->with('error', 'Produk tidak ditemukan!');
        }

        $product->update($request->only(['name', 'category', 'amount']));

        return redirect('/products')->with('success', 'Produk berhasil diperbarui.');
    }

    // Delete Product (single)
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return back()->with('error', 'Produk tidak ditemukan!');
        }

        $product->delete();

        return redirect('/products')->with('success', 'Produk berhasil dihapus.');
    }

    // Delete Selected (bulk)
    public function deleteSelected(Request $request)
    {
        $productIds = $request->input('check', []);

        if (empty($productIds)) {
            return back()->with('error', 'Tidak ada produk yang dipilih untuk dihapus.');
        }

        $deletedCount = Product::destroy($productIds);

        return redirect('/products')->with('success', $deletedCount . ' produk berhasil dihapus.');
    }
}
