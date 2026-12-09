@extends('layouts.admin')

@section('title', 'Edit Berita')
@section('page_title', 'Edit Berita & Artikel')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
<style>
    .ql-editor {
        min-height: 280px;
        font-family: inherit;
        font-size: 0.95rem;
    }
    .ql-toolbar.ql-snow {
        border-top-left-radius: 0.5rem;
        border-top-right-radius: 0.5rem;
        border-color: #cbd5e1;
    }
    .ql-container.ql-snow {
        border-bottom-left-radius: 0.5rem;
        border-bottom-right-radius: 0.5rem;
        border-color: #cbd5e1;
    }
    [data-bs-theme="dark"] .ql-toolbar.ql-snow,
    [data-bs-theme="dark"] .ql-container.ql-snow {
        border-color: #334155;
        background-color: #0f172a;
        color: #f1f5f9;
    }
    [data-bs-theme="dark"] .ql-snow .ql-stroke {
        stroke: #94a3b8;
    }
    [data-bs-theme="dark"] .ql-snow .ql-fill {
        fill: #94a3b8;
    }
</style>
@endpush

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1">Edit Berita / Artikel</h4>
        <p class="text-muted small mb-0">Perbarui rilis konten berita kearsipan.</p>
    </div>
    <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary rounded-pill px-3 py-1 small">
        &larr; Kembali
    </a>
</div>

<div class="card card-custom p-4">
    <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data" id="postForm">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <!-- Kolom Kiri: Judul & Editor Konten -->
            <div class="col-lg-8">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Judul Artikel <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control form-control-lg @error('title') is-invalid @enderror" value="{{ old('title', $post->title) }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Isi Konten Artikel <span class="text-danger">*</span></label>
                    <div id="quillEditor">{!! old('content', $post->content) !!}</div>
                    <input type="hidden" name="content" id="contentInput" required>
                    @error('content')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Ringkasan Singkat (Excerpt) <small class="text-muted">(Opsional)</small></label>
                    <textarea name="excerpt" class="form-control" rows="3">{{ old('excerpt', $post->excerpt) }}</textarea>
                </div>
            </div>

            <!-- Kolom Kanan: Meta, Kategori, Foto Sampul -->
            <div class="col-lg-4">
                <div class="card border p-3 rounded-3 bg-light bg-opacity-50 mb-3">
                    <h6 class="fw-bold mb-3 small text-uppercase text-muted">Pengaturan Publikasi</h6>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Status Publikasi</label>
                        <select name="status" class="form-select">
                            <option value="published" {{ old('status', $post->status) == 'published' ? 'selected' : '' }}>Publikasikan Langsung</option>
                            <option value="draft" {{ old('status', $post->status) == 'draft' ? 'selected' : '' }}>Simpan Sebagai Draft</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Kategori Berita</label>
                        <select name="category" class="form-select" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ old('category', $post->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Foto Sampul (Thumbnail)</label>
                        @if($post->thumbnail)
                            <div class="mb-2">
                                <img src="{{ asset($post->thumbnail) }}" alt="Thumbnail Saat Ini" class="img-fluid rounded border shadow-sm" style="max-height: 120px; object-fit: cover; width: 100%;">
                                <small class="text-muted d-block mt-1">Sampul saat ini</small>
                            </div>
                        @endif
                        <input type="file" name="thumbnail" class="form-control @error('thumbnail') is-invalid @enderror" accept="image/*">
                        <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">Kosongkan jika tidak ingin mengubah foto sampul.</small>
                        @error('thumbnail')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary py-2 rounded-pill fw-semibold shadow-sm">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.posts.index') }}" class="btn btn-light rounded-pill py-2">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const quill = new Quill('#quillEditor', {
        theme: 'snow',
        placeholder: 'Tuliskan isi berita atau artikel kearsipan di sini...',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                [{ 'align': [] }],
                ['link', 'image', 'blockquote', 'code-block'],
                ['clean']
            ]
        }
    });

    const form = document.getElementById('postForm');
    const contentInput = document.getElementById('contentInput');

    form.addEventListener('submit', function(e) {
        contentInput.value = quill.root.innerHTML;
        if (quill.getText().trim().length === 0) {
            e.preventDefault();
            alert('Isi konten artikel tidak boleh kosong!');
        }
    });
});
</script>
@endpush
