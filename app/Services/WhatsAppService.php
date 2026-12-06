<?php

namespace App\Services;

use App\Models\Mobil;
use App\Models\Pengaturan;
use Carbon\Carbon;

class WhatsAppService
{
    public function getPengaturan(): Pengaturan
    {
        return Pengaturan::first() ?? new Pengaturan([
            'batas_aging_stock_hari' => 30,
            'nomor_whatsapp' => '6281367999919',
            'jam_buka_wa' => '08:00:00',
            'jam_tutup_wa' => '17:00:00',
        ]);
    }

    public function cekJamLayanan(): array
    {
        $pengaturan = $this->getPengaturan();
        $sekarang = Carbon::now('Asia/Jakarta');

        $jamBuka = substr((string) $pengaturan->jam_buka_wa, 0, 5);
        $jamTutup = substr((string) $pengaturan->jam_tutup_wa, 0, 5);
        $waktuSekarang = $sekarang->format('H:i:s');

        // Operasional showroom: Senin - Sabtu sesuai jam layanan di tabel pengaturan
        $hariKerja = ! $sekarang->isSunday();
        $dalamRentangJam = $waktuSekarang >= $pengaturan->jam_buka_wa
            && $waktuSekarang <= $pengaturan->jam_tutup_wa;

        $dalamJamLayanan = $hariKerja && $dalamRentangJam;

        return [
            'dalam_jam_layanan' => $dalamJamLayanan,
            'jam_buka' => $jamBuka,
            'jam_tutup' => $jamTutup,
            'keterangan' => $dalamJamLayanan
                ? "Layanan WhatsApp aktif (Senin–Sabtu, {$jamBuka}–{$jamTutup} WIB)."
                : "Saat ini di luar jam layanan WhatsApp (Senin–Sabtu, {$jamBuka}–{$jamTutup} WIB). Anda tetap dapat mengirim pengajuan sekarang, dan pesan akan dibalas pada jam operasional berikutnya.",
        ];
    }

    public function formatNomor(string $nomor): string
    {
        $angka = preg_replace('/[^0-9]/', '', $nomor);

        if (str_starts_with($angka, '0')) {
            return '62' . substr($angka, 1);
        }

        return $angka;
    }

    public function buatPesanMinatBeli(Mobil $mobil, array $data): string
    {
        $harga = $mobil->harga_jual
            ? 'Rp ' . number_format($mobil->harga_jual, 0, ',', '.')
            : 'Hubungi Showroom';

        $baris = [
            'Halo Showroom Bintang Jaya Motor, saya berminat dengan mobil berikut:',
            '',
            '*Kendaraan:* ' . $mobil->merek->nama_merek . ' ' . $mobil->tipe . ' (' . $mobil->tahun . ')',
            '*Warna:* ' . $mobil->warna,
            '*Harga Katalog:* ' . $harga,
            '',
            '*Nama:* ' . $data['nama'],
            '*Kontak:* ' . $data['kontak'],
        ];

        if (! empty($data['pesan'])) {
            $baris[] = '*Pesan Tambahan:* ' . $data['pesan'];
        }

        return implode("\n", $baris);
    }

    public function buatPesanPenawaranJual(array $data): string
    {
        $baris = [
            'Halo Showroom Bintang Jaya Motor, saya ingin menawarkan kendaraan untuk dijual:',
            '',
            '*Nama:* ' . $data['nama'],
            '*Kontak:* ' . $data['kontak'],
            '*Kendaraan Ditawarkan:* ' . $data['kendaraan_ditawarkan'],
        ];

        if (! empty($data['spesifikasi_opsional'])) {
            $baris[] = '*Spesifikasi:* ' . $data['spesifikasi_opsional'];
        }

        if (! empty($data['pesan'])) {
            $baris[] = '*Pesan Tambahan:* ' . $data['pesan'];
        }

        return implode("\n", $baris);
    }

    public function buatTautan(string $pesan): string
    {
        $pengaturan = $this->getPengaturan();
        $nomor = $this->formatNomor($pengaturan->nomor_whatsapp);

        return 'https://wa.me/' . $nomor . '?text=' . rawurlencode($pesan);
    }
}