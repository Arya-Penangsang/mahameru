@extends('layouts.admin')

@section('title', 'Tambah Arsip Baru')
@section('page_title', 'Input Berkas Arsip Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card card-custom bg-white p-4">
            <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-4">
                <div>
                    <h5 class="fw-bold mb-1">Formulir Rekam Arsip</h5>
                    <small class="text-muted">Masukkan metadata naskah dinas dan lampirkan berkas digital alih media.</small>
                </div>
                <a href="{{ route('admin.arsip.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    &larr; Kembali
                </a>
            </div>

            <form action="{{ route('admin.arsip.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nomor Arsip / Naskah <span class="text-danger">*</span></label>
                        <input type="text" name="nomor" class="form-control" placeholder="Contoh: 045.2/123/2024" value="{{ old('nomor') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tanggal Naskah <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Instansi / Unit Pencipta <span class="text-danger">*</span></label>
                        <input type="text" name="pencipta" class="form-control" placeholder="Contoh: Sekretariat Daerah / Dinas Arpusda" value="{{ old('pencipta') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Kode Klasifikasi <span class="text-danger">*</span></label>
                        <select name="klasifikasi_id" class="form-select" required>
                            <option value="">-- Pilih Kode Klasifikasi --</option>
                            @foreach($klasifikasis as $k)
                                <option value="{{ $k->id }}" {{ old('klasifikasi_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->kode }} &mdash; {{ $k->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Ringkasan Informasi / Perihal <span class="text-danger">*</span></label>
                    <textarea name="informasi" class="form-control" rows="4" placeholder="Tuliskan uraian ringkas perihal, isi, atau catatan penting dokumen..." required>{{ old('informasi') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Lokasi Penyimpanan Fisik (Boks / Depo / Rak)</label>
                    <input type="text" name="keterangan_fisik" class="form-control" placeholder="Contoh: Boks Standar / Depo Arpusda atau Boks 12 / Rak A3" value="{{ old('keterangan_fisik', 'Boks Standar / Depo Arpusda') }}">
                    <small class="text-muted" style="font-size: 0.75rem;">Lokasi fisik dokumen asli disimpan di depo arsip.</small>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tingkat Aksesibilitas (Level) <span class="text-danger">*</span></label>
                        <select name="level" class="form-select" required>
                            <option value="publik" {{ old('level', 'publik') === 'publik' ? 'selected' : '' }}>Publik (Dapat diakses warga di katalog)</option>
                            <option value="rahasia" {{ old('level') === 'rahasia' ? 'selected' : '' }}>Rahasia (Hanya untuk internal pengelola)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Status Arsip <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft (Belum dipublikasikan)</option>
                            <option value="publikasi" {{ old('status', 'publikasi') === 'publikasi' ? 'selected' : '' }}>Publikasi (Tayang)</option>
                        </select>
                    </div>
                </div>

                <!-- File Upload (Secure Anti-PHP2Shell) -->
                <div class="p-3 bg-light rounded-3 mb-4 border">
                    <label class="form-label small fw-bold text-dark d-block mb-1">
                        <i class="bi bi-file-earmark-arrow-up text-primary me-1"></i> Unggah Berkas Digital (Multi-Lampiran)
                    </label>
                    <small class="text-muted d-block mb-2">
                        Format yang diizinkan: <strong>PDF, PNG, JPG, JPEG</strong>. Maksimal 25MB per berkas. Sistem menerapkan validasi biner (magic-byte) untuk mencegah penyisipan skrip jahat.
                    </small>
                    <input type="file" name="lampiran[]" class="form-control" multiple accept=".pdf,.png,.jpg,.jpeg">
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.arsip.index') }}" class="btn btn-light px-4">Batal</a>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold">
                        <i class="bi bi-save me-1"></i> Simpan Arsip
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
