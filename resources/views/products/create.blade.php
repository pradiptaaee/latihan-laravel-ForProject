@extends('layouts.app')

@section('title')
    Create Product
@endsection

@section('content')
    <h2>Tambah Produk</h2>
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group>
            <label for="name">Nama Produk:</label>
            <input type="text" class="form-control" id="name" name="name" value=" ">
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror

        </div>
        <div class="form-group">
            <label for="brand_id">Brand:</label>
            <select name="brand_id">
                @foreach ($brands as $merek)
                    <option value="{{ $merek->id }}">{{ $merek->name }}</option>
                @endforeach
            </select>
            @error('brand_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror

        </div>
        <div class="form-group">
            <label for="category_id">Kategori:</label>
            <select name="category_id">
                @foreach ($categories as $kategori)
                    <option value="{{ $kategori->id }}">{{ $kategori->name }}</option>
                @endforeach
            </select>
            @error('category_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror

        </div>
        <div class="form-group">
            <label for="price">Harga:</label>
            <input type="text" class="form-control" id="price" name="price" value=" ">
            @error('price')
                <small class="text-danger">{{ $message }}</small>
            @enderror

        </div>
        <div class="form-group">
            <label for="stock">Stok:</label>
            <input type="text" class="form-control" id="stock" name="stock" value=" ">
            @error('stock')
                <small class="text-danger">{{ $message }}</small>
            @enderror

        </div>
        <div class="form-group">
            <label for="image">Gambar:</label>
            <input type="file" name="image" accept="image/*">
            @error('image')
                <small class="text-danger">{{ $message }}</small>
            @enderror

        </div>
        <br>
        <button type="submit" class="btn btn-primary">Tambahakan</button>
    </form>
@endsection
