# Release Information

## Versi 4.0 - 20261029 (Branch: mahameru-vibe)
- **re-platform:** Migrasi penuh arsitektur sistem ke **Laravel 13 (v13.38.0)** & PHP 8.3+
- **refactor:** Arsitektur MVC terstandar, Eloquent ORM relasional, & form request validation
- **add:** Katalog Arsip publik fleksibel dengan instant View Switcher (Mode Grid Galeri vs Mode Daftar Tabel)
- **add:** CMS Pengaturan Website interaktif (tabel jam operasional harian, tautan medsos, Leaflet.js koordinat picker & live preview Google Maps embed)
- **add:** Dropdown user profile di navbar publik & proteksi pengalihan buku tamu untuk admin yang sudah login
- **update:** Modernisasi antarmuka dengan Bootstrap 5.3 responsif (tema dark navy, tipografi rapi, & mobile-first)
- **update:** Pengamanan penyajian berkas digital (stream preview foto & lampiran melalui controller terproteksi)

---

## Versi 3.2 - 20260408
- **update:** email config
- **add:** user validation on login

---

## Versi 3.1 - 20241023
- **fix:** email config
- **fix:** modal tambah admin
- **add:** Grafik Pengunjung Unik
- **add:** Trafik Kunjungan hari ini, minggu ini, bulan ini
- **add:** statistik Pengunjung Terdaftar
- **add:** Top Pengunjung
- **update:** email forgot password
- **update:** email tambah admin
- **update:** Grafik Pengunjung -> Kunjungan
- **update:** Total Pengunjung -> Trafik Kunjungan

---

## Versi 3.0 - 20240724
- **add:** buku tamu pengunjung
- **add:** download arsip
- **add:** qr code arsip
- **add:** filter rentang (harian, mingguan, bulanan & tahunan) grafik dashboard
- **add:** footer copyright
- **update:** tampilan table arsip dashboard
- **update:** sess_expiration. 2jam > 24jam
- **fix:** captcha library
- **fix:** pagination table arsip detail admin
- **fix:** default photo profile pengelola
