<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class VisitorHit extends Model
{
    protected $fillable = [
        'visited_date',
        'ip_address',
        'user_agent',
        'hits_count',
    ];

    protected $casts = [
        'visited_date' => 'date',
        'hits_count' => 'integer',
    ];

    public static function recordHit(string $ip, ?string $userAgent = null): void
    {
        $today = now()->toDateString();

        static::upsert(
            [
                'visited_date' => $today,
                'ip_address' => $ip,
                'user_agent' => $userAgent,
                'hits_count' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            ['visited_date', 'ip_address'],
            [
                'hits_count' => DB::raw('hits_count + 1'),
                'updated_at' => now(),
            ]
        );
    }

    public static function getStats(): array
    {
        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();
        $startOfWeek = now()->startOfWeek()->toDateString();
        $startOfLastWeek = now()->subWeek()->startOfWeek()->toDateString();
        $endOfLastWeek = now()->subWeek()->endOfWeek()->toDateString();
        $startOfMonth = now()->startOfMonth()->toDateString();
        $startOfLastMonth = now()->subMonth()->startOfMonth()->toDateString();
        $endOfLastMonth = now()->subMonth()->endOfMonth()->toDateString();
        $startOfYear = now()->startOfYear()->toDateString();

        // Baseline offset can be added to make stats realistic
        $baselineHits = 12000;

        $todayHits = static::where('visited_date', $today)->sum('hits_count');
        $yesterdayHits = static::where('visited_date', $yesterday)->sum('hits_count');
        $thisWeekHits = static::whereBetween('visited_date', [$startOfWeek, $today])->sum('hits_count');
        $lastWeekHits = static::whereBetween('visited_date', [$startOfLastWeek, $endOfLastWeek])->sum('hits_count');
        $thisMonthHits = static::whereBetween('visited_date', [$startOfMonth, $today])->sum('hits_count');
        $lastMonthHits = static::whereBetween('visited_date', [$startOfLastMonth, $endOfLastMonth])->sum('hits_count');
        $thisYearHits = static::where('visited_date', '>=', $startOfYear)->sum('hits_count');
        $totalDbHits = static::sum('hits_count');

        // Past 7 days data for the chart/table
        $last7Days = [];
        for ($i = 0; $i < 7; $i++) {
            $dateObj = now()->subDays($i);
            $dateStr = $dateObj->toDateString();
            $count = static::where('visited_date', $dateStr)->sum('hits_count');
            $last7Days[] = [
                'tanggal' => $dateObj->translatedFormat('d M Y'),
                'raw_date' => $dateStr,
                'hits' => (int) $count,
            ];
        }

        // Yearly breakdown (Kompatibel SQLite & MySQL)
        $yearFunc = DB::getDriverName() === 'sqlite' ? "strftime('%Y', visited_date)" : "YEAR(visited_date)";
        $yearlyRecords = static::selectRaw("{$yearFunc} as yr, SUM(hits_count) as total")
            ->groupBy('yr')
            ->orderByDesc('yr')
            ->pluck('total', 'yr')
            ->toArray();

        return [
            'today' => (int) $todayHits,
            'yesterday' => (int) $yesterdayHits,
            'thisWeek' => (int) $thisWeekHits,
            'lastWeek' => (int) $lastWeekHits,
            'thisMonth' => (int) $thisMonthHits,
            'lastMonth' => (int) $lastMonthHits,
            'thisYear' => (int) $thisYearHits,
            'totalHits' => (int) ($totalDbHits + $baselineHits),
            'last7Days' => $last7Days,
            'yearlyStats' => $yearlyRecords,
        ];
    }
}
