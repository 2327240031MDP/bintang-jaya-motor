@extends('layouts.admin')

@section('title', 'Detail Servis / Persiapan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">
            Servis / Persiapan: {{ $persiapan->mobil->merek->nama_merek }} {{ $persiapan->mobil->tipe }}
        </h4>
        <small class="text-muted">Nopol: {{ $persiapan->mobil->nopol ?? '-' }} | Status Mobil: {{ $persiapan->mobil->status->nama_status }}</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('mobil.show', $persiapan->mobil) }}" class="btn btn-outline-primary">Lihat Detail Mobil</a>
        <a href="{{ route('persiapan.index') }}" class="btn btn-dark">Kembali</a>
    </div>
</div>

<div class="row g-3">
    {{-- Kiri: Daftar Detail Tindakan --}}
    <div class="col-lg-7">
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold">Rincian Tindakan Servis / Perapian</span>
                @if ($adaBiaya)
                    <span class="badge bg-primary-subtle text-primary">
                        Est. Total: Rp {{ number_format($totalBiaya, 0, ',', '.') }}
                    </span>
                @endif
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-3">
                        <thead class="table-light">
                            <tr>
                                <th>Jenis Tindakan</th>
                                <th>Keterangan</th>
                                <th class="text-end">Biaya (Rp)</th>
                                @if (auth()->user()->isPemilik())
                                    <th class="text-end">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($persiapan->detail as $detail)
                                <tr>
                                    <td class="fw-semibold">{{ $detail->jenis_tindakan }}</td>
                                    <td>{{ $detail->keterangan ?? '-' }}</td>
                                    <td class="text-end text-nowrap">
                                        {{ ! is_null($detail->biaya) ? 'Rp ' . number_format($detail->biaya, 0, ',', '.') : '-' }}
                                    </td>
                                    @if (auth()->user()->isPemilik())
                                        <td class="text-end">
                                            <form action="{{ route('persiapan.detail.destroy', [$persiapan, $detail]) }}"
                                                  method="POST" onsubmit="return confirm('Hapus item tindakan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger py-0">Hapus</button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->isPemilik() ? 4 : 3 }}" class="text-center text-muted small py-3">
                                        Belum ada rincian tindakan yang dicatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if ($persiapan->detail->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="2" class="text-end">Total Estimasi Biaya Sesi Ini</th>
                                    <th class="text-end text-primary text-nowrap">
                                        {{ $adaBiaya ? 'Rp ' . number_format($totalBiaya, 0, ',', '.') : '-' }}
                                    </th>
                                    @if (auth()->user()->isPemilik())
                                        <th></th>
                                    @endif
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>

                <form action="{{ route('persiapan.detail.store', $persiapan) }}" method="POST" class="row g-2">
                    @csrf
                    <div class="col-md-4">
                        <input type="text" name="jenis_tindakan" class="form-control form-control-sm"
                               placeholder="Jenis tindakan (mis: Salon Interior)" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="keterangan" class="form-control form-control-sm"
                               placeholder="Keterangan (opsional)">
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="biaya" class="form-control form-control-sm" min="0" step="1000"
                               placeholder="Biaya Rp (opsional)">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-sm btn-primary w-100">Tambah</button>
                    </div>
                </form>

                <div class="form-text mt-2">
                    <i class="bi bi-info-circle me-1"></i>
                    Kolom biaya bersifat opsional sebagai catatan referensi operasional servis dan tidak memengaruhi Laporan Operasional Non-Finansial.
                </div>
            </div>
        </div>
    </div>

    {{-- Kanan: Info Sesi & Tombol Selesaikan --}}
    <div class="col-lg-5">
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-header bg-white fw-bold">Informasi Sesi Persiapan</div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th width="40%">Status Persiapan</th>
                        <td>
                            @if ($persiapan->status_persiapan === 'selesai')
                                <span class="badge bg-success">Selesai</span>
                            @else
                                <span class="badge bg-warning text-dark">Sedang Berjalan</span>
                            @endif
                        </td>
                    </tr>
                    <tr><th>Tanggal Mulai</th><td>{{ $persiapan->tanggal_mulai->format('d M Y') }}</td></tr>
                    <tr><th>Tanggal Selesai</th><td>{{ $persiapan->tanggal_selesai ? $persiapan->tanggal_selesai->format('d M Y') : '-' }}</td></tr>
                    <tr><th>Dicatat Oleh</th><td>{{ $persiapan->user->nama ?? '-' }}</td></tr>
                    <tr><th>Catatan</th><td>{{ $persiapan->catatan ?? '-' }}</td></tr>
                </table>
            </div>
        </div>

        @if ($persiapan->status_persiapan === 'berjalan')
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold">Selesaikan Servis / Persiapan</div>
                <div class="card-body">
                    <form action="{{ route('persiapan.selesai', $persiapan) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-2">
                            <label class="form-label small">Tanggal Selesai <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_selesai" class="form-control form-control-sm"
                                   value="{{ old('tanggal_selesai', date('Y-m-d')) }}" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Catatan Akhir (Opsional)</label>
                            <textarea name="catatan" rows="2" class="form-control form-control-sm">{{ old('catatan', $persiapan->catatan) }}</textarea>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="ubah_siap_dipasarkan"
                                   value="1" id="ubahSiap" checked>
                            <label class="form-check-label small" for="ubahSiap">
                                Otomatis ubah status mobil menjadi <strong>Siap Dipasarkan</strong>
                            </label>
                        </div>
                        <button type="submit" class="btn btn-sm btn-success w-100 fw-semibold">
                            Tandai Selesai
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection