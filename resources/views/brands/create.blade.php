@extends('layouts.app')

@section('title')
    Create Product
@endsection

@section('content')
    <h2>Tambah Brand</h2>
    <form action="{{ route('brands.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="name">Brand:</label>
            <input type="text" class="form-control" id="name" name="name" value=" ">
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror

        </div>
        
        <br>
        <button type="submit" class="btn btn-primary">Tambahakan</button>
    </form>
@endsection
