@extends('layouts.layout')
@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col">
                        <h2>List Produk Terhapus</h2>
                    </div>
                    <div class="col">
                        <div class="row">
                            <div class="col-md-6">
                                <form class="d-flex" role="search" action="{{ route('produk.trashed')}}" method="GET">
                                    @csrf
                                    <input class="form-control me-2" name="cari" type="search" placeholder="Cari"
                                        aria-label="Search">
                                    <button class="btn btn-outline-success" type="submit">Cari</button>
                                </form>
                            </div>
                            <div class="col-md-6">
                                <a href="{{ route('produk.index')}}" class="float-end btn btn-warning">Lihat Semua Produk</a>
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
                        @forelse ($produks as $produk)
                                <tr>
                                    <th scope="row">{{ $loop->iteration }}</th>
                                    <td>{{ $produk->nama}}</td>
                                    <td>{{ $produk->kategori->nama ?? '-' }}</td>
                                    <td>{{ $produk->Jumlah}}</td>
                                    <td>{{ $produk->harga}}</td>
                                    <td>{{ $produk->status}}</td>
                                    <td>{{ $produk->deskripsi}}</td>
                                    <td><a href="{{ route('trashed.show', $produk->id) }} " class="btn btn-success btn-sm">Lihat</a>
                                    <td>
                                        <form action="{{ route('produk.restore', $produk->id) }}" method="POST"
                                            style="display:inline-block">
                                            @csrf @method('PUT')
                                            <button onclick="return confirm('Apa kamu yakin?')"
                                                class="btn btn-sm btn-info">Kembalikan</button>
                                        </form>
                                    </td>
                                    <td>
                                        <form action="{{ route('produk.delete', $produk->id) }}" method="POST"
                                            style="display:inline-block">
                                            @csrf @method('DELETE')
                                            <button onclick="return confirm('Apa kamu yakin?')"
                                                class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">Data tidak ditemukan!</td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
                {{ $produks->links() }}
            </div>
        </div>
    </div>
@endsection
