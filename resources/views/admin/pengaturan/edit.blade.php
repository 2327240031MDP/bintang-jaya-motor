@extends('layouts.admin')

@section('title', 'Pengaturan Sistem')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Pengaturan Sistem</h4>
        <small class="text-muted">Khusus Pemilik — Mengatur parameter Aging Stock dan layanan WhatsApp showroom.</small>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <form method="POST" action="{{ route('pengaturan.update') }}">
                    @csrf
                    @method('PUT')

                    <h6 class="fw-bold mb-3">1. Parameter Peringatan Dini (Aging Stock)</h6>
                    <div class="mb-4">
                        <label for="batas_aging_stock_hari" class="form-label fw-semibold">
                            Batas Waktu Siap Dipasarkan (Hari) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group" style="max-width: 240px;">
                            <input type="number" name="batas_aging_stock_hari" id="batas_aging_stock_hari"
                                   class="form-control" min="1" max="3650"
                                   value="{{ old('batas_aging_stock_hari', $pengaturan->batas_aging_stock_hari) }}" required>
                            <span class="input-group-text">hari</span>
                        </div>
                        <div class="form-text">
                            Kendaraan berstatus <strong>Siap Dipasarkan</strong> yang melebihi jumlah hari ini akan memunculkan peringatan Aging Stock secara otomatis.
                        </div>
                    </div>

                    <hr>
                    <h6 class="fw-bold mb-3">2. Konfigurasi WhatsApp Showroom</h6>

                    <div class="mb-3">
                        <label for="nomor_whatsapp" class="form-label fw-semibold">
                            Nomor WhatsApp Tujuan <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="nomor_whatsapp" id="nomor_whatsapp" class="form-control"
                               placeholder="Contoh: 6281367999919 atau 081367999919"
                               value="{{ old('nomor_whatsapp', $pengaturan->nomor_whatsapp) }}" required>
                        <div class="form-text">
                            Nomor yang diawali <code>08...</code> akan otomatis diformat menjadi <code>628...</code> untuk tautan WhatsApp.
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="jam_buka_wa" class="form-label fw-semibold">
                                Jam Buka Layanan (WIB) <span class="text-danger">*</span>
                            </label>
                            <input type="time" name="jam_buka_wa" id="jam_buka_wa" class="form-control"
                                   value="{{ old('jam_buka_wa', substr((string) $pengaturan->jam_buka_wa, 0, 5)) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="jam_tutup_wa" class="form-label fw-semibold">
                                Jam Tutup Layanan (WIB) <span class="text-danger">*</span>
                            </label>
                            <input type="time" name="jam_tutup_wa" id="jam_tutup_wa" class="form-control"
                                   value="{{ old('jam_tutup_wa', substr((string) $pengaturan->jam_tutup_wa, 0, 5)) }}" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary fw-semibold">Simpan Pengaturan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">Status Konfigurasi Saat Ini</div>
            <div class="card-body small">
                <table class="table table-sm table-borderless mb-3">
                    <tr>
                        <th width="45%">Batas Aging Stock</th>
                        <td><strong>{{ $pengaturan->batas_aging_stock_hari }} hari</strong></td>
                    </tr>
                    <tr>
                        <th>Nomor WhatsApp</th>
                        <td><code>{{ $pengaturan->nomor_whatsapp }}</code></td>
                    </tr>
                    <tr>
                        <th>Jam Layanan WA</th>
                        <td>{{ substr((string) $pengaturan->jam_buka_wa, 0, 5) }} – {{ substr((string) $pengaturan->jam_tutup_wa, 0, 5) }} WIB (Senin–Sabtu)</td>
                    </tr>
                    <tr>
                        <th>Status Saat Ini</th>
                        <td>
                            @if ($infoJamLayanan['dalam_jam_layanan'])
                                <span class="badge bg-success">Dalam Jam Layanan</span>
                            @else
                                <span class="badge bg-warning text-dark">Di Luar Jam Layanan</span>
                            @endif
                        </td>
                    </tr>
                </table>
                <div class="alert alert-light border mb-0">
                    {{ $infoJamLayanan['keterangan'] }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection