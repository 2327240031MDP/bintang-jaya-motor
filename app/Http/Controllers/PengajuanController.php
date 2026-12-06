<?php

namespace App\Http\Controllers;

use App\Models\PengajuanPemasaran;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajuanController extends Controller
{
    public function __construct(private WhatsAppService $whatsAppService)
    {
    }

    public function index(Request $request)
    {
        $query = PengajuanPemasaran::with(['mobil.merek', 'mobil.status', 'penanggungJawab'])
            ->orderByRaw("CASE WHEN status = 'baru' THEN 0 ELSE 1 END")
            ->latest('created_at')
            ->latest('id');

        // Filter jenis pengajuan (minat_beli / penawaran_jual)
        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        // Filter status tindak lanjut (baru / sudah_ditindaklanjuti)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pencarian nama, kontak, kendaraan ditawarkan, pesan, atau mobil terkait
        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('nama', 'like', "%{$keyword}%")
                    ->orWhere('kontak', 'like', "%{$keyword}%")
                    ->orWhere('kendaraan_ditawarkan', 'like', "%{$keyword}%")
                    ->orWhere('pesan', 'like', "%{$keyword}%")
                    ->orWhereHas('mobil', fn ($m) => $m->where('tipe', 'like', "%{$keyword}%")
                        ->orWhere('nopol', 'like', "%{$keyword}%")
                        ->orWhereHas('merek', fn ($mr) => $mr->where('nama_merek', 'like', "%{$keyword}%")));
            });
        }

        $daftarPengajuan = $query->paginate(10)->withQueryString();

        $ringkasan = [
            'total' => PengajuanPemasaran::count(),
            'baru' => PengajuanPemasaran::where('status', 'baru')->count(),
            'ditindaklanjuti' => PengajuanPemasaran::where('status', 'sudah_ditindaklanjuti')->count(),
            'minat_beli' => PengajuanPemasaran::where('jenis', 'minat_beli')->count(),
            'penawaran_jual' => PengajuanPemasaran::where('jenis', 'penawaran_jual')->count(),
        ];

        return view('admin.pengajuan.index', compact('daftarPengajuan', 'ringkasan'));
    }

    public function show(PengajuanPemasaran $pengajuan)
    {
        $pengajuan->load(['mobil.merek', 'mobil.status', 'penanggungJawab']);

        // Siapkan tautan balasan WhatsApp langsung ke pelanggan
        $nomorPelanggan = $this->whatsAppService->formatNomor($pengajuan->kontak);

        if ($pengajuan->jenis === 'minat_beli') {
            $namaUnit = $pengajuan->mobil
                ? $pengajuan->mobil->merek->nama_merek . ' ' . $pengajuan->mobil->tipe . ' (' . $pengajuan->mobil->tahun . ')'
                : 'kendaraan yang Anda minati';
            $pesanBalasan = "Halo {$pengajuan->nama}, kami dari Showroom Bintang Jaya Motor Palembang menindaklanjuti pengajuan minat beli Anda untuk {$namaUnit}. Apakah ada informasi tambahan yang bisa kami bantu?";
        } else {
            $namaUnit = $pengajuan->kendaraan_ditawarkan ?: 'kendaraan yang Anda tawarkan';
            $pesanBalasan = "Halo {$pengajuan->nama}, kami dari Showroom Bintang Jaya Motor Palembang menindaklanjuti penawaran kendaraan {$namaUnit} yang Anda kirimkan. Silakan kirimkan foto atau detail lanjutannya di sini ya.";
        }

        $waBalasUrl = strlen($nomorPelanggan) >= 9
            ? 'https://wa.me/' . $nomorPelanggan . '?text=' . rawurlencode($pesanBalasan)
            : null;

        return view('admin.pengajuan.show', compact('pengajuan', 'waBalasUrl'));
    }

    public function updateStatus(Request $request, PengajuanPemasaran $pengajuan)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:baru,sudah_ditindaklanjuti'],
        ]);

        $statusBaru = $validated['status'];

        $pengajuan->update([
            'status' => $statusBaru,
            'handled_by' => $statusBaru === 'sudah_ditindaklanjuti' ? Auth::id() : null,
        ]);

        $label = $statusBaru === 'sudah_ditindaklanjuti' ? 'Sudah Ditindaklanjuti' : 'Baru';

        return back()->with('success', "Status pengajuan berhasil diubah menjadi {$label}.");
    }

    public function destroy(PengajuanPemasaran $pengajuan)
    {
        $pengajuan->delete();

        return redirect()->route('pengajuan.index')
            ->with('success', 'Data pengajuan pelanggan berhasil dihapus.');
    }
}