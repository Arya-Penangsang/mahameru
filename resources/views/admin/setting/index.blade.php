@extends('layouts.admin')

@section('title', 'Pengaturan Website & Detail Kontak')
@section('page_title', 'Pengaturan')

@push('styles')
<!-- Leaflet.js CDN untuk Pemilih Peta Interaktif -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<style>
    .settings-section {
        border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        padding-bottom: 2rem;
        margin-bottom: 2rem;
    }
    [data-bs-theme="dark"] .settings-section {
        border-bottom-color: rgba(255, 255, 255, 0.08);
    }
    #mapPicker {
        height: 280px;
        width: 100%;
        border-radius: 0.75rem;
        z-index: 1;
    }
    .visual-asset-box {
        border: 1px dashed rgba(0, 0, 0, 0.15);
        border-radius: 0.75rem;
        padding: 1.25rem;
        text-align: center;
        background-color: rgba(0, 0, 0, 0.02);
        transition: all 0.2s ease;
    }
    [data-bs-theme="dark"] .visual-asset-box {
        border-color: rgba(255, 255, 255, 0.15);
        background-color: rgba(255, 255, 255, 0.02);
    }
    .visual-asset-box:hover {
        border-color: #0284c7;
    }
    .slider-thumb-card {
        border: 1px solid rgba(0, 0, 0, 0.1);
        border-radius: 0.5rem;
        overflow: hidden;
        position: relative;
        width: 140px;
    }
    [data-bs-theme="dark"] .slider-thumb-card {
        border-color: rgba(255, 255, 255, 0.12);
    }
</style>
@endpush

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1">Pengaturan</h3>
    <p class="text-muted small mb-0">Kelola informasi publik dan detail kontak website Anda.</p>
