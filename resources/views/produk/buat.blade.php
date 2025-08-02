@extends('layouts.layout')
@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header">
                Tambah Produk Baru
            </div>
            <div class="card-body">
                <form action="{{ route('produk.store')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    @include('produk.form')

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('produk.index')}}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>

    </div>

@endsection
