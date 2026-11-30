<?php

namespace App\Http\Controllers;

use App\Models\FotoMobil;
use App\Models\KategoriMobil;
use App\Models\Merek;
use App\Models\Mobil;
use App\Models\RiwayatStatusMobil;
use App\Models\StatusMobil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MobilController extends Controller
{
    public function index(Request $request)
    {
        $query = Mobil::with(['merek', 'kategori', 'status', 'fotoUtama'])
            ->latest('tanggal_masuk')
            ->latest('id');

        // Pencarian (tipe, nopol, warna, merek)
        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('tipe', 'like', "%{$keyword}%")
                    ->orWhere('nopol', 'like', "%{$keyword}%")
                    ->orWhere('warna', 'like', "%{$keyword}%")
                    ->orWhereHas('merek', fn ($m) => $m->where('nama_merek', 'like', "%{$keyword}%"));
            });
        }

        // Filter Merek, Status, dan Tahun
        if ($request->filled('merek_id')) {
            $query->where('merek_id', $request->merek_id);
        }
        if ($request->filled('status_id')) {
            $query->where('status_id', $request->status_id);
        }
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        $daftarMobil = $query->paginate(10)->withQueryString();
        $mereks = Merek::orderBy('nama_merek')->get();
        $statuses = StatusMobil::orderBy('urutan')->get();

        return view('admin.mobil.index', compact('daftarMobil', 'mereks', 'statuses'));
    }

    public function create()
    {
        $mereks = Merek::orderBy('nama_merek')->get();
        $kategoris = KategoriMobil::orderBy('nama_kategori')->get();
        // Status awal saat mobil masuk: selain 'terjual'
        $statuses = StatusMobil::where('kode', '!=', 'terjual')->orderBy('urutan')->get();

        return view('admin.mobil.create', compact('mereks', 'kategoris', 'statuses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'merek_id' => ['required', 'exists:merek,id'],
            'kategori_id' => ['nullable', 'exists:kategori_mobil,id'],
            'status_id' => ['required', 'exists:status_mobil,id'],
            'tipe' => ['required', 'string', 'max:100'],
            'tahun' => ['required', 'integer', 'min:1980', 'max:' . (date('Y') + 1)],
            'warna' => ['required', 'string', 'max:40'],
            'nopol' => ['nullable', 'string', 'max:20', 'unique:mobil,nopol'],
            'transmisi' => ['nullable', 'string', 'max:20'],
            'bahan_bakar' => ['nullable', 'string', 'max:20'],
            'kilometer' => ['nullable', 'integer', 'min:0'],
            'harga_jual' => ['nullable', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'tanggal_masuk' => ['required', 'date'],
            'foto.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Pastikan status awal bukan 'terjual'
        $status = StatusMobil::findOrFail($validated['status_id']);
        if ($status->kode === 'terjual') {
            return back()->withErrors(['status_id' => 'Status awal mobil masuk tidak boleh langsung Terjual.'])->withInput();
        }

        DB::transaction(function () use ($validated, $request, $status) {
            $dataMobil = collect($validated)->except('foto')->toArray();

            if ($status->kode === 'siap_dipasarkan') {
                $dataMobil['tanggal_siap_dipasarkan'] = $validated['tanggal_masuk'];
            }

            $mobil = Mobil::create($dataMobil);

            // Simpan riwayat status awal
            RiwayatStatusMobil::create([
                'mobil_id' => $mobil->id,
                'status_id' => $status->id,
                'user_id' => Auth::id(),
                'tanggal' => now(),
                'keterangan' => 'Mobil baru masuk dan dicatat ke sistem.',
            ]);

            // Simpan foto jika ada
            if ($request->hasFile('foto')) {
                foreach ($request->file('foto') as $index => $file) {
                    $path = $file->store('mobil', 'public');
                    FotoMobil::create([
                        'mobil_id' => $mobil->id,
                        'path_foto' => $path,
                        'is_utama' => $index === 0,
                    ]);
                }
            }
        });

        return redirect()->route('mobil.index')->with('success', 'Data mobil masuk berhasil disimpan.');
    }

    public function show(Mobil $mobil)
    {
        $mobil->load([
            'merek',
            'kategori',
            'status',
            'foto',
            'riwayatStatus.status',
            'riwayatStatus.user',
            'persiapan.detail',
            'mobilKeluar.pelanggan',
        ]);

        // Opsi ubah status manual (selain 'terjual', karena terjual lewat menu Mobil Keluar)
        $statuses = StatusMobil::where('kode', '!=', 'terjual')->orderBy('urutan')->get();

        return view('admin.mobil.show', compact('mobil', 'statuses'));
    }

    public function edit(Mobil $mobil)
    {
        $mereks = Merek::orderBy('nama_merek')->get();
        $kategoris = KategoriMobil::orderBy('nama_kategori')->get();

        return view('admin.mobil.edit', compact('mobil', 'mereks', 'kategoris'));
    }

    public function update(Request $request, Mobil $mobil)
    {
        $validated = $request->validate([
            'merek_id' => ['required', 'exists:merek,id'],
            'kategori_id' => ['nullable', 'exists:kategori_mobil,id'],
            'tipe' => ['required', 'string', 'max:100'],
            'tahun' => ['required', 'integer', 'min:1980', 'max:' . (date('Y') + 1)],
            'warna' => ['required', 'string', 'max:40'],
            'nopol' => ['nullable', 'string', 'max:20', 'unique:mobil,nopol,' . $mobil->id],
            'transmisi' => ['nullable', 'string', 'max:20'],
            'bahan_bakar' => ['nullable', 'string', 'max:20'],
            'kilometer' => ['nullable', 'integer', 'min:0'],
            'harga_jual' => ['nullable', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'tanggal_masuk' => ['required', 'date'],
        ]);

        $mobil->update($validated);

        return redirect()->route('mobil.show', $mobil)->with('success', 'Data mobil berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Mobil $mobil)
    {
        // Cegah ubah status jika mobil sudah tercatat terjual
        if ($mobil->status->kode === 'terjual') {
            return back()->with('error', 'Status mobil yang sudah Terjual tidak dapat diubah di sini.');
        }

        $validated = $request->validate([
            'status_id' => ['required', 'exists:status_mobil,id'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $statusBaru = StatusMobil::findOrFail($validated['status_id']);
        if ($statusBaru->kode === 'terjual') {
            return back()->with('error', 'Untuk menandai mobil Terjual, gunakan menu Mobil Keluar.');
        }

        if ($mobil->status_id == $statusBaru->id) {
            return back()->with('error', 'Status mobil sudah berada pada status tersebut.');
        }

        DB::transaction(function () use ($mobil, $statusBaru, $validated) {
            $updateData = ['status_id' => $statusBaru->id];

            // Catat tanggal siap dipasarkan untuk acuan Aging Stock & Laporan
            if ($statusBaru->kode === 'siap_dipasarkan' && is_null($mobil->tanggal_siap_dipasarkan)) {
                $updateData['tanggal_siap_dipasarkan'] = now()->toDateString();
            }

            $mobil->update($updateData);

            RiwayatStatusMobil::create([
                'mobil_id' => $mobil->id,
                'status_id' => $statusBaru->id,
                'user_id' => Auth::id(),
                'tanggal' => now(),
                'keterangan' => $validated['keterangan'] ?: 'Perubahan status ke ' . $statusBaru->nama_status,
            ]);
        });

        return back()->with('success', 'Status mobil berhasil diubah menjadi ' . $statusBaru->nama_status . '.');
    }

    public function storeFoto(Request $request, Mobil $mobil)
    {
        $request->validate([
            'foto' => ['required', 'array'],
            'foto.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $sudahAdaUtama = $mobil->foto()->where('is_utama', true)->exists();

        foreach ($request->file('foto') as $index => $file) {
            $path = $file->store('mobil', 'public');
            FotoMobil::create([
                'mobil_id' => $mobil->id,
                'path_foto' => $path,
                'is_utama' => (! $sudahAdaUtama && $index === 0),
            ]);
        }

        return back()->with('success', 'Foto mobil berhasil ditambahkan.');
    }

    public function setFotoUtama(Mobil $mobil, FotoMobil $foto)
    {
        if ($foto->mobil_id !== $mobil->id) {
            abort(404);
        }

        DB::transaction(function () use ($mobil, $foto) {
            $mobil->foto()->update(['is_utama' => false]);
            $foto->update(['is_utama' => true]);
        });

        return back()->with('success', 'Foto utama berhasil diperbarui.');
    }

    public function destroyFoto(Mobil $mobil, FotoMobil $foto)
    {
        if ($foto->mobil_id !== $mobil->id) {
            abort(404);
        }

        DB::transaction(function () use ($mobil, $foto) {
            $wasUtama = $foto->is_utama;
            Storage::disk('public')->delete($foto->path_foto);
            $foto->delete();

            // Jika foto utama dihapus, jadikan foto tersisa pertama sebagai utama
            if ($wasUtama) {
                $pengganti = $mobil->foto()->first();
                if ($pengganti) {
                    $pengganti->update(['is_utama' => true]);
                }
            }
        });

        return back()->with('success', 'Foto mobil berhasil dihapus.');
    }

    public function destroy(Mobil $mobil)
    {
        DB::transaction(function () use ($mobil) {
            foreach ($mobil->foto as $foto) {
                Storage::disk('public')->delete($foto->path_foto);
            }
            $mobil->delete();
        });

        return redirect()->route('mobil.index')->with('success', 'Data mobil berhasil dihapus.');
    }
}