<?php

namespace App\Http\Controllers;

use App\Models\Brands;
use Illuminate\Http\Request;

class BrandsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');

        // $products = Product::all();
        // $products = Category::with(['brand', 'category'])->get();

        // $products = Product::paginate($perPage = 10, $columns = ['*'], $pageName = 'prducts');
        $brands = Brands::where('name', 'like', "%{$keyword}%")
            ->orWhere('name', 'like', "%{$keyword}%")
            ->orderBy('name')
            ->paginate(5);

        // return response()->json(['products' => $products]);
        // return response()->json($products);
        return view('brands.index', compact('brands', 'keyword'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('brands.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'name' => 'required|string|max:50',
        ]);

        Brands::create($validateData);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()
            ->route('brands.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $brands = Brands::find($id);

        if (!$brands) {
            return redirect()->route('brands.index')->with('error', 'Produk tidak ditemukan');
        }

        $title = 'Edit Produk';
        return view('brands.edit', compact('brands', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validateData = $request->validate([
            'name' => 'required|string|max:50',

        ]);

        $brands = Brands::find($id);
        if (!$brands) {
            return response()->json(['message' => 'Kategori Tidak Ditemukan'], 404);
        }

        $brands->update($validateData);
        // return response()->json(['message' => 'Produk berhasil ditambahkan', 'brand' => $brands]);
        return redirect('/brands')->with('success', 'Kategori berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $brands = Brands::find($id);

        if (!$brands) {
            return response()->json(['message' => 'Kategori tidak ditemukan'], 404);
        }
        $brands->delete();
        // return response()->json(['message' => 'Kategori berhasil dihapus']);
        return redirect('/brands')->with('success', 'Kategori berhasil dihapus!');
    }
}
