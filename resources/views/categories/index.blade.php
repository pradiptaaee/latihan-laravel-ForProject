@extends('layouts.app')

@section('content')
    <h2>Daftar Kategori</h2>
    <div class="col-12 d-flex justify-content-between items-center">
        <form action="{{ route('categories.index') }}" method="GET">
            <input class="" type="text" name="keyword" placeholder="Cari produk...">
            <button type="submit">Cari</button>
        </form>
        <a href="{{ route('categories.create') }}" class="btn btn-success">Tambah Produk</a>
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
            @foreach ($categories as $categori)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $categori->name }}</td>
                    <td>
                        <a href="{{ route('categories.show', $categori->id) }}" class="btn btn-info">Detail</a>
                        <a href="{{ route('categories.edit', $categori->id) }}" class="btn btn-primary">edit</a>
                        <form action="{{ route('categories.destroy', $categori->id) }}" method="POST"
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
    {{ $categories->links() }}
@endsection
