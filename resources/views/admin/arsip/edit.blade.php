@extends('layouts.admin')

@section('title', 'Ubah Arsip #' . ($arsip->nomor ?? $arsip->id))
@section('page_title', 'Perbarui Data Arsip')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card card-custom bg-white p-4">
            <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-4">
                <div>
                    <h5 class="fw-bold mb-1">Perbarui Metadata Arsip #{{ $arsip->nomor }}</h5>
                    <small class="text-muted">Perbarui data naskah atau tambahkan lampiran berkas baru.</small>
                </div>
                <a href="{{ route('admin.arsip.show', $arsip->id) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    &larr; Kembali
                </a>
            </div>

            <form action="{{ route('admin.arsip.update', $arsip->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nomor Arsip / Naskah <span class="text-danger">*</span></label>
                        <input type="text" name="nomor" class="form-control" value="{{ old('nomor', $arsip->nomor) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tanggal Naskah <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $arsip->tanggal ? $arsip->tanggal->format('Y-m-d') : '') }}" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Instansi / Unit Pencipta <span class="text-danger">*</span></label>
                        <input type="text" name="pencipta" class="form-control" value="{{ old('pencipta', $arsip->pencipta) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Kode Klasifikasi <span class="text-danger">*</span></label>
                        <select name="klasifikasi_id" class="form-select" required>
                            @foreach($klasifikasis as $k)
                                <option value="{{ $k->id }}" {{ old('klasifikasi_id', $arsip->klasifikasi_id) == $k->id ? 'selected' : '' }}>
                                    {{ $k->kode }} &mdash; {{ $k->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Ringkasan Informasi / Perihal <span class="text-danger">*</span></label>
                    <textarea name="informasi" class="form-control" rows="4" required>{{ old('informasi', $arsip->informasi) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Lokasi Penyimpanan Fisik (Boks / Depo / Rak)</label>
                    <input type="text" name="keterangan_fisik" class="form-control" placeholder="Contoh: Boks Standar / Depo Arpusda atau Boks 12 / Rak A3" value="{{ old('keterangan_fisik', $arsip->keterangan_fisik) }}">
                    <small class="text-muted" style="font-size: 0.75rem;">Lokasi fisik dokumen asli disimpan di depo arsip.</small>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tingkat Aksesibilitas (Level) <span class="text-danger">*</span></label>
                        <select name="level" class="form-select" required>
                            <option value="publik" {{ old('level', $arsip->level) === 'publik' ? 'selected' : '' }}>Publik</option>
                            <option value="rahasia" {{ old('level', $arsip->level) === 'rahasia' ? 'selected' : '' }}>Rahasia</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Status Arsip <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="draft" {{ old('status', $arsip->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="publikasi" {{ old('status', $arsip->status) === 'publikasi' ? 'selected' : '' }}>Publikasi</option>
                            <option value="sampah" {{ old('status', $arsip->status) === 'sampah' ? 'selected' : '' }}>Sampah</option>
                        </select>
                    </div>
                </div>

                <!-- Append Attachments -->
                <div class="p-3 bg-light rounded-3 mb-4 border">
                    <label class="form-label small fw-bold text-dark d-block mb-1">
                        <i class="bi bi-file-earmark-plus text-primary me-1"></i> Tambahkan Berkas Lampiran Baru
                    </label>
                    <small class="text-muted d-block mb-2">
                        Pilih berkas jika ingin menambahkan lampiran baru (PDF, PNG, JPG, JPEG maks 25MB). Berkas yang sudah ada tidak akan tertimpa.
                    </small>
                    <input type="file" name="lampiran[]" class="form-control" multiple accept=".pdf,.png,.jpg,.jpeg">
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.arsip.show', $arsip->id) }}" class="btn btn-light px-4">Batal</a>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold">
                        <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
