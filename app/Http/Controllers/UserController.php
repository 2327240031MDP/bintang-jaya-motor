<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()
            ->orderByDesc('is_active')
            ->orderByRaw("CASE WHEN role = 'pemilik' THEN 0 ELSE 1 END")
            ->orderBy('nama');

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('nama', 'like', "%{$keyword}%")
                    ->orWhere('username', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            if ($request->status === 'aktif') {
                $query->where('is_active', true);
            } elseif ($request->status === 'nonaktif') {
                $query->where('is_active', false);
            }
        }

        $daftarUser = $query->paginate(10)->withQueryString();

        $ringkasan = [
            'total' => User::count(),
            'aktif' => User::where('is_active', true)->count(),
            'nonaktif' => User::where('is_active', false)->count(),
            'pemilik' => User::where('role', 'pemilik')->count(),
            'karyawan' => User::where('role', 'karyawan')->count(),
        ];

        return view('admin.users.index', compact('daftarUser', 'ringkasan'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'alpha_dash', 'min:3', 'max:50', 'unique:users,username'],
            'role' => ['required', 'in:pemilik,karyawan'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_) tanpa spasi.',
            'username.unique' => 'Username sudah digunakan oleh akun lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'nama' => trim($validated['nama']),
            'username' => strtolower(trim($validated['username'])),
            'role' => $validated['role'],
            'password' => $validated['password'], // otomatis di-hash oleh cast 'hashed' di Model User
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Akun pengguna baru berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'alpha_dash', 'min:3', 'max:50', 'unique:users,username,' . $user->id],
            'role' => ['required', 'in:pemilik,karyawan'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_) tanpa spasi.',
            'username.unique' => 'Username sudah digunakan oleh akun lain.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $statusAktifBaru = $request->boolean('is_active');

        // Proteksi 1: Cegah Pemilik mengunci atau menurunkan peran akunnya sendiri
        if ($user->id === Auth::id()) {
            if ($validated['role'] !== 'pemilik') {
                return back()->with('error', 'Anda tidak dapat mengubah peran akun Anda sendiri menjadi Karyawan.')->withInput();
            }
            if (! $statusAktifBaru) {
                return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri yang sedang digunakan.')->withInput();
            }
        }

        // Proteksi 2: Minimal selalu ada 1 akun Pemilik yang aktif di sistem
        if ($user->role === 'pemilik' && ($validated['role'] !== 'pemilik' || ! $statusAktifBaru)) {
            $pemilikAktifLain = User::where('role', 'pemilik')
                ->where('is_active', true)
                ->where('id', '!=', $user->id)
                ->count();

            if ($pemilikAktifLain === 0) {
                return back()->with('error', 'Minimal harus ada satu akun Pemilik yang aktif di sistem.')->withInput();
            }
        }

        $dataUpdate = [
            'nama' => trim($validated['nama']),
            'username' => strtolower(trim($validated['username'])),
            'role' => $validated['role'],
            'is_active' => $statusAktifBaru,
        ];

        if ($request->filled('password')) {
            $dataUpdate['password'] = $validated['password'];
        }

        $user->update($dataUpdate);

        return redirect()->route('users.index')
            ->with('success', "Data akun {$user->nama} berhasil diperbarui.");
    }

    public function toggleActive(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        if ($user->is_active && $user->role === 'pemilik') {
            $pemilikAktifLain = User::where('role', 'pemilik')
                ->where('is_active', true)
                ->where('id', '!=', $user->id)
                ->count();

            if ($pemilikAktifLain === 0) {
                return back()->with('error', 'Minimal harus ada satu akun Pemilik yang aktif di sistem.');
            }
        }

        $user->update(['is_active' => ! $user->is_active]);

        $statusLabel = $user->is_active ? 'diaktifkan kembali' : 'dinonaktifkan';

        return back()->with('success', "Akun {$user->nama} berhasil {$statusLabel}.");
    }
}