@extends('layouts.app')

@section('content')
    <h2>Daftar Brand</h2>
    <div class="col-12 d-flex justify-content-between items-center">
        <form action="{{ route('brands.index') }}" method="GET">
            <input class="" type="text" name="keyword" placeholder="Cari produk...">
            <button type="submit">Cari</button>
        </form>
        <a href="{{ route('brands.create') }}" class="btn btn-success">Tambah Produk</a>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($brands as $brand)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $brand->name }}</td>
                    <td>
                        <a href="{{ route('brands.show', $brand->id) }}" class="btn btn-info">Detail</a>
                        <a href="{{ route('brands.edit', $brand->id) }}" class="btn btn-primary">edit</a>
                        <form action="{{ route('brands.destroy', $brand->id) }}" method="POST"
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
    {{ $brands->links() }}
@endsection
