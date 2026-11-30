@extends('layouts.admin')

@section('title', 'Tambah Mobil Masuk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Tambah Mobil Masuk</h4>
    <a href="{{ route('mobil.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form method="POST" action="{{ route('mobil.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Merek <span class="text-danger">*</span></label>
                    <select name="merek_id" class="form-select" required>
                        <option value="">-- Pilih Merek --</option>
                        @foreach ($mereks as $merek)
                            <option value="{{ $merek->id }}" @selected(old('merek_id') == $merek->id)>
                                {{ $merek->nama_merek }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tipe / Model <span class="text-danger">*</span></label>
                    <input type="text" name="tipe" class="form-control" placeholder="Contoh: Sigra R A/T"
                           value="{{ old('tipe') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kategori Bodi</label>
                    <select name="kategori_id" class="form-select">
                        <option value="">-- Pilih Kategori (Opsional) --</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" @selected(old('kategori_id') == $kategori->id)>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Tahun <span class="text-danger">*</span></label>
                    <input type="number" name="tahun" class="form-control" value="{{ old('tahun', date('Y')) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Warna <span class="text-danger">*</span></label>
                    <input type="text" name="warna" class="form-control" placeholder="Contoh: Hitam"
                           value="{{ old('warna') }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Nomor Polisi</label>
                    <input type="text" name="nopol" class="form-control" placeholder="Contoh: BG 1445 OD"
                           value="{{ old('nopol') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_masuk" class="form-control"
                           value="{{ old('tanggal_masuk', date('Y-m-d')) }}" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Transmisi</label>
                    <select name="transmisi" class="form-select">
                        <option value="">-- Pilih --</option>
                        <option value="Automatic" @selected(old('transmisi') == 'Automatic')>Automatic</option>
                        <option value="Manual" @selected(old('transmisi') == 'Manual')>Manual</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Bahan Bakar</label>
                    <select name="bahan_bakar" class="form-select">
                        <option value="">-- Pilih --</option>
                        <option value="Bensin" @selected(old('bahan_bakar') == 'Bensin')>Bensin</option>
                        <option value="Diesel" @selected(old('bahan_bakar') == 'Diesel')>Diesel</option>
                        <option value="Hybrid" @selected(old('bahan_bakar') == 'Hybrid')>Hybrid</option>
                        <option value="Listrik" @selected(old('bahan_bakar') == 'Listrik')>Listrik</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Kilometer (km)</label>
                    <input type="number" name="kilometer" class="form-control" value="{{ old('kilometer') }}" min="0">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Harga Jual (Rp)</label>
                    <input type="number" name="harga_jual" class="form-control" placeholder="Kosongkan jika belum ada"
                           value="{{ old('harga_jual') }}" min="0">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Status Awal <span class="text-danger">*</span></label>
                    <select name="status_id" class="form-select" required>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->id }}" @selected(old('status_id') == $status->id)>
                                {{ $status->nama_status }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Foto Mobil (Bisa pilih lebih dari satu, maks 2MB/foto)</label>
                    <input type="file" name="foto[]" class="form-control" accept="image/*" multiple>
                </div>

                <div class="col-12">
                    <label class="form-label">Deskripsi / Keterangan Tambahan</label>
                    <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi') }}</textarea>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Simpan Mobil Masuk</button>
            </div>
        </form>
    </div>
</div>
@endsection