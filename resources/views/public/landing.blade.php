@extends('layouts.public')

@section('title', 'Beranda | MAHAMERU - Dinas Arpusda Wonosobo')

@push('styles')
<style>
    .archive-landing-card {
        border: 1px solid rgba(0, 0, 0, 0.08);
        border-radius: 1rem;
        background-color: #ffffff;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }
    .archive-landing-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px -8px rgba(0, 0, 0, 0.12), 0 4px 6px -2px rgba(0, 0, 0, 0.04);
        border-color: rgba(2, 132, 199, 0.3);
    }
    .archive-klasifikasi-wrap {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.35;
        min-height: 2.7em;
        max-height: 2.7em;
        word-break: break-word;
        font-size: 0.78rem;
    }
    .archive-desc-clamp {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.45;
        min-height: 4.35em;
        max-height: 4.35em;
        font-size: 0.82rem;
    }
    .post-title-clamp {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.35;
        min-height: 2.7em;
        max-height: 2.7em;
    }
    .post-desc-clamp {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.45;
        min-height: 4.35em;
        max-height: 4.35em;
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="hero-banner text-center mb-5">
    <div class="container py-4">
        <span class="badge bg-white text-primary px-3 py-2 rounded-pill fw-semibold mb-3 shadow-sm">
            <i class="bi bi-patch-check-fill me-1"></i> Pelayanan Arsip Digital Resmi
        </span>
        <h1 class="display-5 fw-extrabold mb-3">Selamat Datang di MAHAMERU</h1>
        <p class="lead mb-4 mx-auto" style="max-width: 650px; opacity: 0.95;">
            Manajemen Arsip Hasil Alih Media Baru — Telusuri khazanah arsip sejarah dan dokumen publik Kabupaten Wonosobo secara transparan dan mudah.
        </p>

        <!-- Search Bar -->
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9">
                <form action="{{ route('katalog.index') }}" method="GET" class="bg-white p-2 rounded-pill shadow-lg d-flex align-items-center">
                    <i class="bi bi-search text-muted ms-3 fs-5"></i>
                    <input type="text" name="q" class="form-control border-0 shadow-none ps-3" placeholder="Ketik kata kunci arsip, nomor, atau pencipta...">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                        Cari Arsip
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Metrik Statistik -->
<div class="container mb-5">
    <div class="row g-4 justify-content-center">
        <div class="col-md-4 col-sm-6">
            <div class="card card-custom p-4 text-center bg-white shadow-sm">
                <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 56px; height: 56px;">
                    <i class="bi bi-archive-fill fs-4"></i>
                </div>
                <h3 class="fw-bold mb-1">{{ number_format($totalArsip, 0, ',', '.') }}</h3>
                <span class="text-muted small">Arsip Publik Tersedia</span>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="card card-custom p-4 text-center bg-white shadow-sm">
                <div class="rounded-circle bg-info-subtle text-info d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 56px; height: 56px;">
                    <i class="bi bi-eye-fill fs-4"></i>
                </div>
                <h3 class="fw-bold mb-1">{{ number_format($totalViewers, 0, ',', '.') }}</h3>
                <span class="text-muted small">Total Pembaca / Viewers</span>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="card card-custom p-4 text-center bg-white shadow-sm">
                <div class="rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 56px; height: 56px;">
                    <i class="bi bi-people-fill fs-4"></i>
                </div>
                <h3 class="fw-bold mb-1">{{ number_format($totalVisitor, 0, ',', '.') }}</h3>
                <span class="text-muted small">Pengunjung Buku Tamu</span>
            </div>
        </div>
    </div>
</div>

<!-- Arsip Hari Ini -->
<div class="container mb-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1"><i class="bi bi-calendar-event text-primary me-2"></i> Arsip Hari Ini</h4>
            <p class="text-muted small mb-0">Dokumen dan peristiwa bersejarah yang tercatat pada tanggal hari ini ({{ now()->translatedFormat('d F') }}).</p>
        </div>
        <a href="{{ route('katalog.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
            Lihat Semua Arsip <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    @if($arsipHariIni->isNotEmpty())
        <div class="row g-4">
            @foreach($arsipHariIni as $item)
                <div class="col-lg-3 col-md-6 d-flex">
                    <div class="card archive-landing-card w-100 bg-white shadow-sm overflow-hidden d-flex flex-column">
                        @php
                            $firstLampiran = $item->lampirans->first();
                            $isImg = $firstLampiran && ($firstLampiran->is_image || str_starts_with($firstLampiran->mime_type ?? '', 'image/'));
                        @endphp
                        <div class="position-relative bg-light d-flex align-items-center justify-content-center text-muted" style="height: 180px; overflow: hidden;">
                            @if($isImg)
                                <img src="{{ route('katalog.thumb', ['lampiran' => $firstLampiran->id, 'w' => 400]) }}" alt="Foto #{{ $item->nomor }}" class="w-100 h-100 object-fit-cover" loading="lazy">
                            @else
                                <div class="text-center p-3">
                                    <i class="bi bi-file-earmark-text text-primary opacity-50" style="font-size: 2.8rem;"></i>
                                    <div class="small mt-1 text-muted fw-medium" style="font-size: 0.75rem;">Naskah Dinas Digital</div>
                                </div>
                            @endif
                            @if($item->lampirans->count() > 0)
                                <span class="badge bg-dark bg-opacity-75 position-absolute bottom-0 end-0 m-2 rounded-pill small" style="backdrop-filter: blur(4px); font-size: 0.68rem;">
                                    <i class="bi {{ $isImg ? 'bi-images' : 'bi-paperclip' }} me-1"></i>{{ $item->lampirans->count() }} Berkas
                                </span>
                            @endif
                        </div>

                        <div class="card-body p-3 d-flex flex-column flex-grow-1">
                            <!-- Baris Kode & Tanggal Arsip -->
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-semibold px-2 py-1 rounded-pill" style="font-size: 0.72rem;">
                                    <i class="bi bi-tag-fill me-1"></i>{{ $item->klasifikasi->kode ?? '000' }}
                                </span>
                                <small class="text-muted text-nowrap" style="font-size: 0.76rem;">
                                    <i class="bi bi-calendar3 me-1"></i>{{ $item->tanggal ? $item->tanggal->translatedFormat('d M Y') : '-' }}
                                </small>
                            </div>

                            <!-- Nama Klasifikasi: Pengemasan Teks Rapi ke Bawah (Wrap Text, Tidak Meluber / Ngeloncok) -->
                            <div class="small text-muted fw-semibold mb-2 archive-klasifikasi-wrap" title="{{ $item->klasifikasi->nama ?? '-' }}">
                                {{ $item->klasifikasi->nama ?? 'Klasifikasi Umum' }}
                            </div>

                            <!-- Nomor Arsip -->
                            <h6 class="fw-bold mb-2 text-dark" style="font-size: 0.95rem;">
                                <a href="{{ route('katalog.show', $item->id) }}" class="text-decoration-none text-dark hover-primary d-inline-flex align-items-center gap-1">
                                    <span class="text-primary fw-bolder">#</span><span>{{ $item->nomor ?: 'Dokumen Arsip' }}</span>
                                </a>
                            </h6>

                            <!-- Ringkasan Informasi Arsip (Ketinggian Rata Presisi) -->
                            <p class="text-secondary small mb-3 flex-grow-1 archive-desc-clamp" title="{{ $item->informasi }}">
                                {{ $item->informasi }}
                            </p>

                            <!-- Footer Kartu: Pencipta & Tombol Detail Selalu di Posisi Bawah Sama Rata -->
                            <div class="border-top pt-2 mt-auto d-flex align-items-center justify-content-between gap-2">
                                <small class="text-muted text-truncate" style="max-width: 60%; font-size: 0.76rem;" title="{{ $item->pencipta ?? 'Pemerintah Kab. Wonosobo' }}">
                                    <i class="bi bi-building me-1"></i>{{ $item->pencipta ?? 'Pemkab Wonosobo' }}
                                </small>
                                <a href="{{ route('katalog.show', $item->id) }}" class="btn btn-outline-primary btn-sm rounded-pill px-2.5 py-1 fw-semibold text-nowrap" style="font-size: 0.75rem;">
                                    Detail <i class="bi bi-arrow-right ms-0.5"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="card border-0 bg-white p-5 text-center shadow-sm rounded-4">
            <i class="bi bi-calendar-x text-muted fs-1 mb-2"></i>
            <h6 class="fw-bold text-dark">Belum Ada Catatan Arsip Hari Ini</h6>
            <p class="text-muted small mb-3">Jelajahi seluruh koleksi dokumen arsip daerah melalui katalog pencarian lengkap.</p>
            <div>
                <a href="{{ route('katalog.index') }}" class="btn btn-primary btn-sm rounded-pill px-4">Buka Katalog Arsip</a>
            </div>
        </div>
    @endif
</div>

<!-- Berita & Artikel Kearsipan Terkini -->
@if(isset($latestPosts) && $latestPosts->isNotEmpty())
<div class="container mb-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1"><i class="bi bi-newspaper text-primary me-2"></i> Berita & Artikel Kearsipan</h4>
            <p class="text-muted small mb-0">Rilis kegiatan alih media, kabar kearsipan, dan edukasi sejarah daerah Wonosobo.</p>
        </div>
    </div>

    <div class="row g-4">
        @foreach($latestPosts as $post)
            <div class="col-lg-3 col-md-6 d-flex">
                <div class="card card-custom w-100 h-100 bg-white overflow-hidden shadow-sm d-flex flex-column">
                    @if($post->thumbnail)
                        <img src="{{ asset($post->thumbnail) }}" alt="{{ $post->title }}" class="card-img-top object-fit-cover" style="height: 160px;">
                    @else
                        <div class="bg-primary-subtle d-flex align-items-center justify-content-center text-primary" style="height: 160px;">
                            <i class="bi bi-newspaper fs-1"></i>
                        </div>
                    @endif
                    <div class="card-body p-3 d-flex flex-column flex-grow-1">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge bg-primary-subtle text-primary border" style="font-size: 0.68rem;">{{ $post->category }}</span>
                            <small class="text-muted" style="font-size: 0.72rem;">{{ $post->created_at->translatedFormat('d M Y') }}</small>
                        </div>
                        <h6 class="fw-bold text-dark mb-2 lh-sm post-title-clamp" title="{{ $post->title }}">
                            <a href="{{ route('posts.show', $post->slug) }}" class="text-decoration-none text-dark hover-primary">
                                {{ $post->title }}
                            </a>
                        </h6>
                        <p class="text-muted small mb-3 flex-grow-1 post-desc-clamp" style="font-size: 0.8rem;">
                            {{ $post->excerpt }}
                        </p>
                        <a href="{{ route('posts.show', $post->slug) }}" class="btn btn-outline-primary btn-sm rounded-pill mt-auto fw-semibold">
                            Baca Selengkapnya &rarr;
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

<!-- Kode Klasifikasi & Buku Tamu Section -->
<div class="container mb-5">
    <div class="row g-4">
        <!-- Master Klasifikasi Populer -->
        <div class="col-lg-6">
            <div class="card card-custom bg-white p-4 h-100 shadow-sm">
                <h5 class="fw-bold mb-3"><i class="bi bi-folder-check text-primary me-2"></i> Kategori Kode Klasifikasi</h5>
                <p class="text-muted small mb-4">Pengelompokan arsip menurut tata naskah dinas dan fungsi kearsipan daerah.</p>

                <div class="list-group list-group-flush">
                    @foreach($topKlasifikasi as $k)
                        <a href="{{ route('katalog.index', ['klasifikasi' => $k->id]) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0 py-3 border-bottom">
                            <div>
                                <span class="badge bg-secondary-subtle text-secondary me-2 fw-bold">{{ $k->kode }}</span>
                                <span class="fw-semibold text-dark">{{ $k->nama }}</span>
                            </div>
                            <span class="badge bg-primary rounded-pill">{{ $k->arsips_count }} berkas</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Kartu Pelayanan Informasi & Status Tamu -->
        <div class="col-lg-6">
            <div class="card card-custom bg-white p-4 h-100 shadow-sm d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-person-check-fill text-success me-2"></i> Status Kunjungan Anda
                        </h5>
                        @if(session('guest_checked_in') || request()->hasCookie('mahameru_guest'))
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill small">
                                <i class="bi bi-patch-check-fill me-1"></i> Terverifikasi
                            </span>
                        @elseif(auth()->check())
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill small">
                                <i class="bi bi-shield-lock-fill me-1"></i> Akses Internal
                            </span>
                        @endif
                    </div>

                    <div class="p-3 bg-light rounded-3 mb-4">
                        <div class="small text-muted mb-1">Identitas Kunjungan Saat Ini:</div>
                        <div class="fw-bold text-dark fs-5">
                            @auth
                                {{ auth()->user()->name }} <small class="text-primary fw-normal fs-6">(Pegawai/Petugas)</small>
                            @else
                                {{ session('guest_name', request()->cookie('mahameru_guest_name', 'Tamu Terdaftar')) }}
                            @endauth
                        </div>
                        <small class="text-muted d-block mt-1">
                            Akses penelusuran katalog arsip dan unduhan dokumen digital telah aktif.
                        </small>
                    </div>

                    <h6 class="fw-bold text-dark mb-2">Butuh Dokumen Fisik atau Bantuan Riset?</h6>
                    <p class="text-muted small mb-3">
                        Apabila naskah yang Anda butuhkan belum dipublikasikan secara umum atau membutuhkan salinan legalisir resmi, Anda dapat mengajukan permohonan melalui modul aduan.
                    </p>
                </div>

                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('aduan.create') }}" class="btn btn-primary rounded-pill py-2 fw-semibold shadow-sm">
                        <i class="bi bi-chat-left-dots-fill me-2"></i> Buat Permohonan / Aduan Baru
                    </a>
                    <div class="d-flex gap-2">
                        <a href="{{ route('katalog.index') }}" class="btn btn-outline-primary rounded-pill py-2 w-100 fw-semibold">
                            <i class="bi bi-search me-1"></i> Buka Katalog
                        </a>
                        @guest
                            <form action="{{ route('guestbook.reset') }}" method="POST" class="w-100">
                                @csrf
                                <button type="submit" class="btn btn-outline-secondary rounded-pill py-2 w-100 fw-semibold" title="Ganti identitas buku tamu">
                                    <i class="bi bi-arrow-repeat me-1"></i> Ganti Tamu
                                </button>
                            </form>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
