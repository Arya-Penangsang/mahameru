@extends('layouts.admin')

@section('title', 'Pusat Kelengkapan Berkas Arsip')
@section('page_title', 'Pusat Audit Kelengkapan Berkas & Batch Uploader')

@section('content')
<!-- Header & Deskripsi -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h5 class="fw-bold mb-1">Audit Kelengkapan Berkas & Pemulihan Foto Alih Media</h5>
        <small class="text-muted">Pantau persentase alih media daerah, unggah massal dengan pencocokan cerdas, dan pulihkan berkas yang hilang.</small>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="{{ route('admin.arsip.health.export', request()->only(['q', 'klasifikasi_id'])) }}" class="btn btn-outline-success rounded-pill px-3 shadow-sm fw-semibold small" title="Unduh Lembar Kerja Checklist Lapangan untuk Excel">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Checklist CSV
        </a>
        <form action="{{ route('admin.arsip.health.sync') }}" method="POST" class="m-0" onsubmit="return confirm('Pindai folder assets/uploads dan perbarui data file lampiran di database?');">
            @csrf
            <button type="submit" class="btn btn-outline-primary rounded-pill px-3 shadow-sm fw-semibold small" title="Pindai file yang sudah ada di disk">
                <i class="bi bi-arrow-repeat me-1"></i> Scan & Sinkronisasi File
            </button>
        </form>
        <a href="{{ route('admin.arsip.index', ['status_berkas' => 'hilang']) }}" class="btn btn-danger rounded-pill px-3 shadow-sm fw-semibold small">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> Lihat Arsip Terdampak
        </a>
    </div>
</div>

<!-- Kartu Statistik & Progress Bar Kelengkapan -->
<div class="card card-custom bg-white p-4 mb-4 shadow-sm border-0">
    <div class="row g-3 align-items-center mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="p-3 bg-light rounded-3 border">
                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 0.05em;">Total Lampiran Terdaftar</small>
                <h3 class="fw-bold text-dark mb-0 mt-1">{{ number_format($totalLampiran, 0, ',', '.') }}</h3>
                <small class="text-secondary" style="font-size: 0.72rem;">Dari total {{ number_format($totalArsip, 0, ',', '.') }} arsip</small>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="p-3 bg-success-subtle rounded-3 border border-success-subtle">
                <small class="text-success text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 0.05em;">Berkas Fisik Tersedia</small>
                <h3 class="fw-bold text-success mb-0 mt-1">{{ number_format($availableLampiranCount, 0, ',', '.') }}</h3>
                <small class="text-success opacity-75" style="font-size: 0.72rem;">{{ number_format($arsipCompleteCount, 0, ',', '.') }} arsip lengkap</small>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="p-3 bg-danger-subtle rounded-3 border border-danger-subtle">
                <small class="text-danger text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 0.05em;">Berkas Hilang / Kosong</small>
                <h3 class="fw-bold text-danger mb-0 mt-1">{{ number_format($missingLampiranCount, 0, ',', '.') }}</h3>
                <small class="text-danger opacity-75" style="font-size: 0.72rem;">Tersebar di {{ number_format($arsipMissingCount, 0, ',', '.') }} arsip</small>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="p-3 bg-primary-subtle rounded-3 border border-primary-subtle">
                <small class="text-primary text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 0.05em;">Persentase Kelengkapan</small>
                <h3 class="fw-bold text-primary mb-0 mt-1">{{ $percentComplete }}%</h3>
                <small class="text-primary opacity-75" style="font-size: 0.72rem;">Target alih media digital</small>
            </div>
        </div>
    </div>

    <!-- Progress Bar Real-time -->
    <div>
        <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="small fw-bold text-dark">Status Preservasi Digital Arsip Wonosobo</span>
            <span class="small fw-bold text-primary">{{ $percentComplete }}% Selesai ({{ number_format($availableLampiranCount, 0, ',', '.') }} / {{ number_format($totalLampiran, 0, ',', '.') }})</span>
        </div>
        <div class="progress rounded-pill shadow-inner" style="height: 14px;">
            <div class="progress-bar bg-primary progress-bar-striped progress-bar-animated" role="progressbar" style="width: {{ $percentComplete }}%;" aria-valuenow="{{ $percentComplete }}" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
    </div>
</div>

