@extends('layouts.admin')

@section('title', 'Kode Klasifikasi Arsip')
@section('page_title', 'Master Kode Klasifikasi')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h5 class="fw-bold mb-1">Daftar Kode Klasifikasi Naskah Dinas</h5>
        <small class="text-muted">Kelola pengkodean standar klasifikasi arsip Pemerintah Kabupaten Wonosobo.</small>
    </div>
    <button type="button" class="btn btn-primary rounded-pill px-4 shadow-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kode Baru
    </button>
</div>

<!-- Search & Filter Card -->
<div class="card card-custom bg-white p-3 mb-4">
    <form action="{{ route('admin.klasifikasi.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-6 col-lg-5">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="q" class="form-control border-start-0 ps-0" placeholder="Cari kode atau nama klasifikasi..." value="{{ request('q') }}">
                <button class="btn btn-primary px-3" type="submit">Cari</button>
                @if(request('q'))
                    <a href="{{ route('admin.klasifikasi.index') }}" class="btn btn-outline-secondary" title="Reset Pencarian">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </div>
        <div class="col-md-6 col-lg-7 text-md-end text-muted small">
            Total Klasifikasi Terdaftar: <strong>{{ number_format($klasifikasis->total(), 0, ',', '.') }}</strong> kategori
        </div>
    </form>
</div>

<!-- Table Card -->
<div class="card card-custom bg-white overflow-hidden shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th style="width: 140px;" class="ps-3">Kode</th>
                    <th>Nama Klasifikasi</th>
                    <th>Uraian / Deskripsi</th>
                    <th style="width: 140px;">Jumlah Arsip</th>
                    <th class="text-end pe-3" style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($klasifikasis as $k)
                    <tr>
                        <td class="ps-3">
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 fw-bold font-monospace fs-6">
                                {{ $k->kode }}
                            </span>
                        </td>
                        <td class="fw-semibold text-dark">{{ $k->nama }}</td>
                        <td class="text-muted">{{ $k->keterangan ?? $k->deskripsi ?? '-' }}</td>
                        <td>
                            <span class="badge bg-light text-dark border px-2 py-1">
                                <i class="bi bi-archive me-1 text-primary"></i> {{ $k->arsips_count }} berkas
                            </span>
                        </td>
                        <td class="text-end pe-3">
                            <button type="button" class="btn btn-sm btn-outline-primary rounded-circle p-1 me-1" style="width: 32px; height: 32px;" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $k->id }}" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('admin.klasifikasi.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kode klasifikasi {{ $k->kode }} ini?');" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle p-1" style="width: 32px; height: 32px;" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-folder-x fs-1 d-block mb-2 text-secondary"></i>
                            Tidak ada kode klasifikasi yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($klasifikasis->hasPages())
        <div class="card-footer bg-white border-top py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-muted">
                Menampilkan {{ $klasifikasis->firstItem() }} - {{ $klasifikasis->lastItem() }} dari {{ $klasifikasis->total() }} data
            </small>
            <div>
                {{ $klasifikasis->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>

<!-- Modal Tambah Baru (Diletakkan di luar tabel) -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('admin.klasifikasi.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h6 class="modal-title fw-bold" id="modalTambahLabel">
                    <i class="bi bi-plus-circle text-primary me-2"></i> Tambah Kode Klasifikasi Baru
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kode Klasifikasi <span class="text-danger">*</span></label>
                    <input type="text" name="kode" class="form-control" placeholder="Contoh: 045.2" required>
                    <small class="text-muted">Gunakan format angka klasifikasi naskah dinas (misal: 000, 045.1, dll).</small>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Klasifikasi <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control" placeholder="Contoh: Kearsipan dan Dokumentasi" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Deskripsi / Uraian Cakupan</label>
                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Uraian fungsi atau cakupan urusan berkas naskah..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold">Simpan Klasifikasi</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit untuk Setiap Item (Diletakkan di luar tabel agar HTML valid dan rapi) -->
@foreach($klasifikasis as $k)
    <div class="modal fade" id="modalEdit{{ $k->id }}" tabindex="-1" aria-labelledby="modalEditLabel{{ $k->id }}" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('admin.klasifikasi.update', $k->id) }}" method="POST" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h6 class="modal-title fw-bold" id="modalEditLabel{{ $k->id }}">
                        <i class="bi bi-pencil-square text-primary me-2"></i> Edit Kode Klasifikasi #{{ $k->kode }}
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kode <span class="text-danger">*</span></label>
                        <input type="text" name="kode" class="form-control" value="{{ $k->kode }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Klasifikasi <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" value="{{ $k->nama }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Deskripsi / Uraian Cakupan</label>
                        <textarea name="deskripsi" class="form-control" rows="3">{{ $k->deskripsi }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endforeach
@endsection
