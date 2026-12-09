<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Arsip;
use App\Models\Visitor;
use App\Models\VisitorHit;
use App\Models\Aduan;
use App\Models\Klasifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $data = $this->generateReportData($request);
        return view('admin.report.index', $data);
    }

    public function print(Request $request)
    {
        $data = $this->generateReportData($request);
        return view('admin.report.print', $data);
    }

    private function generateReportData(Request $request): array
    {
        $period = $this->resolvePeriod($request);
        $startDate = $period['start'];
        $endDate = $period['end'];
        $periodeLabel = $period['label'];

        // 1. Total Hari dalam Periode
        $daysCount = max(1, (int) round((strtotime($endDate) - strtotime($startDate)) / 86400) + 1);

        // 2. Visitor Buku Tamu dalam rentang tanggal
        $visitorCount = Visitor::whereBetween('created_at', [
            $startDate . ' 00:00:00', 
            $endDate . ' 23:59:59'
        ])->count();

        // 3. Visitor Hits (Aktivitas Halaman Portal)
        $hitsCount = (int) VisitorHit::whereBetween('visited_date', [$startDate, $endDate])
            ->sum('hits_count');

        // Jika hits masih 0 (misal baru pasang hari ini), ambil baseline dari total bila tanggal mencakup hari ini
        if ($hitsCount === 0 && $startDate <= date('Y-m-d') && $endDate >= date('Y-m-d')) {
            $hitsCount = (int) VisitorHit::sum('hits_count');
        }

        $avgHitsPerDay = round($hitsCount / $daysCount, 1);

        // 4. Statistik Aduan Masyarakat
        $aduanCount = Aduan::whereBetween('created_at', [
            $startDate . ' 00:00:00', 
            $endDate . ' 23:59:59'
        ])->count();

        $aduanSelesai = Aduan::whereBetween('created_at', [
            $startDate . ' 00:00:00', 
            $endDate . ' 23:59:59'
        ])->where('status', 'selesai')->count();

        $aduanMenunggu = Aduan::whereBetween('created_at', [
            $startDate . ' 00:00:00', 
            $endDate . ' 23:59:59'
        ])->where('status', 'menunggu')->count();

        // 5. Top 15 Arsip Paling Banyak Diakses / Diminati Publik
        $topArsip = Arsip::with(['klasifikasi', 'lampirans'])
            ->where('status', '!=', 'sampah')
            ->orderByDesc('viewers_count')
            ->limit(15)
            ->get();

        // 6. Distribusi Pemanfaatan Berdasarkan Klasifikasi
        $klasifikasiStats = Klasifikasi::withCount('arsips')
            ->orderByDesc('arsips_count')
            ->limit(8)
            ->get();

        // 7. Pengunjung Terbaru dalam periode
        $recentVisitors = Visitor::whereBetween('created_at', [
            $startDate . ' 00:00:00', 
            $endDate . ' 23:59:59'
        ])->latest('id')->limit(8)->get();

        return compact(
            'period',
            'startDate',
            'endDate',
            'periodeLabel',
            'daysCount',
            'visitorCount',
            'hitsCount',
            'avgHitsPerDay',
            'aduanCount',
            'aduanSelesai',
            'aduanMenunggu',
            'topArsip',
            'klasifikasiStats',
            'recentVisitors'
        );
    }

    private function resolvePeriod(Request $request): array
    {
        $periodeType = $request->get('periode_type', 'bulanan');
        $tahun = (int) $request->get('tahun', date('Y'));
        $bulan = (int) $request->get('bulan', date('n'));
        $tw = (int) $request->get('tw', ceil(date('n') / 3));
        $sem = (int) $request->get('sem', date('n') <= 6 ? 1 : 2);

        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        if ($periodeType === 'triwulan') {
            switch ($tw) {
                case 1: $start = "$tahun-01-01"; $end = "$tahun-03-31"; $label = "Triwulan I (Januari - Maret $tahun)"; break;
                case 2: $start = "$tahun-04-01"; $end = "$tahun-06-30"; $label = "Triwulan II (April - Juni $tahun)"; break;
                case 3: $start = "$tahun-07-01"; $end = "$tahun-09-30"; $label = "Triwulan III (Juli - September $tahun)"; break;
                default: $start = "$tahun-10-01"; $end = "$tahun-12-31"; $label = "Triwulan IV (Oktober - Desember $tahun)"; break;
            }
        } elseif ($periodeType === 'semester') {
            if ($sem === 1) {
                $start = "$tahun-01-01"; $end = "$tahun-06-30"; $label = "Semester I (Januari - Juni $tahun)";
            } else {
                $start = "$tahun-07-01"; $end = "$tahun-12-31"; $label = "Semester II (Juli - Desember $tahun)";
            }
        } elseif ($periodeType === 'tahunan') {
            $start = "$tahun-01-01"; $end = "$tahun-12-31"; $label = "Tahun Kalender $tahun";
        } elseif ($periodeType === 'kustom') {
            $start = $request->get('start_date', date('Y-m-01'));
            $end = $request->get('end_date', date('Y-m-d'));
            $label = "Rentang Tanggal " . date('d/m/Y', strtotime($start)) . " s/d " . date('d/m/Y', strtotime($end));
        } else { // default 'bulanan'
            $start = sprintf("%04d-%02d-01", $tahun, $bulan);
            $end = date("Y-m-t", strtotime($start));
            $label = "Bulan " . ($namaBulan[$bulan] ?? 'Bulan') . " $tahun";
        }

        return [
            'type' => $periodeType,
            'start' => $start,
            'end' => $end,
            'label' => $label,
            'tahun' => $tahun,
            'bulan' => $bulan,
            'tw' => $tw,
            'sem' => $sem,
            'namaBulan' => $namaBulan,
        ];
    }
}