<!-- Area Batch Auto-Match Uploader (Drag & Drop) -->
<div class="card card-custom bg-white p-4 mb-4 shadow-sm border-0">
    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
        <div>
            <h6 class="fw-bold mb-0 text-dark">
                <i class="bi bi-cloud-arrow-up-fill text-primary fs-5 me-2"></i>
                Batch Auto-Match Uploader (Unggah Borongan Cerdas)
            </h6>
            <small class="text-muted">Seret puluhan foto sekaligus dari laptop Anda. Sistem otomatis mencocokkan nama file ke lampiran arsip yang hilang.</small>
        </div>
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 rounded-pill small">
            Multi-Upload Aktif
        </span>
    </div>

    <form id="batchUploadForm" action="{{ route('admin.arsip.health.batch') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="dropzone-area p-5 text-center rounded-4 border-2 border-dashed bg-light mb-3" id="dropzoneBox" style="border-style: dashed; cursor: pointer; transition: all 0.2s;">
            <i class="bi bi-images fs-1 text-primary mb-2 d-block"></i>
            <h6 class="fw-bold text-dark mb-1">Seret & Lepaskan (Drag & Drop) Foto / Berkas ke Sini</h6>
            <p class="text-muted small mb-3">Atau klik untuk memilih file dari komputer (bisa pilih banyak file sekaligus, JPG/PNG/PDF, max 25MB per file)</p>
            <input type="file" id="batchFileInput" name="files[]" multiple accept=".jpg,.jpeg,.png,.pdf" class="d-none">
            <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-4 fw-semibold" onclick="document.getElementById('batchFileInput').click()">
                <i class="bi bi-folder2-open me-1"></i> Pilih Berkas dari Laptop
            </button>
        </div>

        <!-- File List Preview & Upload Button -->
        <div id="selectedFilesArea" class="d-none">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="small fw-bold text-dark" id="fileCountLabel">0 file dipilih</span>
                <button type="button" class="btn btn-link btn-sm text-danger p-0 text-decoration-none small" onclick="resetBatchFiles()">
                    <i class="bi bi-x-circle me-1"></i> Batalkan Semua
                </button>
            </div>

            <div class="p-3 bg-light rounded-3 border mb-3 overflow-auto" style="max-height: 180px;" id="filesListContainer">
                <!-- Injected via JS -->
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2.5 rounded-pill fw-bold shadow-sm" id="btnSubmitBatch">
                <i class="bi bi-lightning-charge-fill me-1"></i> Mulai Unggah & Cocokkan Otomatis
            </button>
        </div>
    </form>
</div>

<!-- Tabel Pencarian Berkas yang Masih Hilang (Missing Files Tracker) -->
<div class="card card-custom bg-white p-4 shadow-sm border-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3 border-bottom pb-3">
        <div>
            <h6 class="fw-bold mb-0 text-dark">
                <i class="bi bi-search text-danger me-2"></i>
                Daftar Berkas Lampiran yang Masih Hilang
            </h6>
            <small class="text-muted">Cari nama file spesifik hasil scan lama untuk melengkapi arsip.</small>
        </div>
    </div>

    <!-- Filter Form -->
    <form action="{{ route('admin.arsip.health') }}" method="GET" class="row g-2 align-items-end mb-4">
        <div class="col-lg-6 col-md-8">
            <label class="form-label small fw-semibold text-muted mb-1">Cari Nama Berkas atau Arsip</label>
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="q" class="form-control form-control-sm" placeholder="Contoh: IMG_20260330, nomor arsip, atau perihal..." value="{{ request('q') }}">
            </div>
        </div>
        <div class="col-lg-4 col-md-4">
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
        <div class="col-lg-2 col-md-12">
            <button type="submit" class="btn btn-secondary btn-sm w-100 fw-semibold">
                Cari Berkas
            </button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Berkas yang Dicari</th>
                    <th>Nomor & Uraian Arsip</th>
                    <th>Kode Klasifikasi</th>
                    <th>Pencipta</th>
                    <th>Status</th>
                    <th class="text-end" style="min-width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($missingFiles as $index => $item)
                    <tr>
                        <td class="text-muted">{{ $missingFiles->firstItem() + $index }}</td>
                        <td>
                            <div class="fw-bold text-danger text-truncate font-monospace" style="max-width: 250px;" title="{{ $item->original_name }}">
                                <i class="bi bi-file-earmark-x me-1"></i> {{ $item->original_name }}
                            </div>
                            <small class="text-muted font-monospace" style="font-size: 0.7rem;">{{ $item->file_name ?? '-' }}</small>
                        </td>
                        <td>
                            <a href="{{ route('admin.arsip.show', $item->arsip_id) }}" class="fw-bold text-dark text-decoration-none" title="Buka Detail Arsip">
                                #{{ $item->arsip->nomor ?? $item->arsip_id }}
                            </a>
                            <small class="text-muted text-truncate d-block" style="max-width: 280px;" title="{{ $item->arsip->informasi ?? '-' }}">
                                {{ $item->arsip->informasi ?? '-' }}
                            </small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                {{ $item->arsip->klasifikasi->kode ?? '-' }}
                            </span>
                        </td>
                        <td><small>{{ $item->arsip->pencipta ?? '-' }}</small></td>
                        <td>
                            <span class="badge bg-danger shadow-sm" style="font-size: 0.68rem;">
                                ⚠️ 0.0 KB (Hilang)
                            </span>
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-xs btn-primary py-1 px-2.5 small fw-semibold rounded-pill" data-bs-toggle="modal" data-bs-target="#modalUploadSingle-{{ $item->id }}">
                                <i class="bi bi-cloud-arrow-up-fill me-1"></i> Unggah File
                            </button>
                            <a href="{{ route('admin.arsip.show', $item->arsip_id) }}" class="btn btn-xs btn-outline-secondary py-1 px-2 small rounded-pill" title="Buka Halaman Arsip">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>

                    <!-- Modal Upload Pengganti per Baris -->
                    <div class="modal fade" id="modalUploadSingle-{{ $item->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow">
                                <form action="{{ route('admin.arsip.lampiran.replace', $item->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-header bg-danger text-white">
                                        <h6 class="modal-title fw-bold">
                                            <i class="bi bi-cloud-arrow-up-fill me-1"></i> Unggah Berkas Pengganti
                                        </h6>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="alert alert-danger py-2 px-3 small mb-3">
                                            <div class="fw-bold">Berkas: {{ $item->original_name }}</div>
                                            <div class="small mt-0.5">Arsip #{{ $item->arsip->nomor ?? $item->arsip_id }}: {{ Str::limit($item->arsip->informasi ?? '', 80) }}</div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-dark">Pilih File Foto / Dokumen (JPG / PNG / PDF): <span class="text-danger">*</span></label>
                                            <input type="file" name="berkas" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                                            <small class="text-muted" style="font-size: 0.72rem;">Maksimal 25MB.</small>
                                        </div>
                                    </div>
                                    <div class="modal-footer bg-light py-2">
                                        <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-danger btn-sm rounded-pill px-4 fw-bold">
                                            <i class="bi bi-upload me-1"></i> Simpan & Pulihkan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-check-circle-fill text-success fs-1 d-block mb-2"></i>
                            <h6 class="fw-bold text-dark">Hebat! Tidak Ada Berkas yang Hilang</h6>
                            <p class="small text-muted mb-0">Seluruh berkas lampiran yang sesuai dengan kriteria pencarian sudah lengkap di server.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($missingFiles->hasPages())
        <div class="card-footer bg-white border-top py-3 d-flex justify-content-center">
            {{ $missingFiles->links() }}
        </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const dropzone = document.getElementById('dropzoneBox');
    const fileInput = document.getElementById('batchFileInput');
    const selectedArea = document.getElementById('selectedFilesArea');
    const countLabel = document.getElementById('fileCountLabel');
    const listContainer = document.getElementById('filesListContainer');

    if (!dropzone || !fileInput) return;

    ['dragenter', 'dragover'].forEach(event => {
        dropzone.addEventListener(event, (e) => {
            e.preventDefault();
            dropzone.classList.add('border-primary', 'bg-primary-subtle');
        });
    });

    ['dragleave', 'drop'].forEach(event => {
        dropzone.addEventListener(event, (e) => {
            e.preventDefault();
            dropzone.classList.remove('border-primary', 'bg-primary-subtle');
        });
    });

    dropzone.addEventListener('drop', (e) => {
        if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
            fileInput.files = e.dataTransfer.files;
            handleFilesSelected(e.dataTransfer.files);
        }
    });

    fileInput.addEventListener('change', function () {
        if (this.files && this.files.length > 0) {
            handleFilesSelected(this.files);
        }
    });

    function handleFilesSelected(files) {
        selectedArea.classList.remove('d-none');
        countLabel.textContent = files.length + ' file dipilih untuk dicocokkan';
        listContainer.innerHTML = '';

        Array.from(files).slice(0, 30).forEach((f, idx) => {
            const item = document.createElement('div');
            item.className = 'd-flex align-items-center justify-content-between py-1 border-bottom small';
            item.innerHTML = `
                <span class="text-truncate" style="max-width: 400px;">
                    <i class="bi bi-file-earmark-image text-primary me-1"></i> ${f.name}
                </span>
                <span class="text-muted font-monospace" style="font-size: 0.72rem;">${(f.size / 1024).toFixed(1)} KB</span>
            `;
            listContainer.appendChild(item);
        });

        if (files.length > 30) {
            const extra = document.createElement('div');
            extra.className = 'text-center text-muted small pt-2';
            extra.textContent = `... dan ${files.length - 30} berkas lainnya`;
            listContainer.appendChild(extra);
        }
    }

    window.resetBatchFiles = function () {
        fileInput.value = '';
        selectedArea.classList.add('d-none');
        listContainer.innerHTML = '';
    };
});
</script>
@endsection
