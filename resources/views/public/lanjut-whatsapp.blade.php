@extends('layouts.public')

@section('title', 'Lanjut ke WhatsApp Showroom')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    @if ($data['tersimpan'])
                        <div class="alert alert-success">
                            <strong>Pengajuan {{ $data['jenis'] }} berhasil dicatat!</strong><br>
                            Data Anda telah tersimpan pada sistem Showroom Bintang Jaya Motor. Klik tombol di bawah ini untuk melanjutkan komunikasi melalui WhatsApp.
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <strong>Terjadi kendala saat menyimpan data ke sistem.</strong><br>
                            Jangan khawatir, Anda tetap dapat menghubungi Showroom Bintang Jaya Motor secara langsung melalui tautan WhatsApp di bawah ini.
                        </div>
                    @endif

                    @if (! $infoJamLayanan['dalam_jam_layanan'])
                        <div class="alert alert-info small">
                            {{ $infoJamLayanan['keterangan'] }}
                        </div>
                    @endif

                    <div class="mb-3">
                        <div class="small text-muted fw-semibold mb-1">Pratinjau Pesan WhatsApp:</div>
                        <pre class="bg-light border rounded p-3 small mb-0" style="white-space: pre-wrap; font-family: inherit;">{{ $data['pesan_wa'] }}</pre>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="{{ $data['wa_url'] }}" target="_blank" rel="noopener"
                           class="btn btn-success btn-lg fw-semibold">
                            Buka WhatsApp Showroom Sekarang
                        </a>
                        <a href="{{ $data['kembali_url'] }}" class="btn btn-outline-secondary">
                            Kembali ke Halaman Sebelumnya
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection