@extends('layouts.admin')

@section('title', 'Banner Slider Beranda')
@section('page_title', 'Banner Slider Beranda')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Banner Slider Beranda</h4>
        <p class="text-muted small mb-0">Kelola gambar carousel dan pengumuman visual di halaman depan MAHAMERU.</p>
    </div>
    <button type="button" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#addBannerModal">
        <i class="bi bi-plus-lg"></i> Tambah Banner Baru
    </button>
</div>

<div class="row g-4">
    @forelse($banners as $banner)
        <div class="col-md-6 col-lg-4">
            <div class="card card-custom h-100 overflow-hidden">
                <div class="position-relative">
                    <img src="{{ asset($banner->image) }}" alt="{{ $banner->title }}" class="card-img-top object-fit-cover" style="height: 180px;">
                    <div class="position-absolute top-0 end-0 m-2">
                        <span class="badge {{ $banner->is_active ? 'bg-success' : 'bg-secondary' }}">
                            {{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                </div>
                <div class="card-body p-3 d-flex flex-column">
                    <h6 class="fw-bold text-dark mb-1">{{ $banner->title }}</h6>
                    <p class="small text-muted mb-2 flex-grow-1">{{ $banner->description ?? '-' }}</p>
                    @if($banner->link_url)
                        <small class="text-primary d-block text-truncate mb-2" style="font-size: 0.75rem;">
                            <i class="bi bi-link-45deg"></i> {{ $banner->link_url }}
                        </small>
                    @endif
                    <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-auto">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input banner-toggle" type="checkbox" role="switch" data-id="{{ $banner->id }}" {{ $banner->is_active ? 'checked' : '' }}>
                            <label class="form-check-label small text-muted">Status</label>
                        </div>
                        <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Hapus banner ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle p-1" style="width: 28px; height: 28px;" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card card-custom p-5 text-center text-muted">
                <i class="bi bi-images fs-1 d-block mb-2 text-secondary"></i>
                <p class="mb-0">Belum ada banner slider yang ditambahkan.</p>
            </div>
        </div>
    @endforelse
</div>

<!-- Modal Tambah Banner -->
<div class="modal fade" id="addBannerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="bi bi-image text-primary me-2"></i> Tambah Banner Slider</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Judul Banner <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="Contoh: Pameran Arsip Sejarah Wonosobo" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">File Gambar Banner <span class="text-danger">*</span></label>
                        <input type="file" name="image" class="form-control" accept="image/*" required>
                        <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">Rekomendasi rasio: 16:9 atau 21:9 (Maks. 4MB)</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Deskripsi / Sub-judul <small class="text-muted">(Opsional)</small></label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Keterangan singkat..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Link Tautan Tujuan <small class="text-muted">(Opsional)</small></label>
                        <input type="text" name="link_url" class="form-control" placeholder="Contoh: /arsip atau https://...">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Unggah Banner</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.banner-toggle').forEach(toggle => {
        toggle.addEventListener('change', function() {
            const id = this.getAttribute('data-id');
            fetch(`/dashboard/banner/${id}/toggle`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                }
            })
            .catch(() => alert('Gagal mengubah status banner'));
        });
    });
});
</script>
@endpush
