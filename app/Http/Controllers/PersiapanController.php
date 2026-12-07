<?php

namespace App\Http\Controllers;

use App\Models\DetailPersiapan;
use App\Models\Mobil;
use App\Models\PersiapanMobil;
use App\Models\RiwayatStatusMobil;
use App\Models\StatusMobil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PersiapanController extends Controller
{
    public function index(Request $request)
    {
        $query = PersiapanMobil::with(['mobil.merek', 'user', 'detail'])
            ->latest('tanggal_mulai')
            ->latest('id');

        if ($request->filled('status_persiapan')) {
            $query->where('status_persiapan', $request->status_persiapan);
        }

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->whereHas('mobil', function ($q) use ($keyword) {
                $q->where('tipe', 'like', "%{$keyword}%")
                    ->orWhere('nopol', 'like', "%{$keyword}%")
                    ->orWhereHas('merek', fn ($m) => $m->where('nama_merek', 'like', "%{$keyword}%"));
            });
        }

        $daftarPersiapan = $query->paginate(10)->withQueryString();

        return view('admin.persiapan.index', compact('daftarPersiapan'));
    }

    public function create(Request $request)
    {
        // Hanya mobil yang belum terjual yang bisa masuk sesi servis/persiapan
        $daftarMobil = Mobil::with(['merek', 'status'])
            ->whereHas('status', fn ($q) => $q->where('kode', '!=', 'terjual'))
            ->orderByDesc('id')
            ->get();

        $selectedMobilId = $request->query('mobil_id');

        return view('admin.persiapan.create', compact('daftarMobil', 'selectedMobilId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mobil_id' => ['required', 'exists:mobil,id'],
            'tanggal_mulai' => ['required', 'date'],
            'catatan' => ['nullable', 'string'],
            'jenis_tindakan_awal' => ['nullable', 'string', 'max:100'],
            'keterangan_awal' => ['nullable', 'string'],
            'biaya_awal' => ['nullable', 'integer', 'min:0'],
        ], [
            'biaya_awal.integer' => 'Biaya tindakan awal harus berupa angka bulat.',
            'biaya_awal.min' => 'Biaya tindakan awal tidak boleh bernilai negatif.',
        ]);

        $mobil = Mobil::with('status')->findOrFail($validated['mobil_id']);
        if ($mobil->status->kode === 'terjual') {
            return back()->with('error', 'Mobil yang sudah terjual tidak dapat dimasukkan ke servis/persiapan.')->withInput();
        }

        $persiapan = DB::transaction(function () use ($validated, $mobil) {
            $persiapan = PersiapanMobil::create([
                'mobil_id' => $mobil->id,
                'user_id' => Auth::id(),
                'tanggal_mulai' => $validated['tanggal_mulai'],
                'status_persiapan' => 'berjalan',
                'catatan' => $validated['catatan'] ?? null,
            ]);

            // Jika pengguna langsung mengisi tindakan awal
            if (! empty($validated['jenis_tindakan_awal'])) {
                DetailPersiapan::create([
                    'persiapan_id' => $persiapan->id,
                    'jenis_tindakan' => $validated['jenis_tindakan_awal'],
                    'keterangan' => $validated['keterangan_awal'] ?? null,
                    'biaya' => $validated['biaya_awal'] ?? null,
                ]);
            }

            // Otomatis ubah status mobil ke 'dalam_servis' jika belum
            $statusServis = StatusMobil::where('kode', 'dalam_servis')->firstOrFail();
            if ($mobil->status_id !== $statusServis->id) {
                $mobil->update(['status_id' => $statusServis->id]);

                RiwayatStatusMobil::create([
                    'mobil_id' => $mobil->id,
                    'status_id' => $statusServis->id,
                    'user_id' => Auth::id(),
                    'tanggal' => now(),
                    'keterangan' => 'Masuk proses servis/persiapan.' . (! empty($validated['catatan']) ? ' Catatan: ' . $validated['catatan'] : ''),
                ]);
            }

            return $persiapan;
        });

        return redirect()->route('persiapan.show', $persiapan)
            ->with('success', 'Sesi servis/persiapan berhasil dicatat. Status mobil diperbarui menjadi Dalam Servis.');
    }

    public function show(PersiapanMobil $persiapan)
    {
        $persiapan->load(['mobil.merek', 'mobil.status', 'user', 'detail']);

        $adaBiaya = $persiapan->detail->whereNotNull('biaya')->isNotEmpty();
        $totalBiaya = $persiapan->detail->sum('biaya');

        return view('admin.persiapan.show', compact('persiapan', 'adaBiaya', 'totalBiaya'));
    }

    public function storeDetail(Request $request, PersiapanMobil $persiapan)
    {
        $validated = $request->validate([
            'jenis_tindakan' => ['required', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string'],
            'biaya' => ['nullable', 'integer', 'min:0'],
        ], [
            'biaya.integer' => 'Biaya harus berupa angka bulat (tanpa titik atau koma).',
            'biaya.min' => 'Biaya tidak boleh bernilai negatif.',
        ]);

        DetailPersiapan::create([
            'persiapan_id' => $persiapan->id,
            'jenis_tindakan' => $validated['jenis_tindakan'],
            'keterangan' => $validated['keterangan'] ?? null,
            'biaya' => $validated['biaya'] ?? null,
        ]);

        return back()->with('success', 'Item tindakan servis/persiapan berhasil ditambahkan.');
    }

    public function selesai(Request $request, PersiapanMobil $persiapan)
    {
        if ($persiapan->status_persiapan === 'selesai') {
            return back()->with('error', 'Sesi persiapan ini sudah berstatus Selesai.');
        }

        $validated = $request->validate([
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:' . $persiapan->tanggal_mulai->format('Y-m-d')],
            'catatan' => ['nullable', 'string'],
        ], [
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
        ]);

        $ubahSiapDipasarkan = $request->boolean('ubah_siap_dipasarkan');

        DB::transaction(function () use ($persiapan, $validated, $ubahSiapDipasarkan) {
            $persiapan->update([
                'tanggal_selesai' => $validated['tanggal_selesai'],
                'status_persiapan' => 'selesai',
                'catatan' => $validated['catatan'] ?? $persiapan->catatan,
            ]);

            $mobil = $persiapan->mobil()->with('status')->first();

            if ($ubahSiapDipasarkan && $mobil && $mobil->status->kode !== 'terjual') {
                $statusSiap = StatusMobil::where('kode', 'siap_dipasarkan')->firstOrFail();

                $updateMobil = ['status_id' => $statusSiap->id];
                if (is_null($mobil->tanggal_siap_dipasarkan)) {
                    $updateMobil['tanggal_siap_dipasarkan'] = $validated['tanggal_selesai'];
                }

                if ($mobil->status_id !== $statusSiap->id) {
                    $mobil->update($updateMobil);

                    RiwayatStatusMobil::create([
                        'mobil_id' => $mobil->id,
                        'status_id' => $statusSiap->id,
                        'user_id' => Auth::id(),
                        'tanggal' => now(),
                        'keterangan' => 'Proses servis/persiapan selesai. Mobil siap dipasarkan.',
                    ]);
                }
            }
        });

        return back()->with('success', 'Proses servis/persiapan telah ditandai Selesai.');
    }

    public function destroyDetail(PersiapanMobil $persiapan, DetailPersiapan $detail)
    {
        if ($detail->persiapan_id !== $persiapan->id) {
            abort(404);
        }

        $detail->delete();

        return back()->with('success', 'Item tindakan servis berhasil dihapus.');
    }

    public function destroy(PersiapanMobil $persiapan)
    {
        $persiapan->delete();

        return redirect()->route('persiapan.index')->with('success', 'Data sesi servis/persiapan berhasil dihapus.');
    }
}