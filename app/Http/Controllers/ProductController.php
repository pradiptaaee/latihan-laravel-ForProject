<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Brands;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');

        // $products = Product::all();
        $products = Product::with(['brand', 'category'])->get();
        
        // $products = Product::paginate($perPage = 10, $columns = ['*'], $pageName = 'prducts');
        $products = Product::where('name', 'like', "%{$keyword}%")
            ->orWhere('name', 'like', "%{$keyword}%")
            ->orderByDesc('name')
            ->paginate(10);

        // return response()->json(['products' => $products]);
        // return response()->json($products);
        return view('products.index', compact('products', 'keyword'));
    }

    public function create()
    {
        $brands = Brands::All();
        $categories= Category::All();
        return view('products.create', compact('brands', 'categories'));
    }

    /**
     * Menyimpan produk baru ke database
     */
    public function store(Request $request)
    {
        // Validasi input
        $validateData = $request->validate([
            'name' => 'required|string|max:50',
            'brand_id' => '|exists:brands,id',
            'category_id' => '|exists:category,id',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            // 'brand_id.required' => 'Brand wajib dipilih.',
            'brand_id.exists' => 'Brand yang dipilih tidak valid.',
            // 'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'price.required' => 'Harga wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'stock.required' => 'Stok wajib diisi.',
            'stock.integer' => 'Stok harus bilangan bulat.',
            'image.image' => 'File harus berupa gambar.',
        ]);

        
        if ($request->hasFile('image')) {
            // Folder: storage/app/public/products
            $path = $request->file('image')->store('images', 'public');
            $validateData['image'] = $path;
        }


        // Simpan ke database
        Product::create($validateData);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }
    

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $products = Product::find($id);
        if ($products) {
            // return response()->json(['products.show' => $products]);
            return view('products.show', compact('products'));
        } else {
            return response()->json(['message' => 'data tidak ada'], 404);
        }
    }

    public function edit(string $id)
    {
        $product = Product::find($id);
        $brands = Brands::All();
        $categories = Category::All();

        if (!$product) {
            return redirect()->route('products.index')->with('error', 'Produk tidak ditemukan');
        }


        return view('products.edit', compact('product', 'brands', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validateData = $request->validate([
            'name' => 'required|string|max:50',
            'brand_id' => 'required|exists:brands,id',
            'category_id' => 'required|exists:category,id',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'brand_id.required' => 'Brand wajib dipilih.',
            'brand_id.exists' => 'Brand yang dipilih tidak valid.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'price.required' => 'Harga wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'stock.required' => 'Stok wajib diisi.',
            'stock.integer' => 'Stok harus bilangan bulat.',
            'image.image' => 'File harus berupa gambar.',
        ]);

        $products = Product::findOrFail($id);
        if (!$products) {
            return response()->json(['message' => 'Produk Tidak Ditemukan'], 404);
        }

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($products->image && Storage::exists($products->image)) {
                Storage::delete($products->image);
            }

            // Simpan gambar baru
            $path = $request->file('image')->store('images','public');
            $validateData['image'] = $path;
        } else {
            // Jika tidak ada gambar baru, tetap gunakan yang lama
            $validateData['image'] = $products->image;
        }


        $products->update($validateData);
        // return response()->json(['message' => 'Produk berhasil ditambahkan', 'product' => $products]);
        return redirect('/products')->with('success', 'Produk berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Produk tidak ditemukan'],404);
        }
        $product->delete();
        // return response()->json(['message' => 'Produk berhasil dihapus']);
        return redirect('/products')->with('success', 'Produk berhasil dihapus!');
    }
}

