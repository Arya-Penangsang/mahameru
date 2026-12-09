@extends('layouts.admin')

@section('title', 'Pengaduan Masuk')
@section('page_title', 'Kelola Pengaduan & Permohonan Arsip')

@section('content')
<div class="card card-custom bg-white p-3 mb-4">
    <form action="{{ route('admin.aduan.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label small fw-semibold text-muted mb-1">Cari Tiket / Pelapor</label>
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="q" class="form-control form-control-sm" placeholder="Nomor tiket, nama, judul..." value="{{ request('q') }}">
            </div>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold text-muted mb-1">Status Tiket</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>Sedang Diproses</option>
                <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai / Terjawab</option>
                <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">
                Filter Pengaduan
            </button>
        </div>
    </form>
</div>

<div class="card card-custom bg-white overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Nomor Tiket</th>
                    <th>Nama Pelapor</th>
                    <th>Kontak</th>
                    <th>Judul Pengaduan</th>
                    <th>Waktu Masuk</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($aduans as $a)
                    @php
                        $badgeClass = match($a->status) {
                            'menunggu' => 'bg-warning text-dark',
                            'diproses' => 'bg-info text-dark',
                            'selesai' => 'bg-success',
                            'ditolak' => 'bg-danger',
                            default => 'bg-secondary'
                        };
                    @endphp
                    <tr>
                        <td>
                            <a href="{{ route('admin.aduan.show', $a->id) }}" class="fw-bold font-monospace text-primary text-decoration-none">
                                {{ $a->tiket }}
                            </a>
                        </td>
                        <td class="fw-semibold">{{ $a->nama }}</td>
                        <td>
                            <small class="text-muted d-block">{{ $a->email }}</small>
                            <small class="text-muted">{{ $a->no_hp ?? '-' }}</small>
                        </td>
                        <td>
                            <span class="text-dark fw-semibold d-block text-truncate" style="max-width: 250px;">{{ $a->judul }}</span>
                            <small class="text-muted text-truncate d-block" style="max-width: 250px;">{{ $a->deskripsi }}</small>
                        </td>
                        <td><small>{{ $a->created_at->translatedFormat('d M Y, H:i') }}</small></td>
                        <td>
                            <span class="badge {{ $badgeClass }} px-2 py-1 text-uppercase" style="font-size: 0.7rem;">
                                {{ $a->status }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.aduan.show', $a->id) }}" class="btn btn-sm btn-outline-primary px-3 rounded-pill">
                                Tanggapi &rarr;
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada pengaduan masyarakat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($aduans->hasPages())
        <div class="card-footer bg-white border-top py-3 d-flex justify-content-center">
            {{ $aduans->links() }}
        </div>
    @endif
</div>
@endsection
