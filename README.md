# 🏛️ MAHAMERU (Branch `mahameru-vibe`)
### Sistem Informasi Manajemen Arsip Hasil Alih Media
**Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Wonosobo**

Branch `mahameru-vibe` merupakan rilis besar **Versi 4.0 (Laravel Modernization Edition)** dari MAHAMERU, melanjutkan versi rilis sebelumnya (v3.2) di branch `main` dengan perombakan menyeluruh pada arsitektur framework, antarmuka pengguna (UI/UX), dan pengelolaan konten digital.

---

## 📋 Catatan Rilis & Pembaruan
> Dokumentasi riwayat rilis lengkap dapat dilihat pada [RELEASE_NOTES.md](RELEASE_NOTES.md).

### Versi 4.0 (Branch `mahameru-vibe`) — 20261029
- **re-platform:** Modernisasi penuh ke **Laravel 13 (v13.38.0)** & PHP 8.3+ (menggantikan arsitektur legacy CI3 / PHP 7.x).
- **refactor:** Arsitektur MVC bersih, Eloquent ORM relasional, dan form validation terstandar.
- **add:** Katalog Arsip publik interaktif dengan fitur instant View Switcher (**Mode Grid Galeri** vs **Mode Daftar Tabel**).
- **add:** CMS Pengaturan Website interaktif (tabel jam operasional harian, medsos, serta integrasi pemilih titik Leaflet.js & live preview Google Maps).
- **add:** Profil admin dropdown di navbar navigasi publik dan proteksi redirect buku tamu untuk pengguna login.
- **update:** Desain antarmuka modern dengan Bootstrap 5.3 (tema dark navy, tipografi rapi, dan responsif di smartphone/tablet).
- **update:** Pengamanan penyajian berkas digital (stream preview foto & lampiran melalui controller terproteksi).

<details>
<summary><b>Riwayat Versi Sebelumnya (Branch <code>main</code>)</b></summary>

- **Versi 3.2 (20260408):** Update konfigurasi email & validasi user pada login.
- **Versi 3.1 (20241023):** Grafik pengunjung unik, statistik trafik kunjungan, modal admin, & notifikasi email.
- **Versi 3.0 (20240724):** Buku tamu pengunjung, unduh arsip, QR code arsip, filter dashboard, & captcha.
</details>

---

## ⚡ Ringkasan Perubahan Arsitektur

| Aspek | Versi 3.x (`main`) | Versi 4.0 (`mahameru-vibe`) |
| :--- | :--- | :--- |
| **Framework & Engine** | CI3 / PHP 7.x | **Laravel 13 / PHP 8.3+** |
| **Katalog Publik** | Kartu grid statis | **Grid vs List Switcher** + viewer foto/lampiran |
| **Tata Letak & UI** | Layout kaku, teks rentan bertumpuk | **Bootstrap 5.3 Mobile-First** (rapi & responsif) |
| **Pengaturan Web (CMS)** | Data statis / hardcoded | **CMS Dinamis** (jam layanan harian, slider, Leaflet/Maps) |
| **Keamanan Lampiran** | Akses direct URL fisik | **Safe Stream Controller** |

---

## 🚀 Panduan Menjalankan

1. **Clone repositori (branch ini):**
   ```bash
   git clone -b mahameru-vibe https://github.com/5ch3m45/mahameru.git
   cd mahameru
   ```

2. **Pasang dependensi & siapkan environment:**
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

3. **Jalankan aplikasi:**
   ```bash
   php artisan serve
   ```
   Aplikasi siap diakses di browser melalui: `http://localhost:8000`

---

© Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Wonosobo.
