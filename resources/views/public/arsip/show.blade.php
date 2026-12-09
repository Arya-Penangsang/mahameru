@extends('layouts.public')

@section('title', 'Detail Arsip #' . ($arsip->nomor ?? $arsip->id) . ' | MAHAMERU')

@section('content')
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('katalog.index') }}" class="text-decoration-none">Katalog Arsip</a></li>
            <li class="breadcrumb-item active">Detail Arsip</li>
        </ol>
    </nav>

    @php
        $imageLampirans = $arsip->lampirans->filter(fn($l) => $l->is_image)->values();
        $docLampirans = $arsip->lampirans->filter(fn($l) => !$l->is_image)->values();
        $totalImages = $imageLampirans->count();
        $totalDocs = $docLampirans->count();
    @endphp

    <!-- Header Info Arsip -->
    <div class="card card-custom bg-white p-4 shadow-sm mb-4">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
            <span class="badge bg-primary px-3 py-2 rounded-pill text-wrap text-start" style="white-space: normal; line-height: 1.35; max-width: 100%;">
                {{ $arsip->klasifikasi->kode ?? '000' }} - {{ $arsip->klasifikasi->nama ?? 'Umum' }}
            </span>
            <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">
                <i class="bi bi-globe me-1"></i> Publikasi Umum
            </span>
            @if($totalImages > 0)
                <span class="badge bg-info-subtle text-info px-3 py-2 rounded-pill">
                    <i class="bi bi-images me-1"></i> {{ $totalImages }} Foto Terlampir
                </span>
            @endif
            <span class="text-muted small ms-auto">
                <i class="bi bi-eye me-1"></i> {{ number_format($arsip->viewers_count, 0, ',', '.') }} kali dilihat
            </span>
        </div>

        <h2 class="fw-bold mb-2 text-dark">
            Nomor Arsip: {{ $arsip->nomor ?? 'Tidak Bernomor' }}
        </h2>
        <p class="text-muted mb-0">
            <i class="bi bi-building me-1"></i> {{ $arsip->pencipta ?? 'Pemerintah Kabupaten Wonosobo' }}
            @if($arsip->tanggal)
                <span class="mx-2">&bull;</span>
                <i class="bi bi-calendar3 me-1"></i> {{ $arsip->tanggal->translatedFormat('d F Y') }}
            @endif
        </p>
    </div>

    <!-- TAMPILAN FOTO UTAMA & GALERI VISUAL (JIKA ADA FOTO) -->
    @if($totalImages > 0)
        <div class="card card-custom bg-white p-4 shadow-sm mb-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div>
                    <h5 class="fw-bold text-dark mb-0">
                        <i class="bi bi-camera-fill text-primary me-2"></i> Galeri Foto Arsip
                    </h5>
                    <small class="text-muted">Klik pada foto atau thumbnail di bawah untuk menampilkan gambar.</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span id="galleryCounter" class="badge bg-secondary-subtle text-dark px-3 py-2 rounded-pill">
                        Foto 1 dari {{ $totalImages }}
                    </span>
                    <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3" onclick="openFullscreenModal()">
                        <i class="bi bi-arrows-fullscreen me-1"></i> Layar Penuh
                    </button>
                    <a id="btnDownloadCurrent" href="{{ route('katalog.download', $imageLampirans[0]->id) }}" class="btn btn-primary btn-sm rounded-pill px-3" target="_blank">
                        <i class="bi bi-download me-1"></i> Unduh Foto Ini
                    </a>
                </div>
            </div>

            <!-- Viewer Utama Foto -->
            <div class="position-relative bg-dark rounded-4 overflow-hidden d-flex align-items-center justify-content-center mb-3" style="min-height: 440px; max-height: 580px;">
                <img id="mainGalleryImage" 
                     src="{{ route('katalog.preview', $imageLampirans[0]->id) }}" 
                     alt="{{ $imageLampirans[0]->original_name }}" 
                     class="img-fluid rounded-3" 
                     style="max-height: 560px; object-fit: contain; cursor: pointer; transition: opacity 0.2s ease-in-out;"
                     onclick="openFullscreenModal()"
                     title="Klik untuk memperbesar gambar">

                <!-- Tombol Navigasi Kiri / Kanan Foto -->
                @if($totalImages > 1)
                    <button class="btn btn-light bg-white bg-opacity-75 shadow-sm rounded-circle position-absolute start-0 top-50 translate-middle-y ms-3 p-2" 
                            style="width: 44px; height: 44px;" 
                            onclick="prevPhoto()" 
                            aria-label="Foto Sebelumnya">
                        <i class="bi bi-chevron-left fs-5"></i>
                    </button>
                    <button class="btn btn-light bg-white bg-opacity-75 shadow-sm rounded-circle position-absolute end-0 top-50 translate-middle-y me-3 p-2" 
                            style="width: 44px; height: 44px;" 
                            onclick="nextPhoto()" 
                            aria-label="Foto Selanjutnya">
                        <i class="bi bi-chevron-right fs-5"></i>
                    </button>
                @endif

                <!-- Caption Banner Bawah Foto -->
                <div class="position-absolute bottom-0 start-0 end-0 bg-dark bg-opacity-75 text-white p-2 px-3 d-flex align-items-center justify-content-between">
                    <span id="mainImageCaption" class="small text-truncate" style="max-width: 80%;">
                        {{ $imageLampirans[0]->original_name }}
                    </span>
                    <small class="text-white-50"><i class="bi bi-zoom-in me-1"></i> Klik untuk zoom</small>
                </div>
            </div>

            <!-- Strip Thumbnail Foto -->
            <div class="row row-cols-3 row-cols-sm-4 row-cols-md-6 row-cols-lg-8 g-2" id="thumbnailGrid">
                @foreach($imageLampirans as $idx => $img)
                    <div class="col">
                        <div class="card h-100 border-2 rounded-3 overflow-hidden photo-thumb-card {{ $idx === 0 ? 'border-primary shadow-sm' : 'border-transparent' }}" 
                             style="cursor: pointer; transition: transform 0.15s ease-in-out;" 
                             id="thumb-card-{{ $idx }}"
                             onclick="selectPhoto({{ $idx }})">
                            <img src="{{ route('katalog.preview', $img->id) }}" 
                                 class="card-img-top" 
                                 alt="{{ $img->original_name }}" 
                                 style="height: 75px; object-fit: cover;"
                                 loading="lazy">
                            <div class="card-footer bg-light p-1 text-center small text-muted text-truncate" style="font-size: 0.72rem;">
                                #{{ $idx + 1 }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="row g-4">
        <!-- Kolom Kiri: Ringkasan & Metadata Kearsipan -->
        <div class="col-lg-{{ $totalDocs > 0 ? '8' : '12' }}">
            <div class="card card-custom bg-white p-4 shadow-sm mb-4">
                <div class="mb-4">
                    <h6 class="fw-bold text-muted text-uppercase small" style="letter-spacing: 0.05em;">Ringkasan Informasi</h6>
                    <div class="p-3 bg-light rounded-3 text-secondary lh-base" style="white-space: pre-line;">
                        {{ $arsip->informasi }}
                    </div>
                </div>

                <!-- Metadata Table -->
                <h6 class="fw-bold text-muted text-uppercase small mb-2" style="letter-spacing: 0.05em;">Metadata Kearsipan</h6>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped small align-middle mb-0">
                        <tbody>
                            <tr>
                                <th style="width: 30%;" class="bg-light">Instansi Pencipta</th>
                                <td>{{ $arsip->pencipta ?? 'Pemerintah Kabupaten Wonosobo' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Tanggal Naskah</th>
                                <td>{{ $arsip->tanggal ? $arsip->tanggal->translatedFormat('d F Y') : '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Kategori Klasifikasi</th>
                                <td>{{ $arsip->klasifikasi->kode ?? '-' }} &mdash; {{ $arsip->klasifikasi->nama ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Tingkat Perkembangan</th>
                                <td>Asli / Salinan Sah Hasil Alih Media</td>
                            </tr>
                            @if($arsip->keterangan_fisik)
                            <tr>
                                <th class="bg-light">Lokasi Simpan Fisik</th>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary border px-2.5 py-1">
                                        <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                        {{ $arsip->keterangan_fisik }}
                                    </span>
                                </td>
                            </tr>
                            @endif
                            <tr>
                                <th class="bg-light">Jumlah Dokumen Digital</th>
                                <td>{{ $arsip->lampirans->count() }} berkas terdaftar</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Lampiran Dokumen Non-Foto (Jika ada berkas PDF / Naskah) -->
        @if($totalDocs > 0)
            <div class="col-lg-4">
                <div class="card card-custom bg-white p-4 shadow-sm mb-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-file-earmark-pdf text-danger me-2"></i> Dokumen & Naskah</h5>
                    <p class="text-muted small mb-3">Berkas dokumen PDF atau arsip naskah yang terlampir:</p>

                    <div class="list-group list-group-flush mb-3">
                        @foreach($docLampirans as $doc)
                            <div class="list-group-item px-0 py-3 border-bottom d-flex align-items-center justify-content-between gap-2">
                                <div class="d-flex align-items-center gap-2 overflow-hidden">
                                    <i class="bi bi-file-earmark-pdf-fill fs-3 text-danger flex-shrink-0"></i>
                                    <div class="overflow-hidden">
                                        <div class="fw-semibold text-truncate small" title="{{ $doc->original_name }}">
                                            {{ $doc->original_name }}
                                        </div>
                                        <small class="text-muted">{{ number_format($doc->file_size / 1024, 1) }} KB</small>
                                    </div>
                                </div>
                                <div class="d-flex gap-1 flex-shrink-0">
                                    <a href="{{ route('katalog.preview', $doc->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-2" target="_blank" title="Lihat">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('katalog.download', $doc->id) }}" class="btn btn-sm btn-primary rounded-pill px-2" target="_blank" title="Unduh">
                                        <i class="bi bi-download"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="p-3 bg-light rounded-3 small text-muted">
                        <i class="bi bi-shield-check text-success me-1"></i> Berkas telah dipindai aman oleh sistem MAHAMERU.
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Tombol Kembali -->
    <div class="text-center mt-3 mb-4">
        <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog Arsip
        </a>
    </div>
</div>

<!-- MODAL LIGHTBOX / FULLSCREEN FOTO -->
@if($totalImages > 0)
<div class="modal fade" id="fullscreenPhotoModal" tabindex="-1" aria-labelledby="fullscreenPhotoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen modal-dialog-centered">
        <div class="modal-content bg-dark text-white border-0">
            <div class="modal-header border-0 pb-0 bg-dark bg-opacity-75">
                <h6 class="modal-title fw-semibold text-truncate" id="modalPhotoTitle">
                    {{ $imageLampirans[0]->original_name }}
                </h6>
                <div class="d-flex align-items-center gap-2 ms-auto">
                    <span id="modalCounter" class="badge bg-secondary-subtle text-dark px-3 py-2 rounded-pill">
                        Foto 1 / {{ $totalImages }}
                    </span>
                    <a id="modalDownloadBtn" href="{{ route('katalog.download', $imageLampirans[0]->id) }}" class="btn btn-sm btn-primary rounded-pill px-3" target="_blank">
                        <i class="bi bi-download me-1"></i> Unduh Resolusi Penuh
                    </a>
                    <button type="button" class="btn btn-outline-light btn-sm rounded-circle p-2" style="width: 36px; height: 36px;" data-bs-dismiss="modal" aria-label="Close">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>
            <div class="modal-body d-flex align-items-center justify-content-center p-0 position-relative">
                <img id="modalPhotoImage" 
                     src="{{ route('katalog.preview', $imageLampirans[0]->id) }}" 
                     alt="{{ $imageLampirans[0]->original_name }}" 
                     class="img-fluid" 
                     style="max-height: 85vh; max-width: 95vw; object-fit: contain;">

                @if($totalImages > 1)
                    <button class="btn btn-outline-light position-absolute start-0 top-50 translate-middle-y ms-3 rounded-circle p-2" 
                            style="width: 50px; height: 50px;" 
                            onclick="prevPhoto()">
                        <i class="bi bi-chevron-left fs-4"></i>
                    </button>
                    <button class="btn btn-outline-light position-absolute end-0 top-50 translate-middle-y me-3 rounded-circle p-2" 
                            style="width: 50px; height: 50px;" 
                            onclick="nextPhoto()">
                        <i class="bi bi-chevron-right fs-4"></i>
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

@php
    $photoData = $imageLampirans->map(function($img) {
        return [
            'id' => $img->id,
            'title' => $img->original_name,
            'preview_url' => route('katalog.preview', $img->id),
            'download_url' => route('katalog.download', $img->id),
        ];
    })->values();
@endphp

<script>
    const photoData = {!! json_encode($photoData) !!};

    let currentPhotoIndex = 0;
    const totalPhotos = photoData.length;

    function selectPhoto(index) {
        if (index < 0 || index >= totalPhotos) return;

        currentPhotoIndex = index;
        const photo = photoData[currentPhotoIndex];

        // Update Gambar Utama
        const mainImg = document.getElementById('mainGalleryImage');
        mainImg.style.opacity = '0.3';
        setTimeout(() => {
            mainImg.src = photo.preview_url;
            mainImg.alt = photo.title;
            mainImg.style.opacity = '1';
        }, 120);

        // Update Text & Link
        document.getElementById('mainImageCaption').innerText = photo.title;
        document.getElementById('galleryCounter').innerText = `Foto ${currentPhotoIndex + 1} dari ${totalPhotos}`;
        document.getElementById('btnDownloadCurrent').href = photo.download_url;

        // Update Modal juga
        document.getElementById('modalPhotoImage').src = photo.preview_url;
        document.getElementById('modalPhotoTitle').innerText = photo.title;
        document.getElementById('modalCounter').innerText = `Foto ${currentPhotoIndex + 1} / ${totalPhotos}`;
        document.getElementById('modalDownloadBtn').href = photo.download_url;

        // Update Active Thumbnail Border
        for (let i = 0; i < totalPhotos; i++) {
            const card = document.getElementById(`thumb-card-${i}`);
            if (card) {
                if (i === currentPhotoIndex) {
                    card.classList.add('border-primary', 'shadow-sm');
                    card.classList.remove('border-transparent');
                } else {
                    card.classList.remove('border-primary', 'shadow-sm');
                    card.classList.add('border-transparent');
                }
            }
        }
    }

    function nextPhoto() {
        let nextIndex = (currentPhotoIndex + 1) % totalPhotos;
        selectPhoto(nextIndex);
    }

    function prevPhoto() {
        let prevIndex = (currentPhotoIndex - 1 + totalPhotos) % totalPhotos;
        selectPhoto(prevIndex);
    }

    function openFullscreenModal() {
        const modal = new bootstrap.Modal(document.getElementById('fullscreenPhotoModal'));
        modal.show();
    }

    // Keyboard navigation (Arrow Left & Arrow Right)
    document.addEventListener('keydown', function(e) {
        if (totalPhotos <= 1) return;
        if (e.key === 'ArrowRight') nextPhoto();
        if (e.key === 'ArrowLeft') prevPhoto();
    });
</script>

<style>
    .photo-thumb-card:hover {
        transform: translateY(-2px);
        border-color: #0d6efd !important;
    }
</style>
@endif
@endsection
