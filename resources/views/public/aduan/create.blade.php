@extends('layouts.public')

@section('title', 'Layanan Pengaduan & Permohonan Arsip | MAHAMERU')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item active">Pengaduan & Permohonan</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card card-custom bg-white p-4 p-md-5 shadow-sm">
                <div class="text-center mb-4">
                    <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fw-semibold mb-2">
                        <i class="bi bi-chat-heart me-1"></i> Pelayanan Publik
                    </span>
                    <h3 class="fw-bold">Formulir Pengaduan & Permohonan Informasi</h3>
                    <p class="text-muted small mx-auto" style="max-width: 550px;">
                        Ajukan pengaduan layanan kearsipan atau permohonan naskah arsip daerah. Setelah mengisi, Anda akan memperoleh <strong>Nomor Tiket</strong> untuk melacak tindak lanjut petugas.
                    </p>
                </div>

                <form action="{{ route('aduan.store') }}" method="POST">
                    @csrf

                    <!-- Honeypot anti-spam bot (hidden) -->
                    <div style="display:none !important;" aria-hidden="true">
                        <input type="text" name="_hp_company" value="" tabindex="-1" autocomplete="off">
                    </div>

                    <h6 class="fw-bold text-muted text-uppercase small mb-3" style="letter-spacing: 0.05em;">Data Diri Pemohon</h6>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: Budi Santoso" value="{{ old('nama') }}" required>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Alamat Email Aktif <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="nama@email.com" value="{{ old('email') }}" required>
                            <small class="text-muted" style="font-size: 0.72rem;">Digunakan untuk menerima notifikasi status pengaduan.</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nomor WhatsApp / HP</label>
                            <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" value="{{ old('no_hp') }}">
                        </div>
                    </div>

                    <h6 class="fw-bold text-muted text-uppercase small mb-3" style="letter-spacing: 0.05em;">Rincian Pengaduan / Permohonan</h6>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Judul Pengaduan / Subjek Permohonan <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: Permohonan Salinan Arsip Keputusan Bupati Tahun 1990" value="{{ old('judul') }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Deskripsi Lengkap <span class="text-danger">*</span></label>
                        <textarea name="deskripsi" class="form-control" rows="5" placeholder="Tuliskan secara detail latar belakang, tujuan, serta informasi arsip yang Anda butuhkan..." required>{{ old('deskripsi') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-semibold shadow-sm">
                        <i class="bi bi-send-fill me-1"></i> Kirimkan Pengaduan & Dapatkan Nomor Tiket
                    </button>
                </form>
            </div>

            <div class="text-center mt-3">
                <span class="text-muted small">Sudah memiliki nomor tiket?</span>
                <a href="{{ route('aduan.lacak') }}" class="small fw-semibold text-primary ms-1">Lacak Status Pengaduan Anda &rarr;</a>
            </div>
        </div>
    </div>
</div>
@endsection
