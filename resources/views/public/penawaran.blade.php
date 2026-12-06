@extends('layouts.public')

@section('title', 'Tawarkan Kendaraan Anda')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb small">
                    <li class="breadcrumb-item"><a href="{{ route('katalog.index') }}">Katalog Mobil</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Form Penawaran Jual Kendaraan</li>
                </ol>
            </nav>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-1">Formulir Penawaran Jual Kendaraan</h4>
                    <p class="text-muted small mb-3">
                        Ingin menjual mobil Anda ke Showroom Bintang Jaya Motor? Isi data singkat di bawah ini (tidak perlu mengunggah foto atau mengisi alamat; dokumentasi foto dapat dikirim langsung melalui WhatsApp).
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

                    <form id="formPenawaran" method="POST" action="{{ route('formulir.penawaran.store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nama" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama" id="nama" class="form-control"
                                       placeholder="Masukkan nama Anda" value="{{ old('nama') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="kontak" class="form-label fw-semibold">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                                <input type="text" name="kontak" id="kontak" class="form-control"
                                       placeholder="Contoh: 0812xxxxxxxx" value="{{ old('kontak') }}" required>
                            </div>
                            <div class="col-12">
                                <label for="kendaraan_ditawarkan" class="form-label fw-semibold">Kendaraan yang Ditawarkan <span class="text-danger">*</span></label>
                                <input type="text" name="kendaraan_ditawarkan" id="kendaraan_ditawarkan" class="form-control"
                                       placeholder="Contoh: Toyota Avanza G 2019 Hitam" value="{{ old('kendaraan_ditawarkan') }}" required>
                            </div>
                            <div class="col-12">
                                <label for="spesifikasi_opsional" class="form-label fw-semibold">Spesifikasi Singkat (Opsional)</label>
                                <textarea name="spesifikasi_opsional" id="spesifikasi_opsional" rows="2" class="form-control"
                                          placeholder="Contoh: Transmisi matic, pajak hidup, km sekitar 65.000 (isi sebatas yang Anda ketahui)">{{ old('spesifikasi_opsional') }}</textarea>
                            </div>
                            <div class="col-12">
                                <label for="pesan" class="form-label fw-semibold">Pesan Tambahan (Opsional)</label>
                                <textarea name="pesan" id="pesan" rows="3" class="form-control"
                                          placeholder="Contoh: Lokasi kendaraan di Palembang, bisa dicek akhir pekan.">{{ old('pesan') }}</textarea>
                            </div>
                        </div>

                        <p class="small text-muted mt-3 mb-3">
                            <em>Pemberitahuan: Data yang Anda isikan akan disimpan dan digunakan oleh Showroom Bintang Jaya Motor untuk menindaklanjuti penawaran kendaraan ini.</em>
                        </p>

                        <div class="d-flex gap-2">
                            <button type="button" id="btnKonfirmasiPenawaran" class="btn btn-success fw-semibold">
                                Ajukan Penawaran via WhatsApp
                            </button>
                            <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Konfirmasi Penawaran --}}
<div class="modal fade" id="modalKonfirmasiPenawaran" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Konfirmasi Penawaran Kendaraan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small">
                <p class="mb-2">Pastikan data penawaran Anda sudah sesuai sebelum disimpan dan diteruskan ke WhatsApp showroom:</p>
                <table class="table table-sm table-bordered mb-2">
                    <tr><th width="35%">Nama</th><td id="konfNama"></td></tr>
                    <tr><th>Kontak</th><td id="konfKontak"></td></tr>
                    <tr><th>Kendaraan</th><td id="konfKendaraan"></td></tr>
                    <tr><th>Spesifikasi</th><td id="konfSpek"></td></tr>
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
                <button type="button" id="btnKirimPenawaranFinal" class="btn btn-success fw-semibold">
                    Ya, Simpan & Lanjut ke WhatsApp
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const formPenawaran = document.getElementById('formPenawaran');
    const btnKonfirmasi = document.getElementById('btnKonfirmasiPenawaran');
    const btnKirimFinal = document.getElementById('btnKirimPenawaranFinal');
    const modalKonfirmasi = new bootstrap.Modal(document.getElementById('modalKonfirmasiPenawaran'));

    btnKonfirmasi.addEventListener('click', function () {
        if (! formPenawaran.reportValidity()) {
            return;
        }
        document.getElementById('konfNama').textContent = document.getElementById('nama').value.trim();
        document.getElementById('konfKontak').textContent = document.getElementById('kontak').value.trim();
        document.getElementById('konfKendaraan').textContent = document.getElementById('kendaraan_ditawarkan').value.trim();
        const spek = document.getElementById('spesifikasi_opsional').value.trim();
        const pesan = document.getElementById('pesan').value.trim();
        document.getElementById('konfSpek').textContent = spek !== '' ? spek : '-';
        document.getElementById('konfPesan').textContent = pesan !== '' ? pesan : '-';
        modalKonfirmasi.show();
    });

    btnKirimFinal.addEventListener('click', function () {
        this.disabled = true;
        this.textContent = 'Memproses...';
        formPenawaran.submit();
    });
</script>
@endpush