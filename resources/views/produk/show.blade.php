@extends('layouts.layout')
@section('content')
    <div class="container">
        <h2>Detail Produk</h2>

        <div class="card">
            <div class="card-body">
                @if($produks->gambar)
                    <img src="{{ asset('storage/' . $produks->gambar) }}" width="250" class="mb-3">
                @endif

                <p><strong>Nama :</strong> {{ $produks->nama }}</p>
                <p><strong>Deskripsi :</strong> {{ $produks->deskripsi }}</p>
                <p><strong>Harga :</strong> ${{ number_format($produks->harga, 2) }}</p>
                <p><strong>Jumlah :</strong> {{ $produks->Jumlah }}</p>
                <p><strong>Kategori :</strong> {{ $produks->kategori->nama ?? '-' }}</p>
                <p><strong>Status :</strong>
                    <span class="badge bg-{{ $produks->status === 'aktif' ? 'sukses' : 'secondary' }}">
                        {{ ucfirst($produks->status) }}
                    </span>
                </p>

                <a href="{{ route('produk.ubah', $produks->id) }}" class="btn btn-warning">Ubah</a>
                <a href="{{ route('produk.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>

@endsection
