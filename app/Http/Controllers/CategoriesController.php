<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoriesController extends Controller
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
        $categories = Category::where('name', 'like', "%{$keyword}%")
            ->orWhere('name', 'like', "%{$keyword}%")
            ->orderBy('name')
            ->paginate(5);

        // return response()->json(['products' => $products]);
        // return response()->json($products);
        return view('categories.index', compact('categories', 'keyword'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'name' => 'required|string|max:50',
        ]);

        Category::create($validateData);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()
            ->route('categories.index')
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
        $categories = Category::find($id);

        if (!$categories) {
            return redirect()->route('categories.index')->with('error', 'Produk tidak ditemukan');
        }

        $title = 'Edit Produk';
        return view('categories.edit', compact('categories', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validateData = $request->validate([
            'name' => 'required|string|max:50',
            
        ]);

        $categories = Category::find($id);
        if (!$categories) {
            return response()->json(['message' => 'Kategori Tidak Ditemukan'], 404);
        }

        $categories->update($validateData);
        // return response()->json(['message' => 'Produk berhasil ditambahkan', 'categorie' => $categories]);
        return redirect('/categories')->with('success', 'Kategori berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $categories = Category::find($id);

        if (!$categories) {
            return response()->json(['message' => 'Kategori tidak ditemukan'], 404);
        }
        $categories->delete();
        // return response()->json(['message' => 'Kategori berhasil dihapus']);
        return redirect('/categories')->with('success', 'Kategori berhasil dihapus!');
    }
}
