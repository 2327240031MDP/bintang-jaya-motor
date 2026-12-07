@extends('layouts.admin')

@section('title', 'Catat Servis / Persiapan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Catat Servis / Persiapan Mobil</h4>
    <a href="{{ route('persiapan.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form method="POST" action="{{ route('persiapan.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Pilih Kendaraan <span class="text-danger">*</span></label>
                    <select name="mobil_id" class="form-select" required>
                        <option value="">-- Pilih Mobil --</option>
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
                    <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_mulai" class="form-control"
                           value="{{ old('tanggal_mulai', date('Y-m-d')) }}" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Catatan Umum Persiapan</label>
                    <textarea name="catatan" rows="2" class="form-control"
                              placeholder="Contoh: Masuk bengkel rekanan untuk cek mesin & perapian bodi">{{ old('catatan') }}</textarea>
                </div>

                <hr class="my-2">
                <div class="col-12">
                    <div class="fw-semibold small text-muted">Tindakan Awal (Opsional — bisa ditambah lagi di halaman kelola)</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jenis Tindakan</label>
                    <input type="text" name="jenis_tindakan_awal" class="form-control"
                           placeholder="Contoh: Ganti Oli / Poles Bodi"
                           value="{{ old('jenis_tindakan_awal') }}">
                </div>
                <div class="col-md-5">
                    <label class="form-label">Keterangan Tindakan</label>
                    <input type="text" name="keterangan_awal" class="form-control"
                           placeholder="Keterangan singkat tindakan (opsional)"
                           value="{{ old('keterangan_awal') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Biaya (Rp) <span class="text-muted small">(Opsional)</span></label>
                    <input type="number" name="biaya_awal" class="form-control" min="0" step="1000"
                           placeholder="Contoh: 350000"
                           value="{{ old('biaya_awal') }}">
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Simpan &amp; Mulai Persiapan</button>
            </div>
        </form>
    </div>
</div>
@endsection