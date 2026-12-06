@extends('layouts.public')

@section('title', 'Formulir Minat Beli - ' . $mobil->merek->nama_merek . ' ' . $mobil->tipe)

@section('content')
@php
    $fotoSampul = $mobil->fotoUtama ?? $mobil->foto->first();
@endphp

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            {{-- Breadcrumb --}}
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb small">
                    <li class="breadcrumb-item"><a href="{{ route('katalog.index') }}">Katalog Mobil</a></li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('katalog.show', $mobil) }}">
                            {{ $mobil->merek->nama_merek }} {{ $mobil->tipe }} ({{ $mobil->tahun }})
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Formulir Minat Beli</li>
                </ol>
            </nav>

            {{-- Kartu Ringkasan Kendaraan yang Dipilih --}}
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body d-flex align-items-center gap-3">
                    @if ($fotoSampul)
                        <img src="{{ asset('storage/' . $fotoSampul->path_foto) }}"
                             alt="{{ $mobil->tipe }}" class="rounded object-fit-cover flex-shrink-0"
                             style="width: 110px; height: 80px;">
                    @else
                        <div class="bg-secondary-subtle text-muted small d-flex align-items-center justify-content-center rounded flex-shrink-0"
                             style="width: 110px; height: 80px;">
                            No Foto
                        </div>
                    @endif
                    <div>
                        <div class="small text-muted">Kendaraan yang Anda minati:</div>
                        <h5 class="fw-bold mb-0">{{ $mobil->merek->nama_merek }} {{ $mobil->tipe }} ({{ $mobil->tahun }})</h5>
                        <div class="small text-muted mb-1">
                            Warna {{ $mobil->warna }}
                            @if ($mobil->transmisi) • {{ $mobil->transmisi }} @endif
                        </div>
                        <div class="fw-bold text-primary">
                            {{ $mobil->harga_jual ? 'Rp ' . number_format($mobil->harga_jual, 0, ',', '.') : 'Hubungi Showroom' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kartu Formulir Minat Beli --}}
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-1">Formulir Minat Beli</h4>
                    <p class="text-muted small mb-3">
                        Lengkapi data kontak Anda di bawah ini agar tim Showroom Bintang Jaya Motor dapat menindaklanjuti minat beli Anda melalui WhatsApp.
                    </p>

                    @if (! $infoJamLayanan['dalam_jam_layanan'])
                        <div class="alert alert-warning small">
                            {{ $infoJamLayanan['keterangan'] }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger small">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="formMinatBeli" method="POST" action="{{ route('formulir.minat.store', $mobil) }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold">Kendaraan Dipilih</label>
                                <input type="text" class="form-control bg-light"
                                       value="{{ $mobil->merek->nama_merek }} {{ $mobil->tipe }} ({{ $mobil->tahun }}) - {{ $mobil->warna }}"
                                       readonly>
                            </div>

                            <div class="col-md-6">
                                <label for="nama" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama" id="nama" class="form-control"
                                       placeholder="Masukkan nama Anda" value="{{ old('nama') }}" required autofocus>
                            </div>

                            <div class="col-md-6">
                                <label for="kontak" class="form-label fw-semibold">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                                <input type="text" name="kontak" id="kontak" class="form-control"
                                       placeholder="Contoh: 0812xxxxxxxx" value="{{ old('kontak') }}" required>
                            </div>

                            <div class="col-12">
                                <label for="pesan" class="form-label fw-semibold">Pesan Tambahan (Opsional)</label>
                                <textarea name="pesan" id="pesan" rows="3" class="form-control"
                                          placeholder="Contoh: Apakah unit masih tersedia? Saya ingin datang cek unit besok siang.">{{ old('pesan') }}</textarea>
                            </div>
                        </div>

                        <p class="small text-muted mt-3 mb-3">
                            <em>Pemberitahuan: Data yang Anda isikan akan disimpan dan digunakan oleh Showroom Bintang Jaya Motor untuk menindaklanjuti pengajuan minat beli ini.</em>
                        </p>

                        <div class="d-flex gap-2">
                            <button type="button" id="btnKonfirmasiMinat" class="btn btn-success fw-semibold">
                                Ajukan Minat Beli via WhatsApp
                            </button>
                            <a href="{{ route('katalog.show', $mobil) }}" class="btn btn-outline-secondary">
                                Kembali ke Detail Mobil
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Konfirmasi Minat Beli --}}
<div class="modal fade" id="modalKonfirmasiMinat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Konfirmasi Pengajuan Minat Beli</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small">
                <p class="mb-2">Pastikan data pengajuan Anda sudah benar sebelum disimpan dan diteruskan ke WhatsApp showroom:</p>
                <table class="table table-sm table-bordered mb-2">
                    <tr><th width="35%">Kendaraan</th><td>{{ $mobil->merek->nama_merek }} {{ $mobil->tipe }} ({{ $mobil->tahun }})</td></tr>
                    <tr><th>Nama</th><td id="konfNama"></td></tr>
                    <tr><th>Kontak</th><td id="konfKontak"></td></tr>
                    <tr><th>Pesan</th><td id="konfPesan"></td></tr>
                </table>
                @if (! $infoJamLayanan['dalam_jam_layanan'])
                    <div class="alert alert-warning py-2 mb-0">
                        {{ $infoJamLayanan['keterangan'] }}
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Periksa Lagi</button>
                <button type="button" id="btnKirimMinatFinal" class="btn btn-success fw-semibold">
                    Ya, Simpan & Lanjut ke WhatsApp
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const formMinat = document.getElementById('formMinatBeli');
    const btnKonfirmasi = document.getElementById('btnKonfirmasiMinat');
    const btnKirimFinal = document.getElementById('btnKirimMinatFinal');
    const modalKonfirmasi = new bootstrap.Modal(document.getElementById('modalKonfirmasiMinat'));

    btnKonfirmasi.addEventListener('click', function () {
        if (! formMinat.reportValidity()) {
            return;
        }
        document.getElementById('konfNama').textContent = document.getElementById('nama').value.trim();
        document.getElementById('konfKontak').textContent = document.getElementById('kontak').value.trim();
        const pesanVal = document.getElementById('pesan').value.trim();
        document.getElementById('konfPesan').textContent = pesanVal !== '' ? pesanVal : '-';
        modalKonfirmasi.show();
    });

    btnKirimFinal.addEventListener('click', function () {
        this.disabled = true;
        this.textContent = 'Memproses...';
        formMinat.submit();
    });
</script>
@endpush