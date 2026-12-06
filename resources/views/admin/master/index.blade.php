@extends('layouts.admin')

@section('title', 'Data Master Merek & Kategori')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Data Master (Merek &amp; Kategori Mobil)</h4>
        <small class="text-muted">Khusus Pemilik — Kelola pilihan merek dan kategori bodi kendaraan untuk form inventaris &amp; katalog.</small>
    </div>
</div>

<div class="row g-4">
    {{-- Kolom Kiri: Master Merek --}}
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold">Master Merek Mobil</span>
                <span class="badge bg-secondary">{{ $daftarMerek->count() }} Merek</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('master.merek.store') }}" class="d-flex gap-2 mb-3">
                    @csrf
                    <input type="text" name="nama_merek" class="form-control form-control-sm"
                           placeholder="Tambah merek baru (mis: Mazda, Kia)..." required>
                    <button type="submit" class="btn btn-sm btn-primary text-nowrap">+ Tambah</button>
                </form>

                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Merek</th>
                                <th class="text-center">Dipakai</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($daftarMerek as $merek)
                                <tr>
                                    <td class="fw-semibold">{{ $merek->nama_merek }}</td>
                                    <td class="text-center">
                                        <span class="badge {{ $merek->mobil_count > 0 ? 'bg-info text-dark' : 'bg-light text-muted border' }}">
                                            {{ $merek->mobil_count }} unit
                                        </span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 btn-edit-merek"
                                                data-url="{{ route('master.merek.update', $merek) }}"
                                                data-nama="{{ $merek->nama_merek }}">
                                            Edit
                                        </button>

                                        @if ($merek->mobil_count === 0)
                                            <form action="{{ route('master.merek.destroy', $merek) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Hapus merek {{ $merek->nama_merek }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger py-0">Hapus</button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-sm btn-outline-secondary py-0" disabled
                                                    title="Tidak dapat dihapus karena masih digunakan oleh data mobil">
                                                Hapus
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">Belum ada data merek.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Master Kategori Mobil --}}
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold">Master Kategori Mobil</span>
                <span class="badge bg-secondary">{{ $daftarKategori->count() }} Kategori</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('master.kategori.store') }}" class="d-flex gap-2 mb-3">
                    @csrf
                    <input type="text" name="nama_kategori" class="form-control form-control-sm"
                           placeholder="Tambah kategori baru (mis: Crossover, Coupe)..." required>
                    <button type="submit" class="btn btn-sm btn-primary text-nowrap">+ Tambah</button>
                </form>

                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Kategori</th>
                                <th class="text-center">Dipakai</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($daftarKategori as $kategori)
                                <tr>
                                    <td class="fw-semibold">{{ $kategori->nama_kategori }}</td>
                                    <td class="text-center">
                                        <span class="badge {{ $kategori->mobil_count > 0 ? 'bg-info text-dark' : 'bg-light text-muted border' }}">
                                            {{ $kategori->mobil_count }} unit
                                        </span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 btn-edit-kategori"
                                                data-url="{{ route('master.kategori.update', $kategori) }}"
                                                data-nama="{{ $kategori->nama_kategori }}">
                                            Edit
                                        </button>

                                        @if ($kategori->mobil_count === 0)
                                            <form action="{{ route('master.kategori.destroy', $kategori) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Hapus kategori {{ $kategori->nama_kategori }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger py-0">Hapus</button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-sm btn-outline-secondary py-0" disabled
                                                    title="Tidak dapat dihapus karena masih digunakan oleh data mobil">
                                                Hapus
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">Belum ada data kategori.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Edit Merek --}}
<div class="modal fade" id="modalEditMerek" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formEditMerek" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Nama Merek</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <label for="inputEditMerek" class="form-label fw-semibold">Nama Merek <span class="text-danger">*</span></label>
                <input type="text" name="nama_merek" id="inputEditMerek" class="form-control" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Kategori --}}
<div class="modal fade" id="modalEditKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formEditKategori" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Nama Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <label for="inputEditKategori" class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                <input type="text" name="nama_kategori" id="inputEditKategori" class="form-control" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const modalMerek = new bootstrap.Modal(document.getElementById('modalEditMerek'));
    const formEditMerek = document.getElementById('formEditMerek');
    const inputEditMerek = document.getElementById('inputEditMerek');

    document.querySelectorAll('.btn-edit-merek').forEach(btn => {
        btn.addEventListener('click', function () {
            formEditMerek.action = this.dataset.url;
            inputEditMerek.value = this.dataset.nama;
            modalMerek.show();
        });
    });

    const modalKategori = new bootstrap.Modal(document.getElementById('modalEditKategori'));
    const formEditKategori = document.getElementById('formEditKategori');
    const inputEditKategori = document.getElementById('inputEditKategori');

    document.querySelectorAll('.btn-edit-kategori').forEach(btn => {
        btn.addEventListener('click', function () {
            formEditKategori.action = this.dataset.url;
            inputEditKategori.value = this.dataset.nama;
            modalKategori.show();
        });
    });
</script>
@endpush