@extends('layouts.admin')

@section('title', 'Edit Data Mobil Keluar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Edit Data Mobil Keluar</h4>
    <a href="{{ route('mobil-keluar.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="alert alert-light border mb-3">
            <strong>Kendaraan:</strong>
            {{ $mobilKeluar->mobil->merek->nama_merek }} {{ $mobilKeluar->mobil->tipe }}
            ({{ $mobilKeluar->mobil->tahun }}) - {{ $mobilKeluar->mobil->nopol ?? 'Tanpa Nopol' }}
        </div>

        <form method="POST" action="{{ route('mobil-keluar.update', $mobilKeluar) }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Tanggal Keluar <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_keluar" class="form-control"
                           value="{{ old('tanggal_keluar', $mobilKeluar->tanggal_keluar->format('Y-m-d')) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nama Pelanggan / Pembeli <span class="text-danger">*</span></label>
                    <input type="text" name="nama_pelanggan" class="form-control"
                           value="{{ old('nama_pelanggan', $mobilKeluar->pelanggan->nama) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                    <input type="text" name="no_hp" class="form-control"
                           value="{{ old('no_hp', $mobilKeluar->pelanggan->no_hp) }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Catatan Serah Terima (Non-Finansial)</label>
                    <textarea name="catatan" rows="2" class="form-control">{{ old('catatan', $mobilKeluar->catatan) }}</textarea>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection