@extends('layouts.admin')

@section('title', 'Manajemen Arsip')
@section('page_title', 'Daftar Khazanah Arsip')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h5 class="fw-bold mb-1">Manajemen Berkas & Dokumen Arsip</h5>
        <small class="text-muted">Kelola seluruh arsip dinas, status kelengkapan berkas fisik, dan klasifikasi dokumen.</small>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.arsip.health') }}" class="btn btn-outline-danger rounded-pill px-3 shadow-sm fw-semibold small">
            <i class="bi bi-clipboard2-check-fill me-1"></i> Audit Berkas Hilang
        </a>
        <a href="{{ route('admin.arsip.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm fw-semibold">
            <i class="bi bi-plus-lg me-1"></i> Tambah Arsip Baru
        </a>
    </div>
</div>

<!-- Tabs Filter Cepat Kelengkapan Berkas -->
<div class="card card-custom bg-white p-2 mb-3 shadow-sm border-0">
    <ul class="nav nav-pills nav-fill gap-1" id="healthTabs">
        <li class="nav-item">
            <a class="nav-link py-2 px-3 fw-semibold small {{ ($statusBerkas ?? 'semua') === 'semua' ? 'active shadow-sm' : 'text-dark' }}" 
               href="{{ route('admin.arsip.index', array_merge(request()->except('status_berkas', 'page'), ['status_berkas' => 'semua'])) }}">
                <i class="bi bi-collection-fill me-1"></i> Semua Arsip
                <span class="badge {{ ($statusBerkas ?? 'semua') === 'semua' ? 'bg-white text-primary' : 'bg-secondary-subtle text-dark' }} rounded-pill ms-1">
                    {{ number_format($tabCounts['semua'] ?? 0, 0, ',', '.') }}
                </span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link py-2 px-3 fw-semibold small {{ ($statusBerkas ?? '') === 'hilang' ? 'active bg-danger shadow-sm' : 'text-danger' }}" 
               href="{{ route('admin.arsip.index', array_merge(request()->except('status_berkas', 'page'), ['status_berkas' => 'hilang'])) }}">
                <i class="bi bi-exclamation-triangle-fill me-1"></i> Berkas Hilang
                <span class="badge {{ ($statusBerkas ?? '') === 'hilang' ? 'bg-white text-danger' : 'bg-danger-subtle text-danger' }} rounded-pill ms-1">
                    {{ number_format($tabCounts['hilang'] ?? 0, 0, ',', '.') }}
                </span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link py-2 px-3 fw-semibold small {{ ($statusBerkas ?? '') === 'kosong' ? 'active bg-secondary shadow-sm' : 'text-secondary' }}" 
               href="{{ route('admin.arsip.index', array_merge(request()->except('status_berkas', 'page'), ['status_berkas' => 'kosong'])) }}">
                <i class="bi bi-file-earmark-x me-1"></i> Tanpa Lampiran
                <span class="badge {{ ($statusBerkas ?? '') === 'kosong' ? 'bg-white text-dark' : 'bg-light text-muted border' }} rounded-pill ms-1">
                    {{ number_format($tabCounts['kosong'] ?? 0, 0, ',', '.') }}
                </span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link py-2 px-3 fw-semibold small {{ ($statusBerkas ?? '') === 'lengkap' ? 'active bg-success shadow-sm' : 'text-success' }}" 
               href="{{ route('admin.arsip.index', array_merge(request()->except('status_berkas', 'page'), ['status_berkas' => 'lengkap'])) }}">
                <i class="bi bi-check-circle-fill me-1"></i> Berkas Lengkap
                <span class="badge {{ ($statusBerkas ?? '') === 'lengkap' ? 'bg-white text-success' : 'bg-success-subtle text-success' }} rounded-pill ms-1">
                    {{ number_format($tabCounts['lengkap'] ?? 0, 0, ',', '.') }}
                </span>
            </a>
        </li>
    </ul>
</div>

<!-- Filter Box -->
<div class="card card-custom bg-white p-3 mb-4 shadow-sm border-0">
    <form action="{{ route('admin.arsip.index') }}" method="GET" class="row g-2 align-items-end">
        <input type="hidden" name="status_berkas" value="{{ $statusBerkas ?? 'semua' }}">

        <div class="col-lg-4 col-md-6">
            <label class="form-label small fw-semibold text-muted mb-1">Cari Arsip</label>
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="q" class="form-control form-control-sm" placeholder="Nomor, perihal, pencipta..." value="{{ request('q') }}">
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <label class="form-label small fw-semibold text-muted mb-1">Kode Klasifikasi</label>
            <select name="klasifikasi_id" class="form-select form-select-sm">
                <option value="">Semua Klasifikasi</option>
                @foreach($klasifikasis as $k)
                    <option value="{{ $k->id }}" {{ request('klasifikasi_id') == $k->id ? 'selected' : '' }}>
                        {{ $k->kode }} - {{ $k->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-lg-2 col-md-4">
            <label class="form-label small fw-semibold text-muted mb-1">Tingkat Level</label>
            <select name="level" class="form-select form-select-sm">
                <option value="">Semua Level</option>
                <option value="publik" {{ request('level') === 'publik' ? 'selected' : '' }}>Publik</option>
                <option value="rahasia" {{ request('level') === 'rahasia' ? 'selected' : '' }}>Rahasia</option>
            </select>
        </div>
        <div class="col-lg-2 col-md-4">
            <label class="form-label small fw-semibold text-muted mb-1">Status Publikasi</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="publikasi" {{ request('status') === 'publikasi' ? 'selected' : '' }}>Publikasi</option>
                <option value="sampah" {{ request('status') === 'sampah' ? 'selected' : '' }}>Sampah</option>
            </select>
        </div>
        <div class="col-lg-1 col-md-4">
            <button type="submit" class="btn btn-secondary btn-sm w-100 fw-semibold">
                Filter
            </button>
        </div>
    </form>
</div>

<!-- Table Card -->
<div class="card card-custom bg-white overflow-hidden shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nomor & Informasi Naskah</th>
                    <th>Pencipta</th>
                    <th>Tanggal</th>
                    <th>Klasifikasi</th>
                    <th>Level</th>
                    <th>Status</th>
                    <th>Kelengkapan Berkas</th>
                    <th class="text-end" style="min-width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($arsips as $index => $a)
                    @php
                        $health = $a->attachment_health_status;
                        $missingCount = $a->missing_lampirans_count;
                        $totalCount = $a->lampirans->count();
                    @endphp
                    <tr>
                        <td class="text-muted">{{ $arsips->firstItem() + $index }}</td>
                        <td>
                            <a href="{{ route('admin.arsip.show', $a->id) }}" class="fw-bold text-dark text-decoration-none">
                                #{{ $a->nomor ?? 'Tanpa Nomor' }}
                            </a>
                            <small class="text-muted text-truncate d-block" style="max-width: 280px;" title="{{ $a->informasi }}">
                                {{ $a->informasi }}
                            </small>
                            @if($a->keterangan_fisik)
                                <div class="mt-1">
                                    <span class="badge bg-light text-secondary border px-1.5 py-0.5 d-inline-flex align-items-center gap-1" style="font-size: 0.68rem;" title="Lokasi Fisik / Boks">
                                        <i class="bi bi-geo-alt-fill text-danger"></i> {{ $a->keterangan_fisik }}
                                    </span>
                                </div>
                            @endif
                        </td>
                        <td><small>{{ $a->pencipta ?? '-' }}</small></td>
                        <td><small>{{ $a->tanggal ? $a->tanggal->format('d/m/Y') : '-' }}</small></td>
                        <td>
                            <span class="badge bg-light text-dark border mb-1">
                                {{ $a->klasifikasi->kode ?? '-' }}
                            </span>
                            <small class="text-muted d-block text-wrap" style="max-width: 180px; font-size: 0.75rem; line-height: 1.3;">
                                {{ $a->klasifikasi->nama ?? '-' }}
                            </small>
                        </td>
                        <td>
                            <span class="badge {{ $a->level === 'publik' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                {{ ucfirst($a->level) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $a->status === 'publikasi' ? 'bg-primary' : ($a->status === 'draft' ? 'bg-secondary' : 'bg-dark') }}">
                                {{ ucfirst($a->status) }}
                            </span>
                        </td>
                        <td>
                            @if($health === 'hilang')
                                <a href="{{ route('admin.arsip.show', $a->id) }}" class="badge bg-danger-subtle text-danger border border-danger-subtle text-decoration-none d-inline-flex align-items-center gap-1" title="Klik untuk melengkapi/unggah ulang foto yang hilang">
                                    <i class="bi bi-exclamation-triangle-fill"></i>
                                    {{ $missingCount }} Hilang ({{ $totalCount }} Berkas)
                                </a>
                            @elseif($health === 'kosong')
                                <span class="badge bg-light text-muted border d-inline-flex align-items-center gap-1">
                                    <i class="bi bi-dash-circle"></i> 0 Berkas
                                </span>
                            @else
                                <span class="badge bg-success-subtle text-success border border-success-subtle d-inline-flex align-items-center gap-1">
                                    <i class="bi bi-check-circle-fill"></i> {{ $totalCount }} Lengkap
                                </span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.arsip.show', $a->id) }}" class="btn btn-outline-secondary" title="Detail & Pratinjau">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.arsip.edit', $a->id) }}" class="btn btn-outline-primary" title="Ubah">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.arsip.destroy', $a->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin memindahkan arsip ini ke sampah?');" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-1"></i>
                            Tidak ada arsip yang sesuai dengan kriteria filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($arsips->hasPages())
        <div class="card-footer bg-white border-top py-3 d-flex justify-content-center">
            {{ $arsips->links() }}
        </div>
    @endif
</div>
@endsection
