@extends('layouts.admin')

@section('title', 'Catat Mobil Keluar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Catat Mobil Keluar (Terjual)</h4>
    <a href="{{ route('mobil-keluar.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form method="POST" action="{{ route('mobil-keluar.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Pilih Kendaraan <span class="text-danger">*</span></label>
                    <select name="mobil_id" class="form-select" required>
                        <option value="">-- Pilih Mobil yang Terjual --</option>
                        @foreach ($daftarMobil as $mobil)
                            <option value="{{ $mobil->id }}"
                                @selected(old('mobil_id', $selectedMobilId) == $mobil->id)>
                                {{ $mobil->merek->nama_merek }} {{ $mobil->tipe }} ({{ $mobil->tahun }})
                                - {{ $mobil->nopol ?? 'Tanpa Nopol' }} [{{ $mobil->status->nama_status }}]
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Keluar <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_keluar" class="form-control"
                           value="{{ old('tanggal_keluar', date('Y-m-d')) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nama Pelanggan / Pembeli <span class="text-danger">*</span></label>
                    <input type="text" name="nama_pelanggan" class="form-control"
                           placeholder="Nama lengkap pembeli" value="{{ old('nama_pelanggan') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                    <input type="text" name="no_hp" class="form-control"
                           placeholder="Contoh: 0812xxxxxxxx" value="{{ old('no_hp') }}" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Catatan Serah Terima (Non-Finansial)</label>
                    <textarea name="catatan" rows="2" class="form-control"
                              placeholder="Contoh: STNK, BPKB, dan kunci cadangan telah diserahkan">{{ old('catatan') }}</textarea>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Simpan Mobil Keluar</button>
            </div>
        </form>
    </div>
</div>
@endsection