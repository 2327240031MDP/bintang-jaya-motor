@extends('layouts.admin')

@section('title', 'Detail Pengajuan Pelanggan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">
            Detail Pengajuan {{ $pengajuan->jenis === 'minat_beli' ? 'Minat Beli' : 'Penawaran Jual' }}
        </h4>
        <small class="text-muted">Dikirim pada {{ $pengajuan->created_at->format('d M Y, H:i') }} WIB</small>
    </div>
    <a href="{{ route('pengajuan.index') }}" class="btn btn-dark">Kembali</a>
</div>

<div class="row g-3">
    {{-- Kiri: Detail Data Pelanggan & Kendaraan --}}
    <div class="col-lg-7">
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-header bg-white fw-bold">Informasi Pengajuan</div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th width="35%">Jenis Pengajuan</th>
                        <td>
                            @if ($pengajuan->jenis === 'minat_beli')
                                <span class="badge bg-primary">Minat Beli</span>
                            @else
                                <span class="badge bg-info text-dark">Penawaran Jual Kendaraan</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Status Tindak Lanjut</th>
                        <td>
                            @if ($pengajuan->status === 'baru')
                                <span class="badge bg-warning text-dark">Baru</span>
                            @else
                                <span class="badge bg-success">Sudah Ditindaklanjuti</span>
                            @endif
                        </td>
                    </tr>
                    <tr><th>Nama Pelanggan</th><td class="fw-semibold">{{ $pengajuan->nama }}</td></tr>
                    <tr><th>Nomor HP / WhatsApp</th><td>{{ $pengajuan->kontak }}</td></tr>
                    <tr><th>Ditangani Oleh</th><td>{{ $pengajuan->penanggungJawab->nama ?? '-' }}</td></tr>
                    <tr><th>Terakhir Diperbarui</th><td>{{ $pengajuan->updated_at->format('d M Y, H:i') }} WIB</td></tr>
                </table>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">Detail Kendaraan &amp; Pesan</div>
            <div class="card-body">
                @if ($pengajuan->jenis === 'minat_beli')
                    <div class="mb-3">
                        <div class="small text-muted mb-1">Unit Kendaraan yang Diminati:</div>
                        @if ($pengajuan->mobil)
                            <div class="p-3 bg-light border rounded d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold">
                                        {{ $pengajuan->mobil->merek->nama_merek }} {{ $pengajuan->mobil->tipe }} ({{ $pengajuan->mobil->tahun }})
                                    </div>
                                    <div class="small text-muted">
                                        Nopol: {{ $pengajuan->mobil->nopol ?? '-' }} • Warna: {{ $pengajuan->mobil->warna }} •
                                        Status: <strong>{{ $pengajuan->mobil->status->nama_status }}</strong>
                                    </div>
                                </div>
                                <a href="{{ route('mobil.show', $pengajuan->mobil) }}" class="btn btn-sm btn-outline-primary">
                                    Lihat Unit
                                </a>
                            </div>
                        @else
                            <div class="text-muted fst-italic">Unit kendaraan terkait sudah dihapus dari inventaris.</div>
                        @endif
                    </div>
                @else
                    <div class="mb-3">
                        <div class="small text-muted">Kendaraan yang Ditawarkan Pelanggan:</div>
                        <div class="fw-bold fs-5">{{ $pengajuan->kendaraan_ditawarkan ?? '-' }}</div>
                    </div>
                    <div class="mb-3">
                        <div class="small text-muted">Spesifikasi Singkat (Opsional):</div>
                        <div class="p-2 bg-light border rounded small">
                            {{ $pengajuan->spesifikasi_opsional ?: 'Tidak diisi oleh pelanggan.' }}
                        </div>
                    </div>
                @endif

                <div>
                    <div class="small text-muted">Pesan Tambahan Pelanggan:</div>
                    <div class="p-3 bg-light border rounded small">
                        {{ $pengajuan->pesan ?: 'Tidak ada pesan tambahan.' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kanan: Aksi Tindak Lanjut --}}
    <div class="col-lg-5">
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-header bg-white fw-bold">Tindak Lanjut</div>
            <div class="card-body">
                @if ($waBalasUrl)
                    <a href="{{ $waBalasUrl }}" target="_blank" rel="noopener"
                       class="btn btn-success w-100 fw-semibold mb-3">
                        Hubungi Pelanggan via WhatsApp
                    </a>
                @endif

                <form action="{{ route('pengajuan.updateStatus', $pengajuan) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label for="status" class="form-label small fw-semibold">Ubah Status Tindak Lanjut</label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="baru" @selected($pengajuan->status === 'baru')>Baru</option>
                            <option value="sudah_ditindaklanjuti" @selected($pengajuan->status === 'sudah_ditindaklanjuti')>
                                Sudah Ditindaklanjuti
                            </option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Status</button>
                </form>

                @if ($pengajuan->jenis === 'penawaran_jual')
                    <hr>
                    <p class="small text-muted mb-2">
                        Jika kendaraan yang ditawarkan telah disepakati dan diterima oleh showroom:
                    </p>
                    <a href="{{ route('mobil.create') }}" class="btn btn-outline-dark btn-sm w-100">
                        + Catat ke Mobil Masuk
                    </a>
                @endif
            </div>
        </div>

        @if (auth()->user()->isPemilik())
            <div class="card shadow-sm border-0 border-start border-4 border-danger">
                <div class="card-body">
                    <h6 class="fw-bold text-danger mb-2">Area Khusus Pemilik</h6>
                    <p class="small text-muted mb-3">
                        Menghapus data pengajuan ini bersifat permanen dan akan memengaruhi rekap pengajuan pada laporan.
                    </p>
                    <form action="{{ route('pengajuan.destroy', $pengajuan) }}" method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus data pengajuan ini secara permanen?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                            Hapus Data Pengajuan
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection