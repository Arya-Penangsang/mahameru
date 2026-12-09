@extends('layouts.public')

@section('title', $post->title . ' | MAHAMERU')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item text-muted">Berita Kearsipan</li>
            <li class="breadcrumb-item active text-truncate" style="max-width: 250px;" aria-current="page">{{ $post->title }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Main Article Content -->
        <div class="col-lg-8">
            <article class="card card-custom p-4 p-md-5 bg-white">
                <div class="mb-3">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill small fw-semibold">
                        {{ $post->category }}
                    </span>
                </div>

                <h2 class="fw-bold text-dark mb-3 lh-sm">{{ $post->title }}</h2>

                <div class="d-flex align-items-center gap-3 text-muted small pb-3 mb-4 border-bottom">
                    <span><i class="bi bi-person-fill text-primary me-1"></i> {{ $post->user->name ?? 'Admin Arpusda' }}</span>
                    <span>&bull;</span>
                    <span><i class="bi bi-calendar3 text-primary me-1"></i> {{ $post->published_at ? $post->published_at->translatedFormat('d F Y') : $post->created_at->translatedFormat('d F Y') }}</span>
                    <span>&bull;</span>
                    <span><i class="bi bi-eye-fill text-primary me-1"></i> {{ number_format($post->views_count, 0, ',', '.') }} Pembaca</span>
                </div>

                @if($post->thumbnail)
                    <div class="mb-4 overflow-hidden rounded-4 shadow-sm">
                        <img src="{{ asset($post->thumbnail) }}" alt="{{ $post->title }}" class="img-fluid w-100 object-fit-cover" style="max-height: 420px;">
                    </div>
                @endif

                <div class="article-body lh-lg text-dark fs-6" style="line-height: 1.8;">
                    {!! $post->content !!}
                </div>

                <hr class="my-4">

                <div class="d-flex align-items-center justify-content-between">
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        &larr; Kembali ke Beranda
                    </a>
                    <div class="small text-muted">
                        Bagikan:
                        <a href="https://wa.me/?text={{ urlencode($post->title . ' ' . url()->current()) }}" target="_blank" class="btn btn-sm btn-outline-success rounded-circle p-1 ms-1" style="width: 28px; height: 28px;">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                        <a href="https://facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-circle p-1 ms-1" style="width: 28px; height: 28px;">
                            <i class="bi bi-facebook"></i>
                        </a>
                    </div>
                </div>
            </article>
        </div>

        <!-- Sidebar Related Articles -->
        <div class="col-lg-4">
            <div class="card card-custom p-4 bg-white mb-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-newspaper text-primary me-2"></i> Berita Lainnya</h6>
                @if($relatedPosts->isNotEmpty())
                    <div class="d-flex flex-column gap-3">
                        @foreach($relatedPosts as $rel)
                            <a href="{{ route('posts.show', $rel->slug) }}" class="text-decoration-none group-hover">
                                <div class="d-flex gap-3 align-items-center">
                                    @if($rel->thumbnail)
                                        <img src="{{ asset($rel->thumbnail) }}" alt="{{ $rel->title }}" class="rounded object-fit-cover flex-shrink-0" style="width: 70px; height: 55px;">
                                    @else
                                        <div class="rounded bg-light flex-shrink-0 d-flex align-items-center justify-content-center text-muted" style="width: 70px; height: 55px;">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <span class="small fw-semibold text-dark d-block lh-sm mb-1">{{ Str::limit($rel->title, 55) }}</span>
                                        <small class="text-muted" style="font-size: 0.72rem;">{{ $rel->created_at->translatedFormat('d M Y') }}</small>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted small mb-0">Belum ada berita lainnya.</p>
                @endif
            </div>

            <!-- Card Bantuan Aduan -->
            <div class="card card-custom p-4 bg-primary text-white">
                <h6 class="fw-bold mb-2"><i class="bi bi-headset me-2"></i> Butuh Informasi Kearsipan?</h6>
                <p class="small opacity-90 mb-3">Ajukan permohonan salinan naskah atau sampaikan aduan pelayanan kearsipan secara online.</p>
                <a href="{{ route('aduan.create') }}" class="btn btn-light btn-sm rounded-pill fw-semibold text-primary px-3">
                    Buka Formulir Aduan &rarr;
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
