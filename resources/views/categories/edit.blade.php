@extends('layouts.app')

@section('content')
    <h2>Edit Kategori</h2>
    <form action="{{ route('categories.update', $categories->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="name">Nama Kategori:</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ $categories->name }}" required>
        </div>
        
        <br>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
@endsection