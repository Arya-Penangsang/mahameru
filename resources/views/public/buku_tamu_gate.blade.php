@extends('layouts.public')

@section('title', 'Buku Tamu Pengunjung | MAHAMERU - Dinas Arpusda Wonosobo')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            
            <!-- Header Kartu -->
            <div class="text-center mb-4">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill mb-2 fw-semibold">
                    <i class="bi bi-shield-check me-1"></i> Verifikasi Pengunjung Resmi
                </span>
                <h2 class="fw-bold text-dark mb-2">Buku Tamu Digital MAHAMERU</h2>
                <p class="text-muted mx-auto" style="max-width: 620px;">
                    Sesuai standar operasional pelayanan informasi kearsipan daerah Kabupaten Wonosobo, silakan mengisi formulir buku tamu sebelum membuka dan menelusuri katalog arsip publik.
                </p>
            </div>

            <div class="row g-4 align-items-stretch">
                <!-- Kolom Formulir Buku Tamu -->
                <div class="col-lg-7">
                    <div class="card card-custom bg-white p-4 p-md-5 shadow-sm h-100">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="bi bi-pencil-square fs-3 text-primary"></i>
                            <div>
                                <h5 class="fw-bold mb-0 text-dark">Formulir Kunjungan</h5>
                                <small class="text-muted">Cukup diisi satu kali per sesi kunjungan</small>
                            </div>
                        </div>

                        <form action="{{ route('guestbook.submit') }}" method="POST">
                            @csrf

                            <!-- Honeypot anti-spam bot (hidden) -->
                            <div style="display:none !important;" aria-hidden="true">
                                <input type="text" name="_hp_company" value="" tabindex="-1" autocomplete="off">
                            </div>

                            <!-- Nama Lengkap -->
                            <div class="mb-3">
                                <label for="nama" class="form-label fw-semibold small text-dark">
                                    Nama Lengkap <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted border-end-0">
                                        <i class="bi bi-person"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control border-start-0 ps-0 @error('nama') is-invalid @enderror" 
                                           id="nama" 
                                           name="nama" 
                                           value="{{ old('nama') }}" 
                                           placeholder="Nama lengkap Anda..." 
                                           required>
                                </div>
                                @error('nama')
                                    <div class="invalid-feedback d-block small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email Aktif -->
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold small text-dark">
                                    Alamat Email Aktif <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted border-end-0">
                                        <i class="bi bi-envelope"></i>
                                    </span>
                                    <input type="email" 
                                           class="form-control border-start-0 ps-0 @error('email') is-invalid @enderror" 
                                           id="email" 
                                           name="email" 
                                           value="{{ old('email') }}" 
                                           placeholder="nama@email.com" 
                                           required>
                                </div>
                                @error('email')
                                    <div class="invalid-feedback d-block small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- No HP / WhatsApp & Asal Instansi -->
                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <label for="no_hp" class="form-label fw-semibold small text-dark">
                                        No. WhatsApp / HP <small class="text-muted fw-normal">(Opsional)</small>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted border-end-0">
                                            <i class="bi bi-whatsapp"></i>
                                        </span>
                                        <input type="text" 
                                               class="form-control border-start-0 ps-0 @error('no_hp') is-invalid @enderror" 
                                               id="no_hp" 
                                               name="no_hp" 
                                               value="{{ old('no_hp') }}" 
                                               placeholder="0812xxxxxxx">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="alamat" class="form-label fw-semibold small text-dark">
                                        Instansi / Asal <small class="text-muted fw-normal">(Opsional)</small>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted border-end-0">
                                            <i class="bi bi-building"></i>
                                        </span>
                                        <input type="text" 
                                               class="form-control border-start-0 ps-0 @error('alamat') is-invalid @enderror" 
                                               id="alamat" 
                                               name="alamat" 
                                               value="{{ old('alamat') }}" 
                                               placeholder="OPD/Kampus/Kota">
                                    </div>
                                </div>
                            </div>

                            <!-- Keperluan / Tujuan Kunjungan -->
                            <div class="mb-4">
                                <label for="tujuan" class="form-label fw-semibold small text-dark">
                                    Tujuan Kunjungan Kearsipan <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('tujuan') is-invalid @enderror" id="tujuan" name="tujuan" required>
                                    <option value="" disabled selected>-- Pilih Tujuan Kunjungan --</option>
                                    <option value="Penelitian / Tugas Akhir / Akademik" {{ old('tujuan') == 'Penelitian / Tugas Akhir / Akademik' ? 'selected' : '' }}>
                                        🎓 Penelitian / Tugas Akhir / Akademik
                                    </option>
                                    <option value="Permohonan Informasi Publik" {{ old('tujuan') == 'Permohonan Informasi Publik' ? 'selected' : '' }}>
                                        📰 Permohonan Informasi Publik Daerah
                                    </option>
                                    <option value="Penyusunan Kebijakan / Kedinasan OPD" {{ old('tujuan') == 'Penyusunan Kebijakan / Kedinasan OPD' ? 'selected' : '' }}>
                                        🏛️ Penyusunan Kebijakan / Urusan Kedinasan
                                    </option>
                                    <option value="Penelusuran Sejarah & Cagar Budaya" {{ old('tujuan') == 'Penelusuran Sejarah & Cagar Budaya' ? 'selected' : '' }}>
                                        📜 Penelusuran Sejarah Lokal Wonosobo
                                    </option>
                                    <option value="Kepentingan Hukum / Arsip Bukti Sah" {{ old('tujuan') == 'Kepentingan Hukum / Arsip Bukti Sah' ? 'selected' : '' }}>
                                        ⚖️ Kepentingan Hukum / Salinan Arsip Sah
                                    </option>
                                    <option value="Masyarakat Umum / Studi Komparasi" {{ old('tujuan') == 'Masyarakat Umum / Studi Komparasi' ? 'selected' : '' }}>
                                        👥 Masyarakat Umum / Minat Pribadi
                                    </option>
                                </select>
                                @error('tujuan')
                                    <div class="invalid-feedback d-block small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Verifikasi Keamanan CAPTCHA -->
                            <div class="mb-4">
                                <label for="captcha" class="form-label fw-semibold small text-dark d-flex align-items-center justify-content-between">
                                    <span>Verifikasi Keamanan <span class="text-danger">*</span></span>
                                    <span class="badge bg-light text-primary border" style="font-size: 0.72rem;">Anti-Bot</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-primary-subtle text-primary fw-bold font-monospace border-end-0">
                                        <i class="bi bi-shield-check me-1.5"></i> {{ $captchaQuestion ?? 'Berapa 3 + 5 = ?' }}
                                    </span>
                                    <input type="number" 
                                           class="form-control border-start-0 ps-2 @error('captcha') is-invalid @enderror" 
                                           id="captcha" 
                                           name="captcha" 
                                           placeholder="Tulis angka jawaban..." 
                                           required>
                                </div>
                                @error('captcha')
                                    <div class="invalid-feedback d-block small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tombol Submit -->
                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-semibold shadow-sm">
                                    <i class="bi bi-box-arrow-in-right me-2"></i> Buka & Masuk Portal Kearsipan
                                </button>
                            </div>

                            <div class="text-center">
                                <small class="text-muted" style="font-size: 0.78rem;">
                                    <i class="bi bi-lock-fill text-success me-1"></i>
                                    Data Anda dilindungi dan hanya digunakan untuk rekapitulasi statistik kearsipan daerah.
                                </small>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Kolom Informasi & Akses Khusus Internal -->
                <div class="col-lg-5">
                    <div class="d-flex flex-column gap-3 h-100">
                        
                        <!-- Kartu Akses Khusus Internal Petugas -->
                        <div class="card card-custom border-2 border-primary bg-primary bg-opacity-10 p-4 shadow-sm">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="bg-primary text-white rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                    <i class="bi bi-shield-lock-fill fs-4"></i>
                                </div>
                                <div>
                                    <span class="badge bg-primary text-white rounded-pill px-2 py-1 mb-1 small">Akses Internal</span>
                                    <h6 class="fw-bold text-dark mb-0">Pegawai & Petugas Arsip</h6>
                                </div>
                            </div>
                            <p class="small text-secondary mb-3 lh-sm">
                                Bagi staf dinas, petugas arsiparis, atau pegawai OPD yang telah memiliki akun sistem, Anda <strong>tidak perlu mengisi buku tamu</strong>.
                            </p>
                            <a href="{{ route('login') }}" class="btn btn-primary rounded-pill w-100 fw-semibold shadow-sm">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Akun Petugas
                            </a>
                        </div>

                        <!-- Kartu Profil Layanan & Metrik Wonosobo -->
                        <div class="card card-custom bg-white p-4 shadow-sm flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Wonosobo" style="height: 40px;">
                                <div>
                                    <div class="fw-bold text-primary small">Dinas Arpusda Wonosobo</div>
                                    <small class="text-muted" style="font-size: 0.7rem;">Sistem Alih Media Kearsipan</small>
                                </div>
                            </div>

                            <ul class="list-unstyled small text-muted mb-0 d-flex flex-column gap-2">
                                <li class="d-flex align-items-center gap-2">
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                    <span><strong>1.412 Arsip Publik</strong> siap ditelusuri</span>
                                </li>
                                <li class="d-flex align-items-center gap-2">
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                    <span><strong>354 Kode Klasifikasi</strong> naskah dinas</span>
                                </li>
                                <li class="d-flex align-items-center gap-2">
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                    <span><strong>Galeri Foto Alih Media</strong> resolusi tinggi</span>
                                </li>
                                <li class="d-flex align-items-center gap-2">
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                    <span>Layanan pengaduan & lacak tiket realtime</span>
                                </li>
                            </ul>

                            <hr class="my-3 text-muted opacity-25">

                            <div class="small text-muted text-center" style="font-size: 0.75rem;">
                                <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                Jl. Pemuda No. 3, Wonosobo, Jawa Tengah
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
