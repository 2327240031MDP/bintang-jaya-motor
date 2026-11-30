<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\MobilKeluar;
use App\Models\Pelanggan;
use App\Models\RiwayatStatusMobil;
use App\Models\StatusMobil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MobilKeluarController extends Controller
{
    public function index(Request $request)
    {
        $query = MobilKeluar::with(['mobil.merek', 'pelanggan', 'user'])
            ->latest('tanggal_keluar')
            ->latest('id');

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->whereHas('pelanggan', fn ($p) => $p->where('nama', 'like', "%{$keyword}%")
                    ->orWhere('no_hp', 'like', "%{$keyword}%"))
                    ->orWhereHas('mobil', fn ($m) => $m->where('tipe', 'like', "%{$keyword}%")
                        ->orWhere('nopol', 'like', "%{$keyword}%")
                        ->orWhereHas('merek', fn ($mr) => $mr->where('nama_merek', 'like', "%{$keyword}%")));
            });
        }

        $daftarKeluar = $query->paginate(10)->withQueryString();

        return view('admin.mobil_keluar.index', compact('daftarKeluar'));
    }

    public function create(Request $request)
    {
        // Hanya mobil yang belum terjual dan belum memiliki catatan mobil_keluar
        $daftarMobil = Mobil::with(['merek', 'status'])
            ->whereHas('status', fn ($q) => $q->where('kode', '!=', 'terjual'))
            ->doesntHave('mobilKeluar')
            ->orderByDesc('id')
            ->get();

        $selectedMobilId = $request->query('mobil_id');

        return view('admin.mobil_keluar.create', compact('daftarMobil', 'selectedMobilId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mobil_id' => ['required', 'exists:mobil,id', 'unique:mobil_keluar,mobil_id'],
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:25'],
            'tanggal_keluar' => ['required', 'date'],
            'catatan' => ['nullable', 'string'],
        ], [
            'mobil_id.unique' => 'Mobil ini sudah pernah dicatat keluar/terjual.',
        ]);

        $mobil = Mobil::with('status')->findOrFail($validated['mobil_id']);

        if ($validated['tanggal_keluar'] < $mobil->tanggal_masuk->format('Y-m-d')) {
            return back()
                ->withErrors(['tanggal_keluar' => 'Tanggal keluar tidak boleh lebih awal dari tanggal mobil masuk (' . $mobil->tanggal_masuk->format('d/m/Y') . ').'])
                ->withInput();
        }

        DB::transaction(function () use ($validated, $mobil) {
            $pelanggan = Pelanggan::firstOrCreate(
                ['nama' => $validated['nama_pelanggan'], 'no_hp' => $validated['no_hp']]
            );

            MobilKeluar::create([
                'mobil_id' => $mobil->id,
                'pelanggan_id' => $pelanggan->id,
                'user_id' => Auth::id(),
                'tanggal_keluar' => $validated['tanggal_keluar'],
                'catatan' => $validated['catatan'] ?? null,
            ]);

            $statusTerjual = StatusMobil::where('kode', 'terjual')->firstOrFail();
            $mobil->update(['status_id' => $statusTerjual->id]);

            RiwayatStatusMobil::create([
                'mobil_id' => $mobil->id,
                'status_id' => $statusTerjual->id,
                'user_id' => Auth::id(),
                'tanggal' => now(),
                'keterangan' => 'Mobil terjual / keluar kepada ' . $pelanggan->nama . ' (' . $pelanggan->no_hp . ').',
            ]);
        });

        return redirect()->route('mobil-keluar.index')
            ->with('success', 'Data mobil keluar berhasil dicatat. Status mobil otomatis berubah menjadi Terjual.');
    }

    public function edit(MobilKeluar $mobilKeluar)
    {
        $mobilKeluar->load(['mobil.merek', 'pelanggan']);

        return view('admin.mobil_keluar.edit', compact('mobilKeluar'));
    }

    public function update(Request $request, MobilKeluar $mobilKeluar)
    {
        $validated = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:25'],
            'tanggal_keluar' => ['required', 'date', 'after_or_equal:' . $mobilKeluar->mobil->tanggal_masuk->format('Y-m-d')],
            'catatan' => ['nullable', 'string'],
        ], [
            'tanggal_keluar.after_or_equal' => 'Tanggal keluar tidak boleh lebih awal dari tanggal mobil masuk.',
        ]);

        DB::transaction(function () use ($validated, $mobilKeluar) {
            $mobilKeluar->pelanggan->update([
                'nama' => $validated['nama_pelanggan'],
                'no_hp' => $validated['no_hp'],
            ]);

            $mobilKeluar->update([
                'tanggal_keluar' => $validated['tanggal_keluar'],
                'catatan' => $validated['catatan'] ?? null,
            ]);
        });

        return redirect()->route('mobil-keluar.index')
            ->with('success', 'Data mobil keluar berhasil diperbarui.');
    }

    public function destroy(MobilKeluar $mobilKeluar)
    {
        DB::transaction(function () use ($mobilKeluar) {
            $mobil = $mobilKeluar->mobil;
            $statusSiap = StatusMobil::where('kode', 'siap_dipasarkan')->firstOrFail();

            $mobilKeluar->delete();

            // Kembalikan status mobil ke Siap Dipasarkan agar tidak nyangkut di Terjual
            $updateMobil = ['status_id' => $statusSiap->id];
            if (is_null($mobil->tanggal_siap_dipasarkan)) {
                $updateMobil['tanggal_siap_dipasarkan'] = now()->toDateString();
            }
            $mobil->update($updateMobil);

            RiwayatStatusMobil::create([
                'mobil_id' => $mobil->id,
                'status_id' => $statusSiap->id,
                'user_id' => Auth::id(),
                'tanggal' => now(),
                'keterangan' => 'Pencatatan mobil keluar dibatalkan oleh Pemilik. Status dikembalikan ke Siap Dipasarkan.',
            ]);
        });

        return redirect()->route('mobil-keluar.index')
            ->with('success', 'Data mobil keluar berhasil dihapus dan status mobil dikembalikan ke Siap Dipasarkan.');
    }
}