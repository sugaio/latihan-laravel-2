<div class="mb-3">
    <label class="form-label">Nama Produk *</label>
    <input type="text" name="nama" class="form-control" value="{{ old('nama', $produk->nama ?? '') }}">
    @error('nama')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-control">{{ old('deskripsi', $produk->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Harga *</label>
    <input type="number" name="harga" step="0.01" class="form-control"
        value="{{ old('harga', $produk->harga ?? '') }}">
    @error('harga')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Jumlah *</label>
    <input type="number" name="Jumlah" class="form-control" value="{{ old('Jumlah', $produk->Jumlah ?? '') }}">
    @error('Jumlah')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Kategori</label>
    <select name="kategori_id" class="form-select">
        <option value="">Pilih Kategori</option>
        @foreach ($kategoris as $kategori)
            <option value="{{ $kategori->id }}" {{ old('kategori_id', $produk->kategori_id ?? '') == $kategori->id ? 'selected' : '' }}>
                {{ $kategori->nama }}
            </option>
        @endforeach
    </select>
    @error('kategori_id')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Status *</label>
    <select name="status" class="form-select">
        <option value="aktif" {{ (old('status', $produk->status ?? '') == 'aktif') ? 'selected' : '' }}>Aktif</option>
        <option value="tidak-aktif" {{ (old('status', $produk->status ?? '') == 'tidak-aktif') ? 'selected' : '' }}>Tidak Aktif
        </option>
    </select>
    @error('status')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Gambar Produk</label>
    <input type="file" name="gambar" class="form-control">
    @error('gambar')
        <span class="text-danger">{{ $message }}</span>
    @enderror
    @if (!empty($produk->gambar))
        <img src="{{ asset('storage/' . $produk->gambar) }}" class="mt-2" width="300">
    @endif
</div>
