@extends('layouts.admin')

@section('title', 'Manajemen Berita & Artikel')
@section('page_title', 'Berita & Artikel Kearsipan')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Berita & Artikel Kearsipan</h4>
        <p class="text-muted small mb-0">Kelola rilis berita, edukasi sejarah, dan pengumuman kegiatan kearsipan dinas.</p>
    </div>
    <a href="{{ route('admin.posts.create') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm d-flex align-items-center gap-2">
        <i class="bi bi-pencil-square"></i> Tulis Berita Baru
    </a>
</div>

<!-- Filter & Search Box -->
<div class="card card-custom p-3 mb-4">
    <form action="{{ route('admin.posts.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light text-muted border-end-0">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" name="q" class="form-control border-start-0" placeholder="Cari judul berita..." value="{{ request('q') }}">
            </div>
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
            </select>
        </div>
        <div class="col-md-2 text-md-end">
            <a href="{{ route('admin.posts.index') }}" class="btn btn-sm btn-outline-secondary w-100">Reset</a>
        </div>
    </form>
</div>

<!-- Table Berita -->
<div class="card card-custom p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 80px;">Sampul</th>
                    <th>Judul & Ringkasan</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th class="text-center">Pembaca</th>
                    <th>Status</th>
                    <th class="text-end" style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($posts as $post)
                    <tr>
                        <td>
                            @if($post->thumbnail)
                                <img src="{{ asset($post->thumbnail) }}" alt="Thumbnail" class="rounded object-fit-cover shadow-sm" style="width: 70px; height: 50px;">
                            @else
                                <div class="rounded bg-light d-flex align-items-center justify-content-center text-muted" style="width: 70px; height: 50px; font-size: 0.7rem;">
                                    <i class="bi bi-image fs-5"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold text-dark mb-1">{{ $post->title }}</div>
                            <small class="text-muted d-block text-truncate" style="max-width: 380px;">{{ $post->excerpt }}</small>
                            <small class="text-muted" style="font-size: 0.7rem;">
                                <i class="bi bi-clock me-1"></i> {{ $post->created_at->translatedFormat('d M Y, H:i') }}
                            </small>
                        </td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $post->category }}</span>
                        </td>
                        <td>
                            <span class="small text-muted">{{ $post->user->name ?? 'Admin' }}</span>
                        </td>
                        <td class="text-center fw-bold font-monospace text-primary">
                            {{ number_format($post->views_count, 0, ',', '.') }}
                        </td>
                        <td>
                            <span class="badge {{ $post->status === 'published' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                {{ ucfirst($post->status) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn btn-sm btn-outline-warning rounded-circle p-1" style="width: 28px; height: 28px;" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus artikel ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle p-1" style="width: 28px; height: 28px;" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-newspaper fs-1 d-block mb-2 text-secondary"></i>
                            Belum ada berita atau artikel yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($posts->hasPages())
        <div class="mt-3">
            {{ $posts->links() }}
        </div>
    @endif
</div>
@endsection
