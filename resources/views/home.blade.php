@extends('layouts.app')
@section('title')
    Home
@endsection

@section('content')
    <div class="col-8 my-4">
        <h3 class="fw-light">Wellcome, <span class="fw-medium">{{ Auth::user()->name }}</span></h3>
        <div class="card-header">{{ __('Dashboarda') }}</div>
    </div>

    <div class="container">
        <div class="row justify-content-center d-flex">
            
                
                    {{-- <div class="card-header">{{ __('Products Data') }}</div> --}}


                    <div class="col-md-3">
                        <div class="card bg-info text-white shadow">
                            <div class="card-header">
                                Produk
                            </div>
                            <div class="card-body">
                                <h3>{{ $product_count }} data produk</h3>
                            </div>
                            <div class="card-footer text-end">
                                <a href="{{ route('products.index') }}" class="text-white text-decoration-none">Selengkapnya
                                    &raquo;</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-secondary text-white shadow">
                            <div class="card-header">
                                Brands
                            </div>
                            <div class="card-body">
                                <h3>{{ $brand_count }} data brand</h3>
                            </div>
                            <div class="card-footer text-end">
                                <a href="{{ route('brands.index') }}" class="text-white text-decoration-none">Selengkapnya
                                    &raquo;</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-primary text-white shadow">
                            <div class="card-header">
                                Kategori
                            </div>
                            <div class="card-body">
                                <h3>{{ $category_count }} data kategori</h3>
                            </div>
                            <div class="card-footer text-end">
                                <a href="{{ route('categories.index') }}" class="text-white text-decoration-none">Selengkapnya
                                    &raquo;</a>
                            </div>
                        </div>
                    </div>
                
            
        </div>
    </div>
@endsection
