<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\PengajuanPemasaran;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class FormulirController extends Controller
{
    public function __construct(private WhatsAppService $whatsAppService)
    {
    }

    public function createMinatBeli(Mobil $mobil)
    {
        $mobil->load(['merek', 'kategori', 'status', 'fotoUtama', 'foto']);

        // Proteksi: hanya mobil berstatus siap_dipasarkan yang bisa diajukan minat beli
        if (! $mobil->status || $mobil->status->kode !== 'siap_dipasarkan') {
            abort(404);
        }

        $infoJamLayanan = $this->whatsAppService->cekJamLayanan();

        return view('public.minat-beli', compact('mobil', 'infoJamLayanan'));
    }

    public function storeMinatBeli(Request $request, Mobil $mobil)
    {
        $mobil->load(['merek', 'status']);

        if (! $mobil->status || $mobil->status->kode !== 'siap_dipasarkan') {
            abort(404);
        }

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'kontak' => ['required', 'string', 'max:30'],
            'pesan' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'kontak.required' => 'Nomor HP / WhatsApp wajib diisi.',
        ]);

        $pesanWa = $this->whatsAppService->buatPesanMinatBeli($mobil, $validated);
        $waUrl = $this->whatsAppService->buatTautan($pesanWa);
        $tersimpan = true;

        try {
            PengajuanPemasaran::create([
                'jenis' => 'minat_beli',
                'mobil_id' => $mobil->id,
                'nama' => $validated['nama'],
                'kontak' => $validated['kontak'],
                'pesan' => $validated['pesan'] ?? null,
                'status' => 'baru',
            ]);
        } catch (Throwable $e) {
            $tersimpan = false;
            Log::error('Gagal menyimpan pengajuan minat beli: ' . $e->getMessage());
        }

        return redirect()->route('formulir.lanjut')->with('pengajuan_wa', [
            'jenis' => 'Minat Beli',
            'judul_unit' => $mobil->merek->nama_merek . ' ' . $mobil->tipe . ' (' . $mobil->tahun . ')',
            'wa_url' => $waUrl,
            'pesan_wa' => $pesanWa,
            'tersimpan' => $tersimpan,
            'kembali_url' => route('katalog.show', $mobil),
        ]);
    }

    public function createPenawaran()
    {
        $infoJamLayanan = $this->whatsAppService->cekJamLayanan();

        return view('public.penawaran', compact('infoJamLayanan'));
    }

    public function storePenawaran(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'kontak' => ['required', 'string', 'max:30'],
            'kendaraan_ditawarkan' => ['required', 'string', 'max:150'],
            'spesifikasi_opsional' => ['nullable', 'string', 'max:1000'],
            'pesan' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'kontak.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'kendaraan_ditawarkan.required' => 'Nama / tipe kendaraan yang ditawarkan wajib diisi.',
        ]);

        $pesanWa = $this->whatsAppService->buatPesanPenawaranJual($validated);
        $waUrl = $this->whatsAppService->buatTautan($pesanWa);
        $tersimpan = true;

        try {
            PengajuanPemasaran::create([
                'jenis' => 'penawaran_jual',
                'mobil_id' => null,
                'nama' => $validated['nama'],
                'kontak' => $validated['kontak'],
                'kendaraan_ditawarkan' => $validated['kendaraan_ditawarkan'],
                'spesifikasi_opsional' => $validated['spesifikasi_opsional'] ?? null,
                'pesan' => $validated['pesan'] ?? null,
                'status' => 'baru',
            ]);
        } catch (Throwable $e) {
            $tersimpan = false;
            Log::error('Gagal menyimpan pengajuan penawaran jual: ' . $e->getMessage());
        }

        return redirect()->route('formulir.lanjut')->with('pengajuan_wa', [
            'jenis' => 'Penawaran Jual Kendaraan',
            'judul_unit' => $validated['kendaraan_ditawarkan'],
            'wa_url' => $waUrl,
            'pesan_wa' => $pesanWa,
            'tersimpan' => $tersimpan,
            'kembali_url' => route('katalog.index'),
        ]);
    }

    public function lanjut()
    {
        $data = session('pengajuan_wa');

        if (! $data) {
            return redirect()->route('katalog.index');
        }

        $infoJamLayanan = $this->whatsAppService->cekJamLayanan();

        return view('public.lanjut-whatsapp', compact('data', 'infoJamLayanan'));
    }
}