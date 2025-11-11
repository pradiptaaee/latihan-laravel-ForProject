@extends('layouts.app')

@section('content')
    <h2>Daftar Produk</h2>
    <div class="col-12 d-flex justify-content-between items-center">
        <form action="{{ route('products.index') }}" method="GET">
            <input class="" type="text" name="keyword" placeholder="Cari produk...">
            <button type="submit">Cari</button>
        </form>
        <a href="{{ route('products.create') }}" class="btn btn-success">Tambah Produk</a>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Brand</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->brand->name ?? '-' }}</td>
                    <td>{{ $product->category->name ?? '-' }}</td>
                    <td>{{ $product->price }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="Gambar {{  $product->name }}"
                            width="100">
                        @else
                            <small>Tidak ada gambar</small>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('products.show', $product->id) }}" class="btn btn-info">Detail</a>
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary">edit</a>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                            style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Apakah anda ingin menghapus data ini?')">Hapus</button>
                        </form>

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $products->links() }}
@endsection
