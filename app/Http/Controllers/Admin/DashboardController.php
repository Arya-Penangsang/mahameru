<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Arsip;
use App\Models\Aduan;
use App\Models\Visitor;
use App\Models\Klasifikasi;
use App\Models\User;
use App\Models\Post;
use App\Models\VisitorHit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // 1. Query arsip berdasarkan otoritas role
        $arsipQuery = Arsip::query();
        if ($user->hasRole('arsip_publik') && !$user->hasRole('arsip_semua') && !$user->hasRole('admin')) {
            $arsipQuery->where('level', 'publik');
        }

        $totalArsip = (clone $arsipQuery)->count();
        $arsipPublik = (clone $arsipQuery)->where('level', 'publik')->count();
        $arsipRahasia = (clone $arsipQuery)->where('level', 'rahasia')->count();
        $totalViewers = (clone $arsipQuery)->sum('viewers_count');

        $totalVisitor = Visitor::count();
        $aduanMenunggu = Aduan::where('status', 'menunggu')->count();
        $totalPengelola = User::count();

        // 2. Statistik Postingan & Artikel (Kompatibel SQLite & MySQL)
        $totalPost = Post::count();
        $yearFunc = DB::getDriverName() === 'sqlite' ? "strftime('%Y', created_at)" : "YEAR(created_at)";
        $postsYearly = Post::selectRaw("{$yearFunc} as yr, COUNT(*) as count")
            ->groupBy('yr')
            ->orderByDesc('yr')
            ->pluck('count', 'yr')
            ->toArray();

        // Pastikan ada baseline tahun sekarang jika masih kosong
        if (empty($postsYearly)) {
            $postsYearly = [now()->year => $totalPost];
        }

        // 3. Statistik Pengunjung Live (Visitor & Hits)
        $visitorStats = VisitorHit::getStats();

        // 4. Data Aktivitas Terbaru
        $latestArsips = (clone $arsipQuery)
            ->with(['klasifikasi', 'user'])
            ->latest('id')
            ->take(5)
            ->get();

        $latestAduans = Aduan::latest('id')->take(5)->get();

        $topKlasifikasi = Klasifikasi::withCount('arsips')
            ->orderByDesc('arsips_count')
            ->take(6)
            ->get();

        // 5. Tren Bulanan (6 Bulan Terakhir) untuk Grafik Interaktif ApexCharts
        $chartMonths = [];
        $chartVisitors = [];
        $chartHits = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthStart = date('Y-m-01', strtotime("-$i months"));
            $monthEnd = date('Y-m-t', strtotime("-$i months"));
            $chartMonths[] = date('M Y', strtotime("-$i months"));
            
            $chartVisitors[] = Visitor::whereBetween('created_at', [$monthStart . ' 00:00:00', $monthEnd . ' 23:59:59'])->count();
            $chartHits[] = (int) VisitorHit::whereBetween('visited_date', [$monthStart, $monthEnd])->sum('hits_count');
        }

        return view('admin.dashboard', compact(
            'totalArsip',
            'arsipPublik',
            'arsipRahasia',
            'totalViewers',
            'totalVisitor',
            'aduanMenunggu',
            'totalPengelola',
            'totalPost',
            'postsYearly',
            'visitorStats',
            'latestArsips',
            'latestAduans',
            'topKlasifikasi',
            'chartMonths',
            'chartVisitors',
            'chartHits'
        ));
    }
}
