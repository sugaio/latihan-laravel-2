@extends('layouts.layout')
@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header">
                Ubah Produk
            </div>
            <div class="card-body">
                <form action="{{ route('produk.update',$id)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('produk.form')

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('produk.index')}}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>

    </div>

@endsection
