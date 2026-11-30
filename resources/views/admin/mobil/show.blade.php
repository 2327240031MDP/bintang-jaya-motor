@extends('layouts.admin')

@section('title', 'Detail & Histori Mobil')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">{{ $mobil->merek->nama_merek }} {{ $mobil->tipe }} ({{ $mobil->tahun }})</h4>
        <small class="text-muted">Nopol: {{ $mobil->nopol ?? 'Belum dicatat' }}</small>
    </div>
    <div class="d-flex gap-2">
        @if ($mobil->status->kode !== 'terjual')
            <a href="{{ route('persiapan.create', ['mobil_id' => $mobil->id]) }}" class="btn btn-outline-warning text-dark">
                + Servis
            </a>
            <a href="{{ route('mobil-keluar.create', ['mobil_id' => $mobil->id]) }}" class="btn btn-outline-success">
                Catat Terjual
            </a>
        @endif
        <a href="{{ route('mobil.edit', $mobil) }}" class="btn btn-outline-secondary">Edit Data</a>
        <a href="{{ route('mobil.index') }}" class="btn btn-dark">Kembali</a>
    </div>
</div>

<div class="row g-3">
    {{-- Kiri: Info & Foto --}}
    <div class="col-lg-7">
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-header bg-white fw-bold">Informasi Kendaraan</div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><th width="35%">Status Saat Ini</th><td><span class="badge bg-info text-dark">{{ $mobil->status->nama_status }}</span></td></tr>
                    <tr><th>Kategori</th><td>{{ $mobil->kategori->nama_kategori ?? '-' }}</td></tr>
                    <tr><th>Warna</th><td>{{ $mobil->warna }}</td></tr>
                    <tr><th>Transmisi / BBM</th><td>{{ $mobil->transmisi ?? '-' }} / {{ $mobil->bahan_bakar ?? '-' }}</td></tr>
                    <tr><th>Kilometer</th><td>{{ $mobil->kilometer ? number_format($mobil->kilometer, 0, ',', '.') . ' km' : '-' }}</td></tr>
                    <tr><th>Harga Jual</th><td class="fw-bold">{{ $mobil->harga_jual ? 'Rp ' . number_format($mobil->harga_jual, 0, ',', '.') : 'Belum ditentukan' }}</td></tr>
                    <tr><th>Tanggal Masuk</th><td>{{ $mobil->tanggal_masuk->format('d M Y') }}</td></tr>
                    <tr><th>Tgl Siap Dipasarkan</th><td>{{ $mobil->tanggal_siap_dipasarkan ? $mobil->tanggal_siap_dipasarkan->format('d M Y') : '-' }}</td></tr>
                    <tr><th>Deskripsi</th><td>{{ $mobil->deskripsi ?? '-' }}</td></tr>
                </table>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">Galeri Foto Mobil</div>
            <div class="card-body">
                <div class="row g-2 mb-3">
                    @forelse ($mobil->foto as $foto)
                        <div class="col-6 col-md-4">
                            <div class="border rounded p-1 text-center">
                                <img src="{{ asset('storage/' . $foto->path_foto) }}" class="img-fluid rounded mb-2"
                                     style="height: 110px; width: 100%; object-fit: cover;">
                                <div class="d-flex justify-content-center gap-1">
                                    @if ($foto->is_utama)
                                        <span class="badge bg-success align-self-center">Foto Utama</span>
                                    @else
                                        <form action="{{ route('mobil.foto.utama', [$mobil, $foto]) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-xs btn-outline-success btn-sm py-0">Jadikan Utama</button>
                                        </form>
                                    @endif

                                    @if (auth()->user()->isPemilik())
                                        <form action="{{ route('mobil.foto.destroy', [$mobil, $foto]) }}" method="POST"
                                              onsubmit="return confirm('Hapus foto ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger py-0">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Belum ada foto untuk kendaraan ini.</p>
                    @endforelse
                </div>

                <form action="{{ route('mobil.foto.store', $mobil) }}" method="POST" enctype="multipart/form-data" class="d-flex gap-2">
                    @csrf
                    <input type="file" name="foto[]" class="form-control form-control-sm" accept="image/*" multiple required>
                    <button type="submit" class="btn btn-sm btn-primary text-nowrap">Unggah Foto</button>
                </form>
            </div>
        </div>
        <div class="card shadow-sm border-0 mt-3">
            <div class="card-header bg-white fw-bold">Riwayat Servis / Persiapan</div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse ($mobil->persiapan as $p)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold">
                                    {{ $p->tanggal_mulai->format('d/m/Y') }}
                                    — {{ $p->tanggal_selesai ? $p->tanggal_selesai->format('d/m/Y') : 'Sekarang' }}
                                    <span class="badge {{ $p->status_persiapan === 'selesai' ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ ucfirst($p->status_persiapan) }}
                                    </span>
                                </div>
                                <small class="text-muted">
                                    {{ $p->detail->pluck('jenis_tindakan')->join(', ') ?: ($p->catatan ?? 'Belum ada rincian tindakan') }}
                                </small>
                            </div>
                            <a href="{{ route('persiapan.show', $p) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                        </li>
                    @empty
                        <li class="list-group-item text-muted small">Belum ada riwayat servis/persiapan.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        @if ($mobil->mobilKeluar)
            <div class="card shadow-sm border-0 mt-3 border-start border-4 border-primary">
                <div class="card-header bg-white fw-bold">Informasi Mobil Keluar (Terjual)</div>
                <div class="card-body">
                    <table class="table table-sm table-borderless mb-0">
                        <tr><th width="35%">Tanggal Keluar</th><td>{{ $mobil->mobilKeluar->tanggal_keluar->format('d M Y') }}</td></tr>
                        <tr><th>Pembeli</th><td>{{ $mobil->mobilKeluar->pelanggan->nama }} ({{ $mobil->mobilKeluar->pelanggan->no_hp }})</td></tr>
                        <tr><th>Catatan</th><td>{{ $mobil->mobilKeluar->catatan ?? '-' }}</td></tr>
                    </table>
                </div>
            </div>
        @endif
    </div>

    {{-- Kanan: Ubah Status & Histori --}}
    <div class="col-lg-5">
        @if ($mobil->status->kode !== 'terjual')
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white fw-bold">Kelola Status Mobil</div>
                <div class="card-body">
                    <form action="{{ route('mobil.updateStatus', $mobil) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-2">
                            <label class="form-label small">Ubah ke Status</label>
                            <select name="status_id" class="form-select form-select-sm" required>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->id }}" @selected($mobil->status_id == $status->id)>
                                        {{ $status->nama_status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Keterangan (Opsional)</label>
                            <input type="text" name="keterangan" class="form-control form-control-sm"
                                   placeholder="Contoh: Selesai poles bodi, siap dipajang">
                        </div>
                        <button type="submit" class="btn btn-sm btn-warning w-100 fw-semibold">Perbarui Status</button>
                    </form>
                </div>
            </div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">Histori Status Kendaraan</div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse ($mobil->riwayatStatus as $riwayat)
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <span class="fw-semibold">{{ $riwayat->status->nama_status }}</span>
                                <small class="text-muted">{{ $riwayat->tanggal->format('d/m/Y H:i') }}</small>
                            </div>
                            <div class="small text-muted">{{ $riwayat->keterangan }}</div>
                            <div class="small text-secondary">Oleh: {{ $riwayat->user->nama ?? 'Sistem' }}</div>
                        </li>
                    @empty
                        <li class="list-group-item text-muted small">Belum ada histori.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection