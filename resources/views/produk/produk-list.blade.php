@extends('layouts.layout')
@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col">
                        <h2>Produk List</h2>
                    </div>
                    <div class="col">
                        <div class="row">
                            <div class="col-md-6">
                                <form class="d-flex" role="search" action="{{ route('produk.index')}}" method="GET">
                                    @csrf
                                    <input class="form-control me-2" name="search" type="search" placeholder="Cari pproduk"
                                        aria-label="Search">
                                    <button class="btn btn-outline-success" type="submit">Cari</button>
                                </form>
                            </div>
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col">
                                        <a href="{{ route('produk.trashed')}}" class="float-end btn btn-warning">Terhapus</a>
                                    </div>
                                    <div class="col">
                                        <a href="/buat-produk" class="float-end btn btn-success">Tambah</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            @if (Session::has('sukses'))
                <span class="alert alert-success p-2">{{ Session::get('sukses')}}</span>
            @endif
            @if (Session::has('error'))
                <span>{{ Session::get('error')}}</span>
            @endif
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Nama Produk</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Jumlah</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Status</th>
                            <th scope="col">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (count($produks) > 0)
                            @foreach ($produks as $produk)
                                <tr>
                                    <th scope="row">{{ $loop->iteration }}</th>
                                    <td>{{ str($produk->nama)->words(2)}}</td>
                                    <td>{{ $produk->kategori->nama ?? '-'}}</td>
                                    <td>{{ $produk->Jumlah}}</td>
                                    <td>{{ $produk->harga}}</td>
                                    <td>{{ $produk->status}}</td>
                                    <td>{{ str($produk->deskripsi)->words(5)}}</td>
                                    <td><a href="{{ route('produk.show', $produk->id) }} " class="btn btn-success btn-sm">Lihat</a>
                                    <td><a href="{{ route('produk.ubah', $produk->id) }} " class="btn btn-primary btn-sm">Ubah</a>
                                    </td>
                                    <td>
                                        <form action="{{ route('produk.destroy', $produk->id) }}" method="POST"
                                            style="display:inline-block">
                                            @csrf @method('DELETE')
                                            <button onclick="return confirm('Are you sure?')"
                                                class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="text-center">Data tidak ada!</td>
                            </tr>
                        @endif

                    </tbody>
                </table>
                {{ $produks->links() }}
            </div>
        </div>
    </div>
@endsection
