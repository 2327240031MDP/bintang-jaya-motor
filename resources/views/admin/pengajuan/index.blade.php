@extends('layouts.admin')

@section('title', 'Data Minat & Penawaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Data Minat Beli &amp; Penawaran Jual</h4>
        <small class="text-muted">Rekap pengajuan pelanggan dari formulir katalog publik beserta status tindak lanjutnya.</small>
    </div>
</div>

{{-- Kartu Ringkasan --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="small text-muted">Total Pengajuan</div>
                <div class="fs-4 fw-bold">{{ $ringkasan['total'] }}</div>
                <small class="text-muted">Minat: {{ $ringkasan['minat_beli'] }} | Penawaran: {{ $ringkasan['penawaran_jual'] }}</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card shadow-sm border-0 border-start border-4 border-warning h-100">
            <div class="card-body">
                <div class="small text-muted">Status Baru</div>
                <div class="fs-4 fw-bold text-warning">{{ $ringkasan['baru'] }}</div>
                <small class="text-muted">Perlu ditindaklanjuti</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card shadow-sm border-0 border-start border-4 border-success h-100">
            <div class="card-body">
                <div class="small text-muted">Sudah Ditindaklanjuti</div>
                <div class="fs-4 fw-bold text-success">{{ $ringkasan['ditindaklanjuti'] }}</div>
                <small class="text-muted">Selesai dihubungi / diproses</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card shadow-sm border-0 border-start border-4 border-info h-100">
            <div class="card-body">
                <div class="small text-muted">Rasio Tindak Lanjut</div>
                <div class="fs-4 fw-bold text-info">
                    {{ $ringkasan['total'] > 0 ? round(($ringkasan['ditindaklanjuti'] / $ringkasan['total']) * 100) : 0 }}%
                </div>
                <small class="text-muted">Dari total pengajuan masuk</small>
            </div>
        </div>
    </div>
</div>

{{-- Filter & Pencarian --}}
<div class="card shadow-sm border-0 mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('pengajuan.index') }}" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="q" class="form-control"
                       placeholder="Cari nama, kontak, unit, atau pesan..." value="{{ request('q') }}">
            </div>
            <div class="col-md-3">
                <select name="jenis" class="form-select">
                    <option value="">Semua Jenis</option>
                    <option value="minat_beli" @selected(request('jenis') === 'minat_beli')>Minat Beli</option>
                    <option value="penawaran_jual" @selected(request('jenis') === 'penawaran_jual')>Penawaran Jual</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="baru" @selected(request('status') === 'baru')>Baru</option>
                    <option value="sudah_ditindaklanjuti" @selected(request('status') === 'sudah_ditindaklanjuti')>Sudah Ditindaklanjuti</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
                <a href="{{ route('pengajuan.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Data Pengajuan --}}
<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Pelanggan</th>
                    <th>Kendaraan</th>
                    <th>Status</th>
                    <th>Ditangani Oleh</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarPengajuan as $item)
                    <tr class="{{ $item->status === 'baru' ? 'table-warning' : '' }}">
                        <td class="small text-nowrap">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            @if ($item->jenis === 'minat_beli')
                                <span class="badge bg-primary">Minat Beli</span>
                            @else
                                <span class="badge bg-info text-dark">Penawaran Jual</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $item->nama }}</div>
                            <small class="text-muted">{{ $item->kontak }}</small>
                        </td>
                        <td>
                            @if ($item->jenis === 'minat_beli')
                                @if ($item->mobil)
                                    <a href="{{ route('mobil.show', $item->mobil) }}" class="text-decoration-none fw-semibold">
                                        {{ $item->mobil->merek->nama_merek }} {{ $item->mobil->tipe }} ({{ $item->mobil->tahun }})
                                    </a>
                                    <div class="small text-muted">Status unit: {{ $item->mobil->status->nama_status }}</div>
                                @else
                                    <span class="text-muted fst-italic">Unit sudah dihapus</span>
                                @endif
                            @else
                                <div class="fw-semibold">{{ $item->kendaraan_ditawarkan ?? '-' }}</div>
                                @if ($item->spesifikasi_opsional)
                                    <small class="text-muted">{{ \Illuminate\Support\Str::limit($item->spesifikasi_opsional, 45) }}</small>
                                @endif
                            @endif
                        </td>
                        <td>
                            @if ($item->status === 'baru')
                                <span class="badge bg-warning text-dark">Baru</span>
                            @else
                                <span class="badge bg-success">Sudah Ditindaklanjuti</span>
                            @endif
                        </td>
                        <td class="small">{{ $item->penanggungJawab->nama ?? '-' }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('pengajuan.show', $item) }}" class="btn btn-sm btn-outline-primary">Detail</a>

                            @if ($item->status === 'baru')
                                <form action="{{ route('pengajuan.updateStatus', $item) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="sudah_ditindaklanjuti">
                                    <button type="submit" class="btn btn-sm btn-success">Tandai Selesai</button>
                                </form>
                            @endif

                            @if (auth()->user()->isPemilik())
                                <form action="{{ route('pengajuan.destroy', $item) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data pengajuan dari {{ $item->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Belum ada data minat beli maupun penawaran jual pelanggan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($daftarPengajuan->hasPages())
        <div class="card-footer bg-white">
            {{ $daftarPengajuan->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection