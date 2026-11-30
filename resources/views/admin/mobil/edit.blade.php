@extends('layouts.admin')

@section('title', 'Edit Data Mobil')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Edit Data Mobil</h4>
    <a href="{{ route('mobil.show', $mobil) }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form method="POST" action="{{ route('mobil.update', $mobil) }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Merek <span class="text-danger">*</span></label>
                    <select name="merek_id" class="form-select" required>
                        @foreach ($mereks as $merek)
                            <option value="{{ $merek->id }}" @selected(old('merek_id', $mobil->merek_id) == $merek->id)>
                                {{ $merek->nama_merek }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tipe / Model <span class="text-danger">*</span></label>
                    <input type="text" name="tipe" class="form-control" value="{{ old('tipe', $mobil->tipe) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kategori Bodi</label>
                    <select name="kategori_id" class="form-select">
                        <option value="">-- Pilih Kategori (Opsional) --</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" @selected(old('kategori_id', $mobil->kategori_id) == $kategori->id)>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Tahun <span class="text-danger">*</span></label>
                    <input type="number" name="tahun" class="form-control" value="{{ old('tahun', $mobil->tahun) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Warna <span class="text-danger">*</span></label>
                    <input type="text" name="warna" class="form-control" value="{{ old('warna', $mobil->warna) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Nomor Polisi</label>
                    <input type="text" name="nopol" class="form-control" value="{{ old('nopol', $mobil->nopol) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_masuk" class="form-control"
                           value="{{ old('tanggal_masuk', $mobil->tanggal_masuk->format('Y-m-d')) }}" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Transmisi</label>
                    <select name="transmisi" class="form-select">
                        <option value="">-- Pilih --</option>
                        <option value="Automatic" @selected(old('transmisi', $mobil->transmisi) == 'Automatic')>Automatic</option>
                        <option value="Manual" @selected(old('transmisi', $mobil->transmisi) == 'Manual')>Manual</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Bahan Bakar</label>
                    <select name="bahan_bakar" class="form-select">
                        <option value="">-- Pilih --</option>
                        <option value="Bensin" @selected(old('bahan_bakar', $mobil->bahan_bakar) == 'Bensin')>Bensin</option>
                        <option value="Diesel" @selected(old('bahan_bakar', $mobil->bahan_bakar) == 'Diesel')>Diesel</option>
                        <option value="Hybrid" @selected(old('bahan_bakar', $mobil->bahan_bakar) == 'Hybrid')>Hybrid</option>
                        <option value="Listrik" @selected(old('bahan_bakar', $mobil->bahan_bakar) == 'Listrik')>Listrik</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Kilometer (km)</label>
                    <input type="number" name="kilometer" class="form-control" value="{{ old('kilometer', $mobil->kilometer) }}" min="0">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Harga Jual (Rp)</label>
                    <input type="number" name="harga_jual" class="form-control" value="{{ old('harga_jual', $mobil->harga_jual) }}" min="0">
                </div>

                <div class="col-12">
                    <label class="form-label">Deskripsi / Keterangan Tambahan</label>
                    <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $mobil->deskripsi) }}</textarea>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection