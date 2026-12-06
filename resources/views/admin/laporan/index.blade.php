@extends('layouts.admin')

@section('title', 'Laporan Operasional Non-Finansial')

@push('styles')
<style>
    @media print {
        body {
            background: #fff !important;
            font-size: 12px;
        }
        main {
            width: 100% !important;
            max-width: 100% !important;
            flex: 0 0 100% !important;
        }
        .card {
            box-shadow: none !important;
            border: 1px solid #dee2e6 !important;
            break-inside: avoid;
        }
        .table {
            font-size: 11px;
        }
        .page-break {
            page-break-before: always;
        }
    }
</style>
@endpush

@section('content')
{{-- Header Layar (Tidak ikut tercetak) --}}
<div class="d-flex justify-content-between align-items-center mb-3 d-print-none">
    <div>
        <h4 class="mb-0">Laporan Operasional Non-Finansial</h4>
        <small class="text-muted">
            Khusus Pemilik — Periode {{ $laporan['periode']['mulai']->format('d M Y') }}
            s.d. {{ $laporan['periode']['selesai']->format('d M Y') }}
        </small>
    </div>
    <button type="button" onclick="window.print()" class="btn btn-dark">
        Cetak / Simpan PDF
    </button>
</div>

{{-- Kop Laporan (Hanya tampil saat dicetak) --}}
<div class="d-none d-print-block text-center border-bottom border-2 border-dark pb-3 mb-4">
    <h4 class="fw-bold mb-1">SHOWROOM BINTANG JAYA MOTOR</h4>
    <div class="small">Jl. Taman Siswa, 20 Ilir D. I, Kec. Ilir Timur I, Kota Palembang</div>
    <h5 class="fw-bold mt-3 mb-1">LAPORAN OPERASIONAL &amp; PEMASARAN (NON-FINANSIAL)</h5>
    <div class="small">
        Periode: {{ $laporan['periode']['mulai']->format('d M Y') }} s.d. {{ $laporan['periode']['selesai']->format('d M Y') }}
        | Dicetak: {{ now()->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
    </div>
</div>

{{-- Filter Periode (Tidak ikut tercetak) --}}
<div class="card shadow-sm border-0 mb-4 d-print-none">
    <div class="card-body">
        <form method="GET" action="{{ route('laporan.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="tanggal_mulai" class="form-label small fw-semibold mb-1">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control"
                       value="{{ request('tanggal_mulai', $laporan['periode']['mulai']->format('Y-m-d')) }}" required>
            </div>
            <div class="col-md-4">
                <label for="tanggal_selesai" class="form-label small fw-semibold mb-1">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control"
                       value="{{ request('tanggal_selesai', $laporan['periode']['selesai']->format('Y-m-d')) }}" required>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Tampilkan Laporan</button>
                <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary text-nowrap">Bulan Ini</a>
            </div>
        </form>
    </div>
</div>

{{-- 1. Posisi Stok Saat Ini (Snapshot Keseluruhan) --}}
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white fw-bold">1. Posisi Stok Inventaris Saat Ini (Keseluruhan)</div>
    <div class="card-body">
        <div class="row g-3 text-center">
            <div class="col-6 col-md-2">
                <div class="p-2 bg-light rounded border">
                    <div class="small text-muted">Total Stok Aktif</div>
                    <div class="fs-4 fw-bold">{{ $laporan['stok_saat_ini']['total_aktif'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="p-2 bg-light rounded border">
                    <div class="small text-muted">Baru Masuk</div>
                    <div class="fs-4 fw-bold text-secondary">{{ $laporan['stok_saat_ini']['baru_masuk'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="p-2 bg-light rounded border">
                    <div class="small text-muted">Dalam Servis</div>
                    <div class="fs-4 fw-bold text-warning">{{ $laporan['stok_saat_ini']['dalam_servis'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-2 bg-light rounded border">
                    <div class="small text-muted">Siap Dipasarkan</div>
                    <div class="fs-4 fw-bold text-success">{{ $laporan['stok_saat_ini']['siap_dipasarkan'] }}</div>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="p-2 bg-light rounded border">
                    <div class="small text-muted">Total Terjual (All-Time)</div>
                    <div class="fs-4 fw-bold text-primary">{{ $laporan['stok_saat_ini']['terjual'] }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 2. Kinerja Operasional & Efektivitas Pemasaran pada Periode Terpilih --}}
<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white fw-bold">2. Ringkasan Operasional &amp; Durasi Siklus (Periode Terpilih)</div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th width="65%">Jumlah Mobil Masuk</th>
                        <td class="text-end fw-bold">{{ $laporan['ringkasan_periode']['mobil_masuk'] }} unit</td>
                    </tr>
                    <tr>
                        <th>Jumlah Sesi Servis / Persiapan Selesai</th>
                        <td class="text-end fw-bold">{{ $laporan['ringkasan_periode']['servis_selesai'] }} sesi</td>
                    </tr>
                    <tr>
                        <th>Jumlah Mobil Keluar (Terjual)</th>
                        <td class="text-end fw-bold text-primary">{{ $laporan['ringkasan_periode']['mobil_terjual'] }} unit</td>
                    </tr>
                    <tr>
                        <th>Rata-rata Durasi Servis / Persiapan</th>
                        <td class="text-end fw-bold">{{ $laporan['ringkasan_periode']['rata_rata_durasi_servis'] }} hari</td>
                    </tr>
                    <tr>
                        <th>Rata-rata Waktu Masuk hingga Siap Dipasarkan</th>
                        <td class="text-end fw-bold">{{ $laporan['ringkasan_periode']['rata_rata_masuk_ke_siap'] }} hari</td>
                    </tr>
                    <tr>
                        <th>Rata-rata Lama Terjual (Sejak Siap Dipasarkan)</th>
                        <td class="text-end fw-bold">{{ $laporan['ringkasan_periode']['rata_rata_lama_terjual'] }} hari</td>
                    </tr>
                    <tr>
                        <th>Unit Aging Stock Aktif (&gt; {{ $laporan['aging']['batas_hari'] }} hari)</th>
                        <td class="text-end fw-bold {{ $laporan['aging']['total_aging'] > 0 ? 'text-danger' : 'text-success' }}">
                            {{ $laporan['aging']['total_aging'] }} unit
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white fw-bold">3. Efektivitas Pemasaran (Lead Pelanggan) Periode Terpilih</div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th width="60%">Total Pengajuan Masuk</th>
                        <td class="text-end fw-bold">{{ $laporan['pemasaran']['total'] }} pengajuan</td>
                    </tr>
                    <tr>
                        <th>Pengajuan Minat Beli</th>
                        <td class="text-end">{{ $laporan['pemasaran']['minat_beli'] }} pengajuan</td>
                    </tr>
                    <tr>
                        <th>Pengajuan Penawaran Jual Kendaraan</th>
                        <td class="text-end">{{ $laporan['pemasaran']['penawaran_jual'] }} pengajuan</td>
                    </tr>
                    <tr>
                        <th>Sudah Ditindaklanjuti / Belum (Baru)</th>
                        <td class="text-end">
                            <span class="text-success fw-semibold">{{ $laporan['pemasaran']['ditindaklanjuti'] }}</span> /
                            <span class="text-warning fw-semibold">{{ $laporan['pemasaran']['baru'] }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th>Rasio Tindak Lanjut</th>
                        <td class="text-end fw-bold text-info">{{ $laporan['pemasaran']['rasio_tindak_lanjut'] }}%</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- 4. Dukungan Keputusan Non-Finansial: Merek Terlaris & Unit Paling Diminati --}}
<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white fw-bold">4. Merek Terlaris (Periode Terpilih)</div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Merek</th>
                            <th class="text-end">Jumlah Terjual</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($laporan['merek_terlaris'] as $merek)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $merek['nama_merek'] }}</td>
                                <td class="text-end">{{ $merek['jumlah'] }} unit</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-3">Belum ada mobil terjual pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white fw-bold">5. Unit Paling Banyak Diminati (Periode Terpilih)</div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Kendaraan</th>
                            <th>Nopol</th>
                            <th class="text-end">Jumlah Minat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($laporan['pemasaran']['unit_terfavorit'] as $unit)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $unit['nama_unit'] }}</td>
                                <td>{{ $unit['nopol'] }}</td>
                                <td class="text-end">{{ $unit['jumlah_minat'] }}x</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">Belum ada pengajuan minat beli pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- 6. Daftar Unit Aging Stock Aktif --}}
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-bold">6. Daftar Peringatan Aging Stock Aktif (&gt; {{ $laporan['aging']['batas_hari'] }} Hari)</span>
        <span class="badge {{ $laporan['aging']['total_aging'] > 0 ? 'bg-danger' : 'bg-success' }}">
            {{ $laporan['aging']['total_aging'] }} Unit
        </span>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Kendaraan</th>
                    <th>Nopol</th>
                    <th>Tgl Siap Dipasarkan</th>
                    <th class="text-end">Usia Stok</th>
                    <th class="text-end">Kelebihan Batas</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($laporan['aging']['daftar_aging'] as $mobil)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $mobil->merek->nama_merek }} {{ $mobil->tipe }} ({{ $mobil->tahun }})</td>
                        <td>{{ $mobil->nopol ?? '-' }}</td>
                        <td>{{ $mobil->aging_tanggal_acuan->format('d/m/Y') }}</td>
                        <td class="text-end fw-bold text-danger">{{ $mobil->aging_lama_hari }} hari</td>
                        <td class="text-end text-danger">+{{ $mobil->aging_selisih_hari }} hari</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3">
                            Tidak ada unit yang melewati batas Aging Stock ({{ $laporan['aging']['batas_hari'] }} hari).
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- 7. Rincian Mobil Keluar (Terjual) pada Periode Terpilih --}}
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white fw-bold">
        7. Rincian Mobil Keluar / Terjual ({{ $laporan['daftar_mobil_keluar']->count() }} Unit)
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Tgl Keluar</th>
                    <th>Kendaraan</th>
                    <th>Nopol</th>
                    <th>Pembeli</th>
                    <th class="text-end">Lama Terjual</th>
                    <th>Dicatat Oleh</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($laporan['daftar_mobil_keluar'] as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->tanggal_keluar->format('d/m/Y') }}</td>
                        <td class="fw-semibold">
                            {{ $item->mobil->merek->nama_merek }} {{ $item->mobil->tipe }} ({{ $item->mobil->tahun }})
                        </td>
                        <td>{{ $item->mobil->nopol ?? '-' }}</td>
                        <td>{{ $item->pelanggan->nama }} ({{ $item->pelanggan->no_hp }})</td>
                        <td class="text-end">{{ $item->lama_terjual_hari }} hari</td>
                        <td>{{ $item->user->nama ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-3">
                            Tidak ada data mobil keluar pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- 8. Rincian Mobil Masuk pada Periode Terpilih --}}
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white fw-bold">
        8. Rincian Mobil Masuk ({{ $laporan['daftar_mobil_masuk']->count() }} Unit)
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Tgl Masuk</th>
                    <th>Kendaraan</th>
                    <th>Kategori</th>
                    <th>Warna</th>
                    <th>Nopol</th>
                    <th>Status Saat Ini</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($laporan['daftar_mobil_masuk'] as $mobil)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $mobil->tanggal_masuk->format('d/m/Y') }}</td>
                        <td class="fw-semibold">{{ $mobil->merek->nama_merek }} {{ $mobil->tipe }} ({{ $mobil->tahun }})</td>
                        <td>{{ $mobil->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ $mobil->warna }}</td>
                        <td>{{ $mobil->nopol ?? '-' }}</td>
                        <td>{{ $mobil->status->nama_status }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-3">
                            Tidak ada data mobil masuk pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- 9. Rekap Pengajuan Pemasaran pada Periode Terpilih --}}
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white fw-bold">
        9. Rekap Pengajuan Minat Beli &amp; Penawaran Jual ({{ $laporan['daftar_pengajuan']->count() }} Data)
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Pelanggan</th>
                    <th>Kendaraan</th>
                    <th>Status</th>
                    <th>Ditangani Oleh</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($laporan['daftar_pengajuan'] as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="text-nowrap">{{ $p->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $p->jenis === 'minat_beli' ? 'Minat Beli' : 'Penawaran Jual' }}</td>
                        <td>{{ $p->nama }} ({{ $p->kontak }})</td>
                        <td>
                            @if ($p->jenis === 'minat_beli')
                                {{ $p->mobil ? $p->mobil->merek->nama_merek . ' ' . $p->mobil->tipe . ' (' . $p->mobil->tahun . ')' : 'Unit dihapus' }}
                            @else
                                {{ $p->kendaraan_ditawarkan ?? '-' }}
                            @endif
                        </td>
                        <td>{{ $p->status === 'baru' ? 'Baru' : 'Sudah Ditindaklanjuti' }}</td>
                        <td>{{ $p->penanggungJawab->nama ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-3">
                            Tidak ada data pengajuan pemasaran pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Area Tanda Tangan (Hanya tampil saat dicetak) --}}
<div class="d-none d-print-block mt-5">
    <div class="row justify-content-end">
        <div class="col-4 text-center">
            <div>Palembang, {{ now()->timezone('Asia/Jakarta')->format('d M Y') }}</div>
            <div class="mb-5">Pemilik Showroom Bintang Jaya Motor,</div>
            <div class="fw-bold text-decoration-underline pt-3">{{ auth()->user()->nama }}</div>
        </div>
    </div>
</div>
@endsection