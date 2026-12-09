@extends('layouts.admin')

@section('title', 'Ringkasan Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
    <div>
        <h4 class="fw-bold mb-1 text-primary">Dashboard Eksekutif</h4>
        <p class="text-muted small mb-0">Ringkasan performa portal, visualisasi tren trafik, dan statistik kearsipan terkini.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.report.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
            <i class="bi bi-file-earmark-bar-graph me-1"></i> Laporan Lengkap
        </a>
        <a href="{{ route('admin.arsip.create') }}" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> Input Arsip
        </a>
    </div>
</div>

<!-- GOWEB & Kearsipan Style Analytic Cards -->
<div class="row g-3 mb-4">
    <!-- Total Arsip Tersimpan -->
    <div class="col-xl-3 col-md-6">
        <div class="card card-custom p-4 h-100 border-0 shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-semibold">Total Arsip</span>
                <div class="rounded-circle p-2 bg-primary-subtle text-primary">
                    <i class="bi bi-archive-fill"></i>
                </div>
            </div>
            <h2 class="fw-bold text-primary mb-1">{{ number_format($totalArsip, 0, ',', '.') }}</h2>
            <div class="small text-muted d-flex gap-2">
                <span class="text-success"><i class="bi bi-check-circle-fill"></i> {{ $arsipPublik }} Publik</span>
                <span>•</span>
                <span class="text-secondary">{{ $arsipRahasia }} Rahasia</span>
            </div>
        </div>
    </div>

    <!-- Total Pengunjung Buku Tamu -->
    <div class="col-xl-3 col-md-6">
        <div class="card card-custom p-4 h-100 border-0 shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-semibold">Buku Tamu</span>
                <div class="rounded-circle p-2 bg-success-subtle text-success">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
            <h2 class="fw-bold text-success mb-1">{{ number_format($totalVisitor, 0, ',', '.') }}</h2>
            <span class="text-muted small">Tercatat di resepsionis digital</span>
        </div>
    </div>

    <!-- Hits Hari Ini & Kemarin -->
    <div class="col-xl-3 col-md-6">
        <div class="card card-custom p-4 h-100 border-0 shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-semibold">Visitor Hari Ini</span>
                <div class="rounded-circle p-2 bg-danger-subtle text-danger">
                    <i class="bi bi-fire"></i>
                </div>
            </div>
            <h2 class="fw-bold text-danger mb-1">{{ number_format($visitorStats['today'], 0, ',', '.') }}</h2>
            <span class="text-muted small">Kemarin: <strong class="text-dark">{{ number_format($visitorStats['yesterday'], 0, ',', '.') }}</strong> hits</span>
        </div>
    </div>

    <!-- Total Hits Akumulatif -->
    <div class="col-xl-3 col-md-6">
        <div class="card card-custom p-4 h-100 border-0 shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-semibold">Total Hits Portal</span>
                <div class="rounded-circle p-2 bg-info-subtle text-info">
                    <i class="bi bi-activity"></i>
                </div>
            </div>
            <h2 class="fw-bold text-dark mb-1">{{ number_format($visitorStats['totalHits'], 0, ',', '.') }}</h2>
            <span class="text-muted small">Tahun ini: <strong class="text-primary">{{ number_format($visitorStats['thisYear'], 0, ',', '.') }}</strong></span>
        </div>
    </div>
</div>

<!-- SECTION 1: VISUAL GRAFIK APEXCHARTS (MENGADOPSI KECANGGIHAN 8000) -->
<div class="row g-4 mb-4">
    <!-- Area Spline Chart: Tren Trafik 6 Bulan Terakhir (8 cols) -->
    <div class="col-lg-8">
        <div class="card card-custom p-4 h-100 border-0 shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                <div>
                    <h6 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-graph-up-arrow text-primary me-2"></i> Tren Trafik Layanan (6 Bulan Terakhir)
                    </h6>
                    <small class="text-muted">Perbandingan intensitas akses portal (Hits) vs kunjungan fisik/buku tamu digital.</small>
                </div>
                <span class="badge bg-primary-subtle text-primary border rounded-pill px-3 py-1">
                    Realtime Spline
                </span>
            </div>
            <div id="chartMonthlyTrends" style="min-height: 290px;"></div>
        </div>
    </div>

    <!-- Donut Chart: Distribusi Klasifikasi Arsip (4 cols) -->
    <div class="col-lg-4">
        <div class="card card-custom p-4 h-100 border-0 shadow-sm d-flex flex-col justify-content-between">
            <div>
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <div>
                        <h6 class="fw-bold mb-1 text-dark">
                            <i class="bi bi-pie-chart-fill text-info me-2"></i> Klasifikasi Terpopuler
                        </h6>
                        <small class="text-muted">Distribusi data arsip per kategori.</small>
                    </div>
                </div>
                <div id="chartKlasifikasiDonut" style="min-height: 250px;"></div>
            </div>
            <div class="pt-3 border-top mt-2 text-center">
                <a href="{{ route('admin.klasifikasi.index') }}" class="small text-primary text-decoration-none fw-semibold">
                    Kelola Semua Master Klasifikasi &rarr;
                </a>
            </div>
        </div>
    </div>
</div>

<!-- SECTION 2: GRAFIK & TABEL 7 HARI TERAKHIR -->
<div class="card card-custom p-4 mb-4 border-0 shadow-sm">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h6 class="fw-bold mb-1"><i class="bi bi-calendar-week text-primary me-2"></i> Aktivitas 7 Hari Terakhir</h6>
            <span class="text-muted small">Rincian harian akumulasi trafik pengunjung portal</span>
        </div>
        <span class="badge bg-primary-subtle text-primary border">Live Log</span>
    </div>

    <div class="row g-3 align-items-center">
        <!-- Mini Bar Chart (7 Hari) -->
        <div class="col-lg-7">
            <div id="chartLast7Days" style="min-height: 180px;"></div>
        </div>
        <!-- Table 7 Hari -->
        <div class="col-lg-5">
            <div class="table-responsive border rounded-3">
                <table class="table table-sm table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" style="width: 60%;">Tanggal</th>
                            <th class="text-end pe-3" style="width: 40%;">Jumlah Hit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($visitorStats['last7Days'] as $row)
                            <tr>
                                <td class="ps-3 fw-semibold text-dark">
                                    <i class="bi bi-calendar3 me-1 text-muted"></i> {{ $row['tanggal'] }}
                                </td>
                                <td class="text-end pe-3 fw-bold font-monospace text-primary">
                                    {{ number_format($row['hits'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- SECTION 3: AKTIVITAS & ADUAN TERBARU -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card card-custom p-4 h-100 border-0 shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-archive-fill text-primary me-2"></i> Arsip Terbaru Masuk</h6>
                <a href="{{ route('admin.arsip.index') }}" class="small text-primary text-decoration-none fw-semibold">Lihat Semua &rarr;</a>
            </div>

            @if($latestArsips->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nomor & Informasi</th>
                                <th>Klasifikasi</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($latestArsips as $a)
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark">#{{ $a->nomor ?? '-' }}</div>
                                        <small class="text-muted text-truncate d-block" style="max-width: 280px;">{{ $a->informasi }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border">{{ $a->klasifikasi->kode ?? '-' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $a->status === 'publikasi' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }}">
                                            {{ ucfirst($a->status) }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.arsip.show', $a->id) }}" class="btn btn-sm btn-outline-primary rounded-circle p-1" style="width: 28px; height: 28px;" title="Lihat">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4 text-muted small">Belum ada arsip yang diinputkan.</div>
            @endif
        </div>
    </div>

    <!-- Aduan Masuk -->
    <div class="col-lg-4">
        <div class="card card-custom p-4 h-100 border-0 shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-chat-left-dots text-warning me-2"></i> Aduan Masuk</h6>
                <a href="{{ route('admin.aduan.index') }}" class="small text-primary text-decoration-none fw-semibold">Kelola &rarr;</a>
            </div>

            <div class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-light mb-3">
                <div>
                    <span class="small text-muted d-block">Menunggu Tanggapan</span>
                    <h4 class="fw-bold mb-0 text-warning">{{ $aduanMenunggu }}</h4>
                </div>
                <div class="rounded-circle bg-warning-subtle text-warning p-2">
                    <i class="bi bi-clock-history fs-4"></i>
                </div>
            </div>

            @if($latestAduans->isNotEmpty())
                <div class="d-flex flex-column gap-2">
                    @foreach($latestAduans as $aduan)
                        <div class="p-2 border rounded-3 small">
                            <div class="d-flex justify-content-between">
                                <span class="fw-bold text-dark">{{ $aduan->nama }}</span>
                                <span class="badge {{ $aduan->status === 'menunggu' ? 'bg-warning text-dark' : 'bg-success' }}" style="font-size: 0.65rem;">
                                    {{ ucfirst($aduan->status) }}
                                </span>
                            </div>
                            <small class="text-muted text-truncate d-block">{{ $aduan->subjek }}</small>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-3 text-muted small">Tidak ada aduan aktif.</div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1. Chart Tren 6 Bulan Terakhir
    const chartMonths = @json($chartMonths);
    const chartVisitors = @json($chartVisitors);
    const chartHits = @json($chartHits);

    const optionsMonthly = {
        series: [{
            name: 'Aktivitas Hits Portal',
            data: chartHits
        }, {
            name: 'Kunjungan Buku Tamu',
            data: chartVisitors
        }],
        chart: {
            type: 'area',
            height: 290,
            toolbar: { show: false },
            fontFamily: 'inherit',
        },
        colors: ['#0d6efd', '#198754'],
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 2.5 },
        xaxis: {
            categories: chartMonths,
            labels: { style: { colors: '#6c757d', fontSize: '11px' } }
        },
        yaxis: {
            labels: { style: { colors: '#6c757d', fontSize: '11px' } }
        },
        legend: { position: 'top', horizontalAlign: 'right' },
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.45,
                opacityTo: 0.05,
                stops: [0, 90, 100]
            }
        },
        tooltip: { theme: 'dark' }
    };

    const monthlyChart = new ApexCharts(document.querySelector("#chartMonthlyTrends"), optionsMonthly);
    monthlyChart.render();

    // 2. Chart Donut Klasifikasi
    const topKlas = @json($topKlasifikasi);
    const klasLabels = topKlas.map(k => k.kode + ' (' + k.nama + ')');
    const klasSeries = topKlas.map(k => k.arsips_count);

    const optionsKlasifikasi = {
        series: klasSeries,
        chart: {
            type: 'donut',
            height: 250,
            fontFamily: 'inherit',
        },
        labels: klasLabels,
        colors: ['#0d6efd', '#198754', '#ffc107', '#0dcaf0', '#6f42c1', '#d63384'],
        legend: { position: 'bottom', fontSize: '10px' },
        dataLabels: { enabled: false },
        tooltip: { theme: 'dark' }
    };

    const klasChart = new ApexCharts(document.querySelector("#chartKlasifikasiDonut"), optionsKlasifikasi);
    klasChart.render();

    // 3. Mini Bar Chart 7 Hari Terakhir
    const last7DaysData = @json($visitorStats['last7Days']);
    const daysCategories = last7DaysData.map(d => d.tanggal);
    const daysHits = last7DaysData.map(d => d.hits);

    const options7Days = {
        series: [{
            name: 'Jumlah Hit',
            data: daysHits
        }],
        chart: {
            type: 'bar',
            height: 180,
            toolbar: { show: false },
            fontFamily: 'inherit',
        },
        colors: ['#0d6efd'],
        plotOptions: {
            bar: {
                borderRadius: 4,
                columnWidth: '45%',
            }
        },
        dataLabels: { enabled: false },
        xaxis: {
            categories: daysCategories,
            labels: { style: { colors: '#6c757d', fontSize: '10px' } }
        },
        yaxis: {
            labels: { style: { colors: '#6c757d', fontSize: '10px' } }
        },
        tooltip: { theme: 'dark' }
    };

    const daysChart = new ApexCharts(document.querySelector("#chartLast7Days"), options7Days);
    daysChart.render();
});
</script>
@endpush
