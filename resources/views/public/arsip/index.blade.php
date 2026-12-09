@extends('layouts.public')

@section('title', 'Katalog Pencarian Arsip | MAHAMERU')

@push('styles')
<style>
    .archive-card {
        border: 1px solid rgba(0, 0, 0, 0.08);
        border-radius: 1rem;
        background-color: #ffffff;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }
    .archive-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px -8px rgba(0, 0, 0, 0.12), 0 4px 6px -2px rgba(0, 0, 0, 0.04);
        border-color: rgba(2, 132, 199, 0.3);
    }
    .archive-thumb-wrap {
        height: 185px;
        position: relative;
        background-color: #f1f5f9;
        overflow: hidden;
        border-top-left-radius: 1rem;
        border-top-right-radius: 1rem;
    }
    .archive-thumb-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }
    .archive-card:hover .archive-thumb-img {
        transform: scale(1.04);
    }
    .archive-clamp-text {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.45;
        min-height: 4.35em;
        max-height: 4.35em;
        font-size: 0.84rem;
    }
    .table-archive-thumb {
        width: 56px;
        height: 56px;
        border-radius: 0.65rem;
        object-fit: cover;
        background-color: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    [data-bs-theme="dark"] .archive-card {
        background-color: #111827;
        border-color: #1f2937;
    }
    [data-bs-theme="dark"] .archive-card:hover {
        border-color: #0284c7;
        box-shadow: 0 12px 24px -8px rgba(0, 0, 0, 0.5);
    }
    [data-bs-theme="dark"] .archive-thumb-wrap,
    [data-bs-theme="dark"] .table-archive-thumb {
        background-color: #1e293b;
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item active">Katalog Arsip</li>
        </ol>
    </nav>

    <!-- Header Section -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1 text-dark">Katalog Arsip Publik</h3>
            <p class="text-muted small mb-0">Temukan dokumen, foto bersejarah, dan naskah dinas resmi Kabupaten Wonosobo.</p>
        </div>
    </div>

    <!-- Filter Bar Card -->
    <div class="card card-custom bg-white p-3 mb-4 shadow-sm">
        <form action="{{ route('katalog.index') }}" method="GET" class="row g-2 align-items-end" id="filterKatalogForm">
            <!-- Hidden view parameter -->
            <input type="hidden" name="view" id="filterViewInput" value="{{ request('view', 'grid') }}">

            <div class="col-lg-5 col-md-12">
                <label class="form-label small fw-semibold text-muted mb-1">Kata Kunci</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="q" class="form-control" placeholder="Cari nomor, informasi, pencipta..." value="{{ request('q') }}">
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <label class="form-label small fw-semibold text-muted mb-1">Kode Klasifikasi</label>
                <select name="klasifikasi" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($klasifikasis as $k)
                        <option value="{{ $k->id }}" {{ request('klasifikasi') == $k->id ? 'selected' : '' }}>
                            {{ $k->kode }} - {{ $k->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2 col-md-4">
                <label class="form-label small fw-semibold text-muted mb-1">Tahun Arsip</label>
                <input type="number" name="tahun" class="form-control" placeholder="Contoh: 2024" value="{{ request('tahun') }}">
            </div>
            <div class="col-lg-1 col-md-2">
                <button type="submit" class="btn btn-primary w-100 fw-semibold">
                    Filter
                </button>
            </div>
        </form>
    </div>

    @if($arsips->isNotEmpty())
        <!-- Toolbar Kontrol: Total Arsip & Switcher Opsi Tampilan (Grid / Daftar) -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 px-1">
            <div class="small text-muted">
                Menampilkan <strong>{{ $arsips->firstItem() ?? 0 }} - {{ $arsips->lastItem() ?? 0 }}</strong> dari <strong>{{ number_format($arsips->total(), 0, ',', '.') }}</strong> arsip publik
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="small text-muted d-none d-sm-inline">Tampilan:</span>
                <div class="btn-group p-0.5 bg-white border rounded-pill shadow-sm" role="group" aria-label="Pilih Opsi Tampilan">
                    <button type="button" class="btn btn-sm rounded-pill px-3 d-flex align-items-center gap-1.5 {{ request('view', 'grid') === 'grid' ? 'btn-primary' : 'btn-light text-muted' }}" id="btnViewGrid" onclick="switchKatalogView('grid')" title="Tampilan Kartu (Grid)">
                        <i class="bi bi-grid-fill"></i>
                        <span class="small fw-semibold">Grid</span>
                    </button>
                    <button type="button" class="btn btn-sm rounded-pill px-3 d-flex align-items-center gap-1.5 {{ request('view') === 'list' ? 'btn-primary' : 'btn-light text-muted' }}" id="btnViewList" onclick="switchKatalogView('list')" title="Tampilan Daftar (Tabel)">
                        <i class="bi bi-list-ul"></i>
                        <span class="small fw-semibold">Daftar</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- 1. TAMPILAN GRID (KARTU MODERN DENGAN PREVIEW GAMBAR) -->
        <div id="katalogGridView" class="{{ request('view') === 'list' ? 'd-none' : '' }}">
            <div class="row g-4 mb-4">
                @foreach($arsips as $item)
                    @php
                        $firstLampiran = $item->lampirans->first();
                        $isImg = $firstLampiran && ($firstLampiran->is_image || str_starts_with($firstLampiran->mime_type ?? '', 'image/'));
                    @endphp
                    <div class="col-lg-4 col-md-6 d-flex">
                        <div class="archive-card w-100 h-100 d-flex flex-column overflow-hidden">
                            <!-- Visual Thumbnail / Cover -->
                            <div class="archive-thumb-wrap">
                                @if($isImg)
                                    <img src="{{ route('katalog.thumb', ['lampiran' => $firstLampiran->id, 'w' => 400]) }}" alt="Foto {{ $item->nomor }}" class="archive-thumb-img" loading="lazy">
                                @else
                                    <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-muted">
                                        <i class="bi bi-file-earmark-text text-primary opacity-50" style="font-size: 3rem;"></i>
                                        <span class="small mt-1 text-muted fw-medium" style="font-size: 0.75rem;">Naskah Dinas Digital</span>
                                    </div>
                                @endif

                                <!-- Badge Jumlah Berkas Lampiran -->
                                @if($item->lampirans->count() > 0)
                                    <span class="badge bg-dark bg-opacity-75 position-absolute bottom-0 end-0 m-2 rounded-pill small" style="backdrop-filter: blur(4px); font-size: 0.7rem;">
                                        <i class="bi {{ $isImg ? 'bi-images' : 'bi-paperclip' }} me-1"></i>{{ $item->lampirans->count() }} Berkas
                                    </span>
                                @endif
                            </div>

                            <!-- Card Body -->
                            <div class="card-body d-flex flex-column p-3 p-xl-4 flex-grow-1">
                                <!-- Baris Klasifikasi & Tanggal (Pengemasan Rapi & Ergonomis) -->
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-semibold px-2 py-1 rounded-pill" style="font-size: 0.72rem;">
                                        <i class="bi bi-tag-fill me-1"></i>{{ $item->klasifikasi->kode ?? '000' }}
                                    </span>
                                    <small class="text-muted text-nowrap" style="font-size: 0.76rem;">
                                        <i class="bi bi-calendar3 me-1"></i>{{ $item->tanggal ? $item->tanggal->translatedFormat('d M Y') : '-' }}
                                    </small>
                                </div>

                                <!-- Nama Kategori Klasifikasi (Wrap Text Rapi Ke Bawah, Tidak Meluber / Ngeloncok) -->
                                <div class="small text-muted fw-semibold mb-2 text-wrap" style="font-size: 0.78rem; line-height: 1.35; min-height: 2.7em; max-height: 2.7em; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; word-break: break-word;" title="{{ $item->klasifikasi->nama ?? '-' }}">
                                    {{ $item->klasifikasi->nama ?? 'Klasifikasi Umum' }}
                                </div>

                                <!-- Nomor Arsip -->
                                <h6 class="fw-bold mb-2 text-dark" style="font-size: 1.05rem;">
                                    <a href="{{ route('katalog.show', $item->id) }}" class="text-decoration-none text-dark hover-primary d-inline-flex align-items-center gap-1">
                                        <span class="text-primary fw-bolder">#</span><span>{{ $item->nomor ?: 'Dokumen Arsip' }}</span>
                                    </a>
                                </h6>

                                <!-- Uraian Informasi Dokumen -->
                                <p class="text-secondary small mb-3 flex-grow-1 archive-clamp-text" title="{{ $item->informasi }}">
                                    {{ $item->informasi }}
                                </p>

                                <!-- Footer Kartu: Pencipta & Tombol Aksi -->
                                <div class="border-top pt-3 mt-auto d-flex align-items-center justify-content-between gap-2">
                                    <small class="text-muted d-flex align-items-center gap-1 text-truncate" style="max-width: 55%;" title="{{ $item->pencipta }}">
                                        <i class="bi bi-building"></i>
                                        <span class="text-truncate">{{ $item->pencipta ?? 'Pemkab Wonosobo' }}</span>
                                    </small>
                                    <a href="{{ route('katalog.show', $item->id) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold text-nowrap">
                                        Lihat Berkas <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- 2. TAMPILAN DAFTAR (TABEL / LIST VIEW RESPONSIF SESUAI REQUEST) -->
        <div id="katalogListView" class="{{ request('view') === 'list' ? '' : 'd-none' }}">
            <div class="card card-custom bg-white shadow-sm overflow-hidden mb-4 border">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 75px;" class="ps-3 text-center">Berkas</th>
                                <th style="width: 175px;">Nomor & Tanggal</th>
                                <th style="width: 210px;">Klasifikasi</th>
                                <th>Uraian Informasi Dokumen</th>
                                <th style="width: 180px;">Pencipta Arsip</th>
                                <th style="width: 130px;" class="text-center pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($arsips as $item)
                                @php
                                    $firstLampiran = $item->lampirans->first();
                                    $isImg = $firstLampiran && ($firstLampiran->is_image || str_starts_with($firstLampiran->mime_type ?? '', 'image/'));
                                @endphp
                                <tr>
                                    <!-- Kolom Thumbnail / Berkas -->
                                    <td class="ps-3 text-center">
                                        @if($isImg)
                                            <a href="{{ route('katalog.show', $item->id) }}" class="d-inline-block">
                                                <img src="{{ route('katalog.preview', $firstLampiran->id) }}" alt="{{ $item->nomor }}" class="table-archive-thumb shadow-sm" loading="lazy">
                                            </a>
                                        @else
                                            <div class="table-archive-thumb mx-auto text-primary">
                                                <i class="bi bi-file-earmark-text fs-4 opacity-75"></i>
                                            </div>
                                        @endif
                                    </td>

                                    <!-- Kolom Nomor & Tanggal -->
                                    <td>
                                        <div class="fw-bold text-dark mb-0.5">
                                            <a href="{{ route('katalog.show', $item->id) }}" class="text-decoration-none text-dark hover-primary">
                                                #{{ $item->nomor ?: '-' }}
                                            </a>
                                        </div>
                                        <small class="text-muted d-flex align-items-center gap-1" style="font-size: 0.75rem;">
                                            <i class="bi bi-calendar3"></i> {{ $item->tanggal ? $item->tanggal->translatedFormat('d M Y') : '-' }}
                                        </small>
                                    </td>

                                    <!-- Kolom Klasifikasi -->
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill mb-1" style="font-size: 0.7rem;">
                                            <i class="bi bi-tag-fill me-0.5"></i> {{ $item->klasifikasi->kode ?? '000' }}
                                        </span>
                                        <div class="small text-muted text-wrap" style="max-width: 220px; line-height: 1.35; font-size: 0.78rem;">
                                            {{ $item->klasifikasi->nama ?? '-' }}
                                        </div>
                                    </td>

                                    <!-- Kolom Uraian Informasi -->
                                    <td>
                                        <div class="text-secondary small" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.45;" title="{{ $item->informasi }}">
                                            {{ $item->informasi }}
                                        </div>
                                        @if($item->lampirans->count() > 0)
                                            <div class="mt-1">
                                                <span class="badge bg-light text-muted border" style="font-size: 0.65rem;">
                                                    <i class="bi bi-paperclip me-0.5"></i>{{ $item->lampirans->count() }} lampiran berkas
                                                </span>
                                            </div>
                                        @endif
                                    </td>

                                    <!-- Kolom Pencipta Arsip -->
                                    <td>
                                        <div class="small text-dark fw-medium text-truncate" style="max-width: 170px;" title="{{ $item->pencipta }}">
                                            <i class="bi bi-building me-1 text-muted"></i>{{ $item->pencipta ?? 'Pemkab Wonosobo' }}
                                        </div>
                                    </td>

                                    <!-- Kolom Tombol Aksi -->
                                    <td class="text-center pe-3">
                                        <a href="{{ route('katalog.show', $item->id) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold text-nowrap">
                                            <i class="bi bi-eye me-1"></i> Lihat
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Paginasi Bersih -->
        <div class="d-flex justify-content-center mt-4">
            {{ $arsips->links() }}
        </div>
    @else
        <!-- Keadaan Kosong (Empty State) -->
        <div class="card border-0 bg-white p-5 text-center shadow-sm rounded-4 my-5">
            <i class="bi bi-search text-muted fs-1 mb-2"></i>
            <h5 class="fw-bold">Tidak Ada Arsip Ditemukan</h5>
            <p class="text-muted small mb-3">Coba gunakan kata kunci pencarian yang lebih umum atau kosongkan filter kategori.</p>
            <div>
                <a href="{{ route('katalog.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-4">Reset Pencarian</a>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    // Fungsi Pengalih Tampilan Katalog (Grid vs Daftar)
    function switchKatalogView(mode) {
        const gridView = document.getElementById('katalogGridView');
        const listView = document.getElementById('katalogListView');
        const btnGrid = document.getElementById('btnViewGrid');
        const btnList = document.getElementById('btnViewList');
        const filterInput = document.getElementById('filterViewInput');

        if (!gridView || !listView) return;

        if (mode === 'list') {
            gridView.classList.add('d-none');
            listView.classList.remove('d-none');

            btnList.classList.remove('btn-light', 'text-muted');
            btnList.classList.add('btn-primary');

            btnGrid.classList.remove('btn-primary');
            btnGrid.classList.add('btn-light', 'text-muted');
        } else {
            listView.classList.add('d-none');
            gridView.classList.remove('d-none');

            btnGrid.classList.remove('btn-light', 'text-muted');
            btnGrid.classList.add('btn-primary');

            btnList.classList.remove('btn-primary');
            btnList.classList.add('btn-light', 'text-muted');
        }

        // Simpan preferensi pengguna ke localStorage & update input form
        localStorage.setItem('mahameru_katalog_view', mode);
        if (filterInput) filterInput.value = mode;

        // Perbarui URL tanpa reload agar state tetap terjaga saat share/bookmark
        const url = new URL(window.location.href);
        url.searchParams.set('view', mode);
        window.history.replaceState({}, '', url);
    }

    // Restore preferensi tampilan saat pertama kali halaman dimuat
    document.addEventListener('DOMContentLoaded', function () {
        const urlParams = new URLSearchParams(window.location.search);
        const urlView = urlParams.get('view');
        const savedView = localStorage.getItem('mahameru_katalog_view');

        const activeMode = urlView || savedView || 'grid';
        if (activeMode === 'list') {
            switchKatalogView('list');
        }
    });
</script>
@endpush
