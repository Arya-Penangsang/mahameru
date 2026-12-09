@extends('layouts.admin')

@section('title', 'Laporan & Statistik Eksekutif')
@section('page_title', 'Laporan Eksekutif')

@section('content')
<div class="container-fluid px-0">

    <!-- Header & Action -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-primary">
                <i class="bi bi-file-earmark-bar-graph-fill me-2"></i> Laporan Pelayanan & Rekapitulasi Arsip
            </h4>
            <p class="text-muted small mb-0">
                Pemantauan statistik buku tamu, tren trafik, dan daftar arsip paling banyak diakses masyarakat.
            </p>
        </div>
        <div>
            <!-- Tombol Cetak / Ekspor PDF -->
            <a href="{{ route('admin.report.print', request()->all()) }}" target="_blank" class="btn btn-danger rounded-pill px-4 py-2 fw-bold shadow-sm d-inline-flex align-items-center gap-2">
                <i class="bi bi-printer-fill fs-5"></i>
                <span>Cetak / Ekspor PDF</span>
            </a>
        </div>
    </div>

    <!-- FILTER PERIODE DENGAN TAB CEPAT (BULANAN, TRIWULAN, SEMESTER, TAHUNAN) -->
    <div class="card card-custom p-4 mb-4 border-0 shadow-sm">
        <div class="mb-3">
            <span class="fw-bold small text-muted text-uppercase" style="letter-spacing: 0.05em;">
                Pilih Skala Waktu Pelaporan:
            </span>
            <div class="nav nav-pills mt-2 gap-2" id="periodTabs" role="tablist">
                <a href="{{ route('admin.report.index', ['periode_type' => 'bulanan', 'tahun' => $period['tahun'], 'bulan' => $period['bulan']]) }}" 
                   class="nav-link py-1.5 px-3 rounded-pill small fw-bold {{ $period['type'] === 'bulanan' ? 'active bg-primary text-white' : 'btn-light border' }}">
                    <i class="bi bi-calendar-month me-1"></i> Bulanan
                </a>
                <a href="{{ route('admin.report.index', ['periode_type' => 'triwulan', 'tahun' => $period['tahun'], 'tw' => $period['tw']]) }}" 
                   class="nav-link py-1.5 px-3 rounded-pill small fw-bold {{ $period['type'] === 'triwulan' ? 'active bg-primary text-white' : 'btn-light border' }}">
                    <i class="bi bi-calendar3-range me-1"></i> Triwulan (3 Bulan)
                </a>
                <a href="{{ route('admin.report.index', ['periode_type' => 'semester', 'tahun' => $period['tahun'], 'sem' => $period['sem']]) }}" 
                   class="nav-link py-1.5 px-3 rounded-pill small fw-bold {{ $period['type'] === 'semester' ? 'active bg-primary text-white' : 'btn-light border' }}">
                    <i class="bi bi-calendar2-range me-1"></i> Semester (6 Bulan)
                </a>
                <a href="{{ route('admin.report.index', ['periode_type' => 'tahunan', 'tahun' => $period['tahun']]) }}" 
                   class="nav-link py-1.5 px-3 rounded-pill small fw-bold {{ $period['type'] === 'tahunan' ? 'active bg-primary text-white' : 'btn-light border' }}">
                    <i class="bi bi-calendar-event me-1"></i> Tahunan
                </a>
                <a href="{{ route('admin.report.index', ['periode_type' => 'kustom', 'start_date' => $startDate, 'end_date' => $endDate]) }}" 
                   class="nav-link py-1.5 px-3 rounded-pill small fw-bold {{ $period['type'] === 'kustom' ? 'active bg-primary text-white' : 'btn-light border' }}">
                    <i class="bi bi-sliders me-1"></i> Rentang Kustom
                </a>
            </div>
        </div>

        <form action="{{ route('admin.report.index') }}" method="GET" class="border-top pt-3 mt-2">
            <input type="hidden" name="periode_type" value="{{ $period['type'] }}">

            <div class="row g-3 align-items-end">
                @if($period['type'] === 'bulanan')
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-muted">Bulan</label>
                        <select name="bulan" class="form-select form-select-sm" onchange="this.form.submit()">
                            @foreach($period['namaBulan'] as $num => $nama)
                                <option value="{{ $num }}" {{ $period['bulan'] == $num ? 'selected' : '' }}>{{ $nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold text-muted">Tahun</label>
                        <select name="tahun" class="form-select form-select-sm" onchange="this.form.submit()">
                            @for($y = date('Y'); $y >= 2020; $y--)
                                <option value="{{ $y }}" {{ $period['tahun'] == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>

                @elseif($period['type'] === 'triwulan')
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Periode Triwulan</label>
                        <select name="tw" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="1" {{ $period['tw'] == 1 ? 'selected' : '' }}>Triwulan I (Januari - Maret)</option>
                            <option value="2" {{ $period['tw'] == 2 ? 'selected' : '' }}>Triwulan II (April - Juni)</option>
                            <option value="3" {{ $period['tw'] == 3 ? 'selected' : '' }}>Triwulan III (Juli - September)</option>
                            <option value="4" {{ $period['tw'] == 4 ? 'selected' : '' }}>Triwulan IV (Oktober - Desember)</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold text-muted">Tahun</label>
                        <select name="tahun" class="form-select form-select-sm" onchange="this.form.submit()">
                            @for($y = date('Y'); $y >= 2020; $y--)
                                <option value="{{ $y }}" {{ $period['tahun'] == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>

                @elseif($period['type'] === 'semester')
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Periode Semester</label>
                        <select name="sem" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="1" {{ $period['sem'] == 1 ? 'selected' : '' }}>Semester I (Januari - Juni)</option>
                            <option value="2" {{ $period['sem'] == 2 ? 'selected' : '' }}>Semester II (Juli - Desember)</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold text-muted">Tahun</label>
                        <select name="tahun" class="form-select form-select-sm" onchange="this.form.submit()">
                            @for($y = date('Y'); $y >= 2020; $y--)
                                <option value="{{ $y }}" {{ $period['tahun'] == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>

                @elseif($period['type'] === 'tahunan')
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-muted">Tahun Kalender</label>
                        <select name="tahun" class="form-select form-select-sm" onchange="this.form.submit()">
                            @for($y = date('Y'); $y >= 2020; $y--)
                                <option value="{{ $y }}" {{ $period['tahun'] == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>

                @else
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-muted">Mulai Tanggal</label>
                        <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-muted">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3 w-100 fw-semibold">
                            <i class="bi bi-filter"></i> Terapkan
                        </button>
                    </div>
                @endif

                <div class="col-md ms-auto text-md-end text-muted small">
                    <span class="badge bg-primary-subtle text-primary border px-3 py-2 rounded-pill">
                        <i class="bi bi-calendar-check me-1"></i> Periode Terpilih: <strong>{{ $periodeLabel }}</strong>
                    </span>
                </div>
            </div>
        </form>
    </div>

    <!-- KPI Summary Cards -->
    <div class="row g-3 mb-4">
        <!-- Buku Tamu Digital -->
        <div class="col-sm-6 col-xl-3">
            <div class="card card-custom p-4 border-0 shadow-sm h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Buku Tamu Digital</span>
                    <div class="rounded-circle p-2 bg-primary-subtle text-primary">
                        <i class="bi bi-people-fill fs-5"></i>
                    </div>
                </div>
                <h2 class="fw-bold text-primary mb-1">{{ number_format($visitorCount) }}</h2>
                <small class="text-success"><i class="bi bi-check-circle-fill"></i> Pengunjung terdata</small>
            </div>
        </div>

        <!-- Total Hits Akses Portal -->
        <div class="col-sm-6 col-xl-3">
            <div class="card card-custom p-4 border-0 shadow-sm h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Trafik Akses Portal (Hits)</span>
                    <div class="rounded-circle p-2 bg-success-subtle text-success">
                        <i class="bi bi-graph-up-arrow fs-5"></i>
                    </div>
                </div>
                <h2 class="fw-bold text-success mb-1">{{ number_format($hitsCount) }}</h2>
                <small class="text-muted">Rata-rata: <strong class="text-dark">{{ $avgHitsPerDay }}</strong> / hari</small>
            </div>
        </div>

        <!-- Aduan Masuk -->
        <div class="col-sm-6 col-xl-3">
            <div class="card card-custom p-4 border-0 shadow-sm h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Tiket Aduan Warga</span>
                    <div class="rounded-circle p-2 bg-warning-subtle text-warning">
                        <i class="bi bi-chat-dots-fill fs-5"></i>
                    </div>
                </div>
                <h2 class="fw-bold text-warning mb-1">{{ number_format($aduanCount) }}</h2>
                <small class="text-muted">{{ $aduanMenunggu }} menunggu respon</small>
            </div>
        </div>

        <!-- Aduan Selesai -->
        <div class="col-sm-6 col-xl-3">
            <div class="card card-custom p-4 border-0 shadow-sm h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Aduan Selesai Ditanggapi</span>
                    <div class="rounded-circle p-2 bg-info-subtle text-info">
                        <i class="bi bi-shield-check fs-5"></i>
                    </div>
                </div>
                <h2 class="fw-bold text-info mb-1">{{ number_format($aduanSelesai) }}</h2>
                <small class="text-success">
                    Tuntas: {{ $aduanCount > 0 ? round(($aduanSelesai / $aduanCount) * 100) : 100 }}%
                </small>
            </div>
        </div>
    </div>

    <!-- DAFTAR ARSIP PALING BANYAK DIAKSES (TOP MOST ACCESSED ARCHIVES) -->
    <div class="card card-custom border-0 shadow-sm p-4 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3 pb-2 border-bottom">
            <div>
                <h5 class="fw-bold mb-1 text-dark d-flex align-items-center gap-2">
                    <i class="bi bi-trophy-fill text-warning fs-4"></i>
                    <span>Daftar 15 Arsip Paling Banyak Diakses & Diminati</span>
                </h5>
                <small class="text-muted">Diurutkan berdasarkan frekuensi pemanfaatan pembaca dan unduhan dokumen.</small>
            </div>
            <span class="badge bg-warning-subtle text-warning border px-3 py-1.5 rounded-pill">
                Top Peringkat Nasional & Daerah
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;" class="text-center">Rank</th>
                        <th>Nomor & Uraian Naskah Arsip</th>
                        <th>Kategori Klasifikasi</th>
                        <th>Instansi Pencipta</th>
                        <th>Lokasi Simpan Fisik</th>
                        <th class="text-center" style="width: 120px;">Frekuensi Akses</th>
                        <th class="text-end" style="width: 80px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topArsip as $index => $arsip)
                        <tr>
                            <td class="text-center">
                                @if($index == 0)
                                    <span class="badge bg-warning text-dark rounded-circle p-2" title="Juara 1"><i class="bi bi-award-fill"></i> #1</span>
                                @elseif($index == 1)
                                    <span class="badge bg-secondary text-white rounded-circle p-2" title="Juara 2"><i class="bi bi-award-fill"></i> #2</span>
                                @elseif($index == 2)
                                    <span class="badge bg-danger text-white rounded-circle p-2" title="Juara 3"><i class="bi bi-award-fill"></i> #3</span>
                                @else
                                    <span class="badge bg-light text-muted border px-2 py-1">#{{ $index + 1 }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-dark font-monospace mb-1">
                                    <a href="{{ route('admin.arsip.show', $arsip->id) }}" class="text-dark text-decoration-none">
                                        #{{ $arsip->nomor ?? 'Tanpa Nomor' }}
                                    </a>
                                </div>
                                <div class="text-truncate text-muted" style="max-width: 320px;" title="{{ $arsip->informasi }}">
                                    {{ $arsip->informasi }}
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                    {{ $arsip->klasifikasi->kode ?? '-' }}
                                </span>
                                <small class="text-muted d-block text-truncate" style="max-width: 160px;">
                                    {{ $arsip->klasifikasi->nama ?? '-' }}
                                </small>
                            </td>
                            <td>
                                <small class="text-muted">{{ $arsip->pencipta ?? 'Pemerintah Kab. Wonosobo' }}</small>
                            </td>
                            <td>
                                <span class="badge bg-light text-secondary border px-2 py-1">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                    {{ $arsip->keterangan_fisik ?: 'Boks Standar Depo' }}
                                </span>
                            </td>
                            <td class="text-center fw-bold font-monospace text-primary fs-6">
                                {{ number_format($arsip->viewers_count) }}x
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.arsip.show', $arsip->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1" title="Lihat Berkas">
                                    Rinci
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada data arsip tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- DISTRIBUSI KLASIFIKASI & PENGUNJUNG BUKU TAMU TERBARU -->
    <div class="row g-4 mb-4">
        <!-- Klasifikasi Pemanfaatan -->
        <div class="col-lg-6">
            <div class="card card-custom p-4 border-0 shadow-sm h-100">
                <h6 class="fw-bold mb-1 text-dark">
                    <i class="bi bi-pie-chart-fill text-primary me-2"></i> Pemanfaatan Berdasarkan Kode Klasifikasi
                </h6>
                <small class="text-muted d-block mb-3">Distribusi volume naskah arsip per urusan pemerintahan.</small>

                <div class="space-y-3">
                    @foreach($klasifikasiStats as $k)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="fw-semibold text-truncate" style="max-width: 280px;">
                                    <strong>{{ $k->kode }}</strong> &mdash; {{ $k->nama }}
                                </span>
                                <span class="fw-bold text-primary font-monospace">{{ number_format($k->arsips_count) }} arsip</span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                @php
                                    $max = $klasifikasiStats->first()->arsips_count ?: 1;
                                    $percent = min(100, round(($k->arsips_count / $max) * 100));
                                @endphp
                                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Pengunjung Buku Tamu dalam Periode -->
        <div class="col-lg-6">
            <div class="card card-custom p-4 border-0 shadow-sm h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-people-fill text-success me-2"></i> Resepsionis Buku Tamu Terkini
                    </h6>
                    <a href="{{ route('admin.visitor.index') }}" class="small text-primary text-decoration-none fw-semibold">Kelola Semua &rarr;</a>
                </div>
                <small class="text-muted d-block mb-3">Pengunjung digital yang datang pada rentang periode ini.</small>

                <div class="d-flex flex-column gap-2">
                    @forelse($recentVisitors as $v)
                        <div class="p-2.5 border rounded-3 small d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-bold text-dark d-block">{{ $v->nama }}</span>
                                <span class="text-muted" style="font-size: 0.75rem;">Keperluan: {{ Str::limit($v->tujuan ?? 'Pencarian Dokumen', 40) }}</span>
                            </div>
                            <span class="badge bg-light text-muted border font-monospace">{{ $v->created_at->format('d/m/Y') }}</span>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted small">Belum ada pengunjung pada rentang periode ini.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