</div>

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <!-- Seksi 1: Informasi Umum -->
    <div class="row settings-section">
        <div class="col-lg-3 col-md-4 mb-3 mb-md-0">
            <h6 class="fw-bold text-dark mb-1">Informasi Umum</h6>
            <p class="text-muted small">Detail dasar tentang website yang terlihat oleh publik.</p>
        </div>
        <div class="col-lg-9 col-md-8">
            <div class="card card-custom p-4">
                <!-- Nama Website -->
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark">
                        Nama Website <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="site_name" class="form-control" value="{{ $settings['site_name'] ?? 'Dinas Arpusda Wonosobo' }}" required>
                    <div class="form-text small">Wajib diisi. Nama sekolah/instansi yang tampil di website.</div>
                </div>

                <!-- Deskripsi -->
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark">
                        Deskripsi <span class="text-danger">*</span>
                    </label>
                    <textarea name="site_description" class="form-control" rows="2" required>{{ $settings['site_description'] ?? ($settings['institution_name'] ?? '~Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Wonosobo~') }}</textarea>
                    <div class="form-text small">Wajib diisi. Deskripsi singkat untuk keperluan SEO.</div>
                </div>

                <!-- Keywords SEO -->
                <div>
                    <label class="form-label small fw-semibold text-dark">
                        Keywords SEO <span class="text-danger">*</span>
                    </label>
                    <textarea name="seo_keywords" class="form-control" rows="2" placeholder="Literasi, Kearsipan, Wonosobo, MAHAMERU" required>{{ $settings['seo_keywords'] ?? 'Literasi, Kearsipan, Wonosobo, Portal MAHAMERU' }}</textarea>
                    <div class="form-text small">Wajib diisi. Kata kunci SEO dipisahkan dengan koma.</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Seksi 2: Aset Visual -->
    <div class="row settings-section">
        <div class="col-lg-3 col-md-4 mb-3 mb-md-0">
            <h6 class="fw-bold text-dark mb-1">Aset Visual</h6>
            <p class="text-muted small">Logo, favicon, dan gambar utama website.</p>
        </div>
        <div class="col-lg-9 col-md-8">
            <div class="card card-custom p-4">
                <div class="row g-3 mb-4">
                    <!-- Favicon -->
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold text-dark mb-2">Favicon</label>
                        <div class="visual-asset-box d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ asset($settings['favicon_path'] ?? 'assets/images/logo.png') }}" alt="Favicon" style="width: 38px; height: 38px; object-fit: contain;">
                                <div class="text-start">
                                    <div class="small fw-semibold text-dark">Icon Browser</div>
                                    <small class="text-muted" style="font-size: 0.7rem;">PNG / ICO (32x32)</small>
                                </div>
                            </div>
                            <div>
                                <label for="faviconInput" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1 cursor-pointer">
                                    Ubah
                                </label>
                                <input type="file" id="faviconInput" name="favicon" class="d-none" accept="image/*" onchange="previewImg(this, 'faviconPreview')">
                            </div>
                        </div>
                    </div>

                    <!-- Thumbnail (Social Share) -->
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold text-dark mb-2">Thumbnail (Social Share)</label>
                        <div class="visual-asset-box d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-3">
                                <img id="socialPreview" src="{{ asset($settings['social_thumbnail'] ?? 'assets/images/logo.png') }}" alt="Thumbnail" style="width: 48px; height: 38px; object-fit: contain;">
                                <div class="text-start">
                                    <div class="small fw-semibold text-dark">Logo Instansi</div>
                                    <small class="text-muted" style="font-size: 0.7rem;">Rasio 1:1 atau 16:9</small>
                                </div>
                            </div>
                            <div>
                                <label for="socialInput" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1 cursor-pointer">
                                    Ubah
                                </label>
                                <input type="file" id="socialInput" name="social_thumbnail" class="d-none" accept="image/*" onchange="previewImg(this, 'socialPreview')">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Image Hero (Background Utama Slider) -->
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <label class="form-label small fw-semibold text-dark mb-0">Image Hero (Background Utama)</label>
                        <a href="{{ route('admin.banners.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Gambar
                        </a>
                    </div>
                    <div class="form-text small mb-3">
                        Tambahkan beberapa gambar untuk slider di halaman depan. Rekomendasi: 1920 &times; 1080 piksel (16:9) atau lebih besar; fokus objek di tengah karena gambar memakai object-cover.
                    </div>

                    <!-- Daftar Slide Banner Aktif -->
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        @forelse($banners as $index => $banner)
                            <div class="slider-thumb-card text-center bg-light">
                                <div class="badge bg-dark bg-opacity-75 position-absolute top-0 start-0 m-1" style="font-size: 0.65rem;">
                                    Slide {{ $index + 1 }}
                                </div>
                                <img src="{{ asset($banner->image_url) }}" alt="{{ $banner->title }}" style="width: 100%; height: 75px; object-fit: cover;">
                                <div class="p-1 d-flex align-items-center justify-content-between bg-white border-top">
                                    <span class="small text-truncate text-muted px-1" style="font-size: 0.7rem; max-width: 75px;" title="{{ $banner->title }}">{{ $banner->title }}</span>
                                    <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus banner ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link text-danger p-0 text-decoration-none" style="font-size: 0.75rem;">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="text-muted small py-3 px-3 bg-light rounded text-center w-100">
                                <i class="bi bi-images me-1"></i> Belum ada slide banner beranda. Klik <strong>+ Tambah Gambar</strong> untuk mengunggah.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Seksi 3: Detail Kontak & Jam Operasional -->
    <div class="row settings-section">
        <div class="col-lg-3 col-md-4 mb-3 mb-md-0">
            <h6 class="fw-bold text-dark mb-1">Detail Kontak</h6>
            <p class="text-muted small">Informasi alamat dan jam operasional.</p>
        </div>
        <div class="col-lg-9 col-md-8">
            <div class="card card-custom p-4">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">
                            Email <span class="text-danger">*</span>
                        </label>
                        <input type="email" name="email" class="form-control" value="{{ $settings['email'] ?? 'perpusdawsb@gmail.com' }}" required>
                        <div class="form-text small">Wajib diisi.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">
                            Telepon <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="phone" class="form-control" value="{{ $settings['phone'] ?? '082242257065' }}" required>
                        <div class="form-text small">Wajib diisi.</div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold text-dark">
                        Alamat Lengkap <span class="text-danger">*</span>
                    </label>
                    <textarea name="address" class="form-control" rows="2" required>{{ $settings['address'] ?? 'Jalan Diponegoro No 2 Wonosobo Jawa Tengah (56319)' }}</textarea>
                    <div class="form-text small">Wajib diisi.</div>
                </div>

                <!-- Jam Operasional -->
                <div>
                    <label class="form-label small fw-semibold text-dark mb-2">
                        Jam Operasional <span class="text-danger">*</span>
                    </label>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm align-middle mb-1 text-center" style="font-size: 0.85rem;">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 25%; text-align: left;" class="ps-3">HARI</th>
                                    <th style="width: 30%;">BUKA</th>
                                    <th style="width: 30%;">TUTUP</th>
                                    <th style="width: 15%;">STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
                                @endphp
                                @foreach($days as $day)
                                    @php
                                        $hourData = $operatingHours[$day] ?? ['buka' => '08:00', 'tutup' => '16:00', 'is_tutup' => false];
                                    @endphp
                                    <tr>
                                        <td class="fw-semibold text-start ps-3">{{ $day }}</td>
                                        <td>
                                            <input type="time" name="jam[{{ $day }}][buka]" class="form-control form-control-sm text-center" value="{{ $hourData['buka'] ?? '08:00' }}">
                                        </td>
                                        <td>
                                            <input type="time" name="jam[{{ $day }}][tutup]" class="form-control form-control-sm text-center" value="{{ $hourData['tutup'] ?? '16:00' }}">
                                        </td>
                                        <td>
                                            <div class="form-check d-inline-block">
                                                <input class="form-check-input" type="checkbox" name="jam[{{ $day }}][is_tutup]" value="1" id="tutup_{{ $day }}" {{ !empty($hourData['is_tutup']) ? 'checked' : '' }}>
                                                <label class="form-check-label small" for="tutup_{{ $day }}">Tutup</label>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="form-text small">Atur jam berbeda untuk setiap hari. Hari yang dicentang akan tersimpan sebagai tutup.</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Seksi 4: Media Sosial -->
    <div class="row settings-section">
        <div class="col-lg-3 col-md-4 mb-3 mb-md-0">
            <h6 class="fw-bold text-dark mb-1">Media Sosial</h6>
            <p class="text-muted small">Terhubung dengan audiens Anda.</p>
        </div>
        <div class="col-lg-9 col-md-8">
            <div class="card card-custom p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">
                            Instagram <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-instagram text-danger"></i></span>
                            <input type="text" name="instagram_url" class="form-control" value="{{ $settings['instagram_url'] ?? 'https://www.instagram.com/arpusdawonos' }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">
                            Twitter (X) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-twitter-x"></i></span>
                            <input type="text" name="twitter_url" class="form-control" value="{{ $settings['twitter_url'] ?? '-' }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">
                            Facebook <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-facebook text-primary"></i></span>
                            <input type="text" name="facebook_url" class="form-control" value="{{ $settings['facebook_url'] ?? '-' }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">
                            YouTube Channel <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-youtube text-danger"></i></span>
                            <input type="text" name="youtube_url" class="form-control" value="{{ $settings['youtube_url'] ?? 'https://www.youtube.com/@officialarpusdaw' }}" required>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Seksi 5: Lokasi Geografis (Peta & Maps Embed) -->
    <div class="row settings-section">
        <div class="col-lg-3 col-md-4 mb-3 mb-md-0">
            <h6 class="fw-bold text-dark mb-1">Lokasi Geografis</h6>
            <p class="text-muted small">Koordinat untuk integrasi peta.</p>
        </div>
        <div class="col-lg-9 col-md-8">
            <div class="card card-custom p-4">
                <!-- Map Picker Container -->
                <div class="mb-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small fw-semibold text-dark">Peta Interaktif</span>
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1" id="btnCurrentLocation">
                            <i class="bi bi-crosshair me-1"></i> Gunakan Lokasi Saat Ini
                        </button>
                    </div>
                    <div id="mapPicker" class="shadow-sm border"></div>
                    <div class="form-text small mt-1">Klik pada peta, geser marker, atau gunakan lokasi perangkat.</div>
                </div>

                <!-- Latitude & Longitude Inputs -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">
                            Latitude <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="latitudeInput" name="latitude" class="form-control font-monospace" value="{{ $settings['latitude'] ?? '-7.359811637411016' }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">
                            Longitude <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="longitudeInput" name="longitude" class="form-control font-monospace" value="{{ $settings['longitude'] ?? '109.90157450674413' }}" required>
                    </div>
                </div>

                <!-- Google Maps Embed Field (Auto Extract Anti-404) -->
                <div>
                    <label class="form-label small fw-semibold text-dark">
                        URL / Iframe Embed Google Maps (Untuk Footer)
                    </label>
                    <textarea id="mapsEmbedInput" name="maps_embed" class="form-control font-monospace small" rows="2" placeholder='<iframe src="https://www.google.com/maps/embed?..."></iframe>'>{{ $settings['maps_embed'] ?? '' }}</textarea>
                    <div class="form-text small mb-2">
                        Anda dapat menempelkan URL atau kode <code>&lt;iframe src="..."&gt;&lt;/iframe&gt;</code> langsung dari Google Maps. Sistem secara otomatis menyaring URL embed yang valid agar tidak 404.
                    </div>

                    <!-- Live Map Preview Box -->
                    <div class="p-2 border rounded bg-light mt-2">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <small class="fw-semibold text-muted" style="font-size: 0.72rem;">PRATINJAU TAMPILAN PETA FOOTER</small>
                            <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 0.65rem;">Live Test</span>
                        </div>
                        <iframe 
                            id="mapsPreviewIframe"
                            src="{{ \App\Models\SiteSetting::getMapEmbedUrl() }}" 
                            width="100%" 
                            height="160" 
                            style="border:0; border-radius: 0.5rem;" 
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tombol Simpan Perubahan (Sesuai Halaman 4 PDF) -->
    <div class="d-flex justify-content-end mb-5">
        <button type="submit" class="btn btn-primary rounded-pill px-4 py-2.5 fw-semibold shadow-sm">
            <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
        </button>
    </div>
</form>
@endsection

@push('scripts')
<!-- Leaflet.js JS Script -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const latInput = document.getElementById('latitudeInput');
        const lngInput = document.getElementById('longitudeInput');
        const mapsEmbedInput = document.getElementById('mapsEmbedInput');
        const mapsPreviewIframe = document.getElementById('mapsPreviewIframe');

        let defaultLat = parseFloat(latInput.value) || -7.359811637411016;
        let defaultLng = parseFloat(lngInput.value) || 109.90157450674413;

        // Inisialisasi Peta Leaflet
        const map = L.map('mapPicker').setView([defaultLat, defaultLng], 17);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);

        // Marker draggable
        const marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);

        function updateMarker(lat, lng) {
            latInput.value = lat;
            lngInput.value = lng;
            marker.setLatLng([lat, lng]);
            map.panTo([lat, lng]);

            // Jika field maps_embed kosong, perbarui preview secara otomatis berdasarkan koordinat
            if (!mapsEmbedInput.value.trim()) {
                mapsPreviewIframe.src = `https://maps.google.com/maps?q=${lat},${lng}&hl=id&z=17&output=embed`;
            }
        }

        marker.on('dragend', function (e) {
            const pos = marker.getLatLng();
            updateMarker(pos.lat.toFixed(14), pos.lng.toFixed(14));
        });

        map.on('click', function (e) {
            updateMarker(e.latlng.lat.toFixed(14), e.latlng.lng.toFixed(14));
        });

        latInput.addEventListener('change', function () {
            const lat = parseFloat(this.value);
            const lng = parseFloat(lngInput.value);
            if (!isNaN(lat) && !isNaN(lng)) {
                updateMarker(lat, lng);
            }
        });

        lngInput.addEventListener('change', function () {
            const lat = parseFloat(latInput.value);
            const lng = parseFloat(this.value);
            if (!isNaN(lat) && !isNaN(lng)) {
                updateMarker(lat, lng);
            }
        });

        // Tombol Lokasi Perangkat
        document.getElementById('btnCurrentLocation').addEventListener('click', function () {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function (position) {
                    updateMarker(position.coords.latitude.toFixed(14), position.coords.longitude.toFixed(14));
                }, function () {
                    alert('Tidak dapat mendeteksi lokasi perangkat. Pastikan izin lokasi aktif.');
                });
            } else {
                alert('Browser Anda tidak mendukung deteksi lokasi perangkat.');
            }
        });

        // Real-time Sanitizer & Live Preview untuk Embed Google Maps
        mapsEmbedInput.addEventListener('input', function () {
            const val = this.value.trim();
            if (!val) {
                const lat = latInput.value || defaultLat;
                const lng = lngInput.value || defaultLng;
                mapsPreviewIframe.src = `https://maps.google.com/maps?q=${lat},${lng}&hl=id&z=17&output=embed`;
                return;
            }

            // Ekstrak src jika ada tag <iframe>
            const match = val.match(/src=["']([^"']+)["']/i);
            if (match && match[1]) {
                mapsPreviewIframe.src = match[1];
            } else if (val.startsWith('http://') || val.startsWith('https://')) {
                mapsPreviewIframe.src = val;
            }
        });
    });

    function previewImg(input, targetId) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById(targetId).src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
