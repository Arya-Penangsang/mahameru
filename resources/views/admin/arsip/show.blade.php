@extends('layouts.admin')

@section('title', 'Detail Arsip #' . ($arsip->nomor ?? $arsip->id))
@section('page_title', 'Informasi Detail Arsip')

@section('content')
<div class="row g-4">
    <!-- Kolom Kiri: Informasi Utama & Pratinjau Galeri (Priviw) -->
    <div class="col-lg-8">
        <!-- Kartu Informasi Detail -->
        <div class="card card-custom bg-white p-4 mb-4 shadow-sm">
            <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge {{ $arsip->level === 'publik' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' }} px-3 py-2 rounded-pill">
                        {{ ucfirst($arsip->level) }}
                    </span>
                    <span class="badge {{ $arsip->status === 'publikasi' ? 'bg-primary' : ($arsip->status === 'sampah' ? 'bg-danger' : 'bg-secondary') }} px-3 py-2 rounded-pill">
                        Status: {{ ucfirst($arsip->status) }}
                    </span>
                </div>
                <div class="btn-group btn-group-sm">
                    <a href="{{ route('admin.arsip.edit', $arsip->id) }}" class="btn btn-outline-primary">
                        <i class="bi bi-pencil me-1"></i> Edit
                    </a>
                    <form action="{{ route('admin.arsip.destroy', $arsip->id) }}" method="POST" onsubmit="return confirm('Pindahkan arsip ini ke sampah?');" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="bi bi-trash me-1"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>

            <h4 class="fw-bold mb-3 text-dark">
                Nomor: {{ $arsip->nomor ?? 'Tanpa Nomor' }}
            </h4>

            <div class="mb-4">
                <h6 class="fw-bold text-muted text-uppercase small" style="letter-spacing: 0.05em;">Ringkasan Informasi</h6>
                <div class="p-3 bg-light rounded-3 text-secondary lh-base" style="white-space: pre-line;">
                    {{ $arsip->informasi }}
                </div>
            </div>

            <h6 class="fw-bold text-muted text-uppercase small mb-2" style="letter-spacing: 0.05em;">Informasi Teknis</h6>
            <table class="table table-bordered table-striped small align-middle mb-0">
                <tbody>
                    <tr>
                        <th style="width: 30%;" class="bg-light">Pencipta Arsip</th>
                        <td>{{ $arsip->pencipta ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Tanggal Dokumen</th>
                        <td>{{ $arsip->tanggal ? $arsip->tanggal->translatedFormat('d F Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Kode Klasifikasi</th>
                        <td>{{ $arsip->klasifikasi->kode ?? '-' }} &mdash; {{ $arsip->klasifikasi->nama ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Lokasi Simpan Fisik</th>
                        <td>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1.5">
                                <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                {{ $arsip->keterangan_fisik ?: 'Boks Standar / Depo Arpusda' }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th class="bg-light">Petugas Perekam</th>
                        <td>{{ $arsip->user->name ?? 'Administrator' }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Jumlah Pembaca Publik</th>
                        <td>{{ number_format($arsip->viewers_count, 0, ',', '.') }} kali dilihat</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Waktu Pembuatan</th>
                        <td>{{ $arsip->created_at->translatedFormat('d F Y, H:i') }} WIB</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Kartu PRATINJAU BERKAS & GALERI FOTO (Priviw) -->
        <div class="card card-custom bg-white p-4 shadow-sm mb-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom pb-3 mb-3">
                <div>
                    <h6 class="fw-bold mb-1 text-dark d-flex align-items-center gap-2">
                        <i class="bi bi-images text-primary fs-5"></i>
                        <span>Pratinjau Berkas & Galeri Lampiran</span>
                    </h6>
                    <small class="text-muted">Cek visual seluruh foto/dokumen untuk mendeteksi berkas yang perlu diunggah ulang.</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    @php
                        $missingCount = $arsip->lampirans->filter(fn($l) => !$l->is_file_exists)->count();
                    @endphp
                    @if($missingCount > 0)
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1.5 rounded-pill small">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $missingCount }} Berkas Hilang
                        </span>
                    @else
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 rounded-pill small">
                            <i class="bi bi-check-circle-fill me-1"></i> Semua Berkas Lengkap
                        </span>
                    @endif
                </div>
            </div>

            @if($arsip->lampirans->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-card-image fs-1 opacity-50 d-block mb-2"></i>
                    <p class="mb-2">Belum ada berkas lampiran yang terdaftar untuk arsip ini.</p>
                    <a href="{{ route('admin.arsip.edit', $arsip->id) }}" class="btn btn-primary btn-sm rounded-pill px-3">
                        <i class="bi bi-upload me-1"></i> Unggah Lampiran Baru
                    </a>
                </div>
            @else
                <div class="row g-3">
                    @foreach($arsip->lampirans as $idx => $lampiran)
                        @php
                            $fileExists = $lampiran->is_file_exists;
                        @endphp
                        <div class="col-md-6 col-xl-4">
                            <div class="card h-100 border {{ $fileExists ? 'border-light-subtle' : 'border-danger border-2 bg-danger-subtle bg-opacity-25' }} rounded-3 overflow-hidden shadow-none">
                                <!-- Area Image Preview -->
                                <div class="position-relative bg-light d-flex align-items-center justify-content-center" style="height: 190px; overflow: hidden;">
                                    @if($lampiran->is_image)
                                        <img src="{{ route('katalog.thumb', ['lampiran' => $lampiran->id, 'w' => 400]) }}" 
                                             alt="{{ $lampiran->original_name }}" 
                                             class="w-100 h-100 object-fit-cover {{ !$fileExists ? 'opacity-75' : '' }}"
                                             loading="lazy">
                                    @elseif($lampiran->is_pdf)
                                        <div class="text-center p-3">
                                            <i class="bi bi-file-earmark-pdf-fill fs-1 text-danger"></i>
                                            <span class="d-block small text-muted mt-1 fw-semibold">Dokumen PDF</span>
                                        </div>
                                    @else
                                        <div class="text-center p-3">
                                            <i class="bi bi-file-earmark-text-fill fs-1 text-secondary"></i>
                                            <span class="d-block small text-muted mt-1 fw-semibold">Berkas Arsip</span>
                                        </div>
                                    @endif

                                    <!-- Status Pill Badge -->
                                    <div class="position-absolute top-0 start-0 m-2">
                                        @if($fileExists)
                                            <span class="badge bg-success bg-opacity-90 shadow-sm" style="font-size: 0.68rem;">
                                                <i class="bi bi-check-circle-fill me-0.5"></i> Fisik Ada
                                            </span>
                                        @else
                                            <span class="badge bg-danger shadow-sm" style="font-size: 0.68rem;">
                                                <i class="bi bi-exclamation-triangle-fill me-0.5"></i> File Hilang (0 KB)
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Fullscreen Lightbox Button -->
                                    <a href="{{ route('katalog.preview', $lampiran->id) }}" target="_blank" class="btn btn-sm btn-dark bg-opacity-75 position-absolute top-0 end-0 m-2 rounded-circle p-0" style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center;" title="Buka Gambar Penuh">
                                        <i class="bi bi-arrows-fullscreen text-white small"></i>
                                    </a>
                                </div>

                                <!-- Card Body: Rincian File & Aksi Cepat -->
                                <div class="card-body p-3 d-flex flex-column justify-content-between">
                                    <div class="mb-2">
                                        <div class="fw-bold text-dark text-truncate small" title="{{ $lampiran->original_name }}">
                                            #{{ $idx + 1 }}. {{ $lampiran->original_name }}
                                        </div>
                                        <div class="d-flex align-items-center gap-1.5 text-muted mt-1" style="font-size: 0.72rem;">
                                            <span class="{{ !$fileExists ? 'text-danger fw-bold' : '' }}">
                                                {{ $fileExists ? number_format($lampiran->file_size / 1024, 1) . ' KB' : '0.0 KB (Kosong)' }}
                                            </span>
                                            <span>&bull;</span>
                                            <span class="text-truncate">{{ $lampiran->mime_type ?: 'image/jpeg' }}</span>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between gap-1 pt-2 border-top">
                                        <a href="{{ route('katalog.download', $lampiran->id) }}" class="btn btn-xs btn-outline-secondary py-1 px-2.5 small" title="Unduh Berkas">
                                            <i class="bi bi-download me-1"></i> Unduh
                                        </a>

                                        <!-- Tombol Re-Upload / Ganti Berkas -->
                                        <button type="button" class="btn btn-xs {{ $fileExists ? 'btn-outline-primary' : 'btn-danger text-white fw-bold shadow-sm' }} py-1 px-2.5 small" data-bs-toggle="modal" data-bs-target="#modalReplace-{{ $lampiran->id }}">
                                            <i class="bi bi-cloud-arrow-up-fill me-1"></i> {{ $fileExists ? 'Ganti' : 'Unggah Ulang' }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Unggah Ulang / Ganti Berkas Spesifik -->
                        <div class="modal fade" id="modalReplace-{{ $lampiran->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <form action="{{ route('admin.arsip.lampiran.replace', $lampiran->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="modal-header {{ $fileExists ? 'bg-primary' : 'bg-danger' }} text-white">
                                            <h6 class="modal-title fw-bold">
                                                <i class="bi bi-cloud-arrow-up-fill me-1.5"></i>
                                                {{ $fileExists ? 'Ganti File Lampiran #' . ($idx + 1) : 'Unggah Ulang Berkas yang Hilang #' . ($idx + 1) }}
                                            </h6>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="alert {{ $fileExists ? 'alert-info' : 'alert-danger' }} py-2 px-3 small mb-3">
                                                <div class="fw-bold mb-1">Target Berkas: {{ $lampiran->original_name }}</div>
                                                @if(!$fileExists)
                                                    <div>Berkas fisik file ini saat ini kosong atau belum ada di server. Silakan pilih file gambar/PDF yang sesuai dari komputer Anda agar arsip ini dapat kembali dilihat oleh publik.</div>
                                                @else
                                                    <div>Mengunggah file baru akan menggantikan fisik berkas lama secara permanen.</div>
                                                @endif
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label small fw-semibold text-dark">Pilih File Pengganti (JPG / JPEG / PNG / PDF): <span class="text-danger">*</span></label>
                                                <input type="file" name="berkas" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                                                <small class="text-muted" style="font-size: 0.72rem;">Ukuran berkas maksimal 25MB.</small>
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-light py-2">
                                            <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn {{ $fileExists ? 'btn-primary' : 'btn-danger fw-bold' }} btn-sm rounded-pill px-4">
                                                <i class="bi bi-upload me-1"></i> Simpan & Unggah Ulang
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Kolom Kanan: Daftar Lampiran & Aksi Cepat -->
    <div class="col-lg-4">
        <div class="card card-custom bg-white p-4 mb-4 shadow-sm">
            <h6 class="fw-bold mb-3 d-flex align-items-center justify-content-between">
                <span><i class="bi bi-paperclip text-primary me-2"></i> Berkas Digital ({{ $arsip->lampirans->count() }})</span>
                @if($arsip->lampirans->isNotEmpty())
                    <span class="badge bg-light text-muted border small">{{ number_format($arsip->lampirans->sum('file_size') / 1024, 1) }} KB</span>
                @endif
            </h6>

            @if($arsip->lampirans->isNotEmpty())
                <div class="list-group list-group-flush mb-3">
                    @foreach($arsip->lampirans as $l)
                        @php
                            $isExist = $l->is_file_exists;
                        @endphp
                        <div class="list-group-item px-0 py-2.5 border-bottom d-flex align-items-center justify-content-between gap-2">
                            <div class="overflow-hidden d-flex align-items-start gap-2">
                                <i class="bi {{ $isExist ? 'bi-file-earmark-check text-success' : 'bi-file-earmark-x text-danger' }} fs-5 mt-0.5"></i>
                                <div class="overflow-hidden">
                                    <div class="fw-semibold text-truncate small" title="{{ $l->original_name }}">
                                        {{ $l->original_name }}
                                    </div>
                                    <small class="{{ $isExist ? 'text-muted' : 'text-danger fw-semibold' }}" style="font-size: 0.72rem;">
                                        {{ $isExist ? number_format($l->file_size / 1024, 1) . ' KB' : '⚠️ File Hilang (0 KB)' }}
                                    </small>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                @if(!$isExist)
                                    <button type="button" class="btn btn-xs btn-danger py-1 px-2 small" title="Unggah Ulang" data-bs-toggle="modal" data-bs-target="#modalReplace-{{ $l->id }}">
                                        <i class="bi bi-upload"></i>
                                    </button>
                                @endif
                                <a href="{{ route('katalog.download', $l->id) }}" class="btn btn-sm btn-outline-primary" title="Unduh">
                                    <i class="bi bi-download"></i>
                                </a>
                                <form action="{{ route('admin.arsip.lampiran.destroy', $l->id) }}" method="POST" onsubmit="return confirm('Hapus berkas lampiran ini?');" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Berkas">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-light border small text-muted text-center py-3 mb-3">
                    <i class="bi bi-file-earmark-x fs-3 d-block mb-1"></i>
                    Belum ada berkas lampiran yang diunggah.
                </div>
            @endif

            <a href="{{ route('admin.arsip.edit', $arsip->id) }}" class="btn btn-outline-primary btn-sm w-100 rounded-pill">
                <i class="bi bi-upload me-1"></i> Tambah Berkas Baru
            </a>
        </div>

        <div class="text-center">
            <a href="{{ route('admin.arsip.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-4">
                &larr; Kembali ke Daftar Arsip
            </a>
        </div>
    </div>
</div>
@endsection
