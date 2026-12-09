<?php

namespace App\Console\Commands;

use App\Models\Arsip;
use App\Models\Lampiran;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

class HealthCheckCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mahameru:health-check 
                            {--sync : Otomatis verifikasi dan perbarui ukuran berkas yang ditemukan di disk}
                            {--clear-cache : Hapus cache counter dashboard dan thumbnail}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Audit kesehatan kelengkapan fisik berkas alih media MAHAMERU';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info("=================================================");
        $this->info("   MAHAMERU v4.0 - Audit Kesehatan Berkas Alih Media   ");
        $this->info("=================================================");

        if ($this->option('clear-cache')) {
            Cache::forget('mahameru_health_stats');
            Cache::forget('mahameru_arsip_tab_counts');
            $this->info("Cache statistik counter berhasil dibersihkan.");
        }

        if ($this->option('sync')) {
            $this->line("Memulai pemindaian dan sinkronisasi file fisik di disk...");
            $missing = Lampiran::missing()->get();
            $synced = 0;

            foreach ($missing as $lampiran) {
                $file = $lampiran->getPhysicalPath();
                if ($file && file_exists($file) && filesize($file) > 0) {
                    $size = filesize($file);
                    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                    $mime = mime_content_type($file) ?: ($ext === 'pdf' ? 'application/pdf' : 'image/jpeg');

                    $lampiran->update([
                        'file_size' => $size,
                        'mime_type' => $mime,
                    ]);
                    $synced++;
                }
            }

            $this->info("Sinkronisasi selesai: {$synced} berkas fisik berhasil dipulihkan!");
            Cache::forget('mahameru_health_stats');
            Cache::forget('mahameru_arsip_tab_counts');
        }

        $totalArsip = Arsip::count();
        $totalLampiran = Lampiran::count();
        $availableLampiran = Lampiran::available()->count();
        $missingLampiran = Lampiran::missing()->count();

        $percentComplete = $totalLampiran > 0
            ? round(($availableLampiran / $totalLampiran) * 100, 1)
            : 100.0;

        $arsipMissing = Arsip::withMissingFiles()->count();
        $arsipComplete = Arsip::withCompleteFiles()->count();
        $arsipEmpty = Arsip::withoutFiles()->count();

        $this->newLine();
        $this->table(
            ['Metrik Sistem', 'Jumlah / Nilai'],
            [
                ['Total Arsip Terdaftar', number_format($totalArsip, 0, ',', '.')],
                ['Total Rekam Lampiran', number_format($totalLampiran, 0, ',', '.')],
                ['Berkas Fisik Ada di Disk (> 0 KB)', number_format($availableLampiran, 0, ',', '.')],
                ['Berkas Fisik Hilang / Kosong (0 KB)', number_format($missingLampiran, 0, ',', '.')],
                ['Persentase Kelengkapan Alih Media', "{$percentComplete}%"],
                ['Arsip Berkas Lengkap', number_format($arsipComplete, 0, ',', '.')],
                ['Arsip Terdampak File Hilang', number_format($arsipMissing, 0, ',', '.')],
                ['Arsip Tanpa Lampiran Sama Sekali', number_format($arsipEmpty, 0, ',', '.')],
            ]
        );

        if ($missingLampiran > 0) {
            $this->newLine();
            $this->warn("Terdapat {$missingLampiran} berkas yang belum memiliki fisik di server.");
            $this->line("Contoh berkas hilang terbaru:");

            $sample = Lampiran::with('arsip')
                ->missing()
                ->latest('id')
                ->limit(5)
                ->get()
                ->map(fn($l) => [
                    'ID' => $l->id,
                    'Nomor Arsip' => $l->arsip ? $l->arsip->nomor : '-',
                    'Nama Berkas' => $l->original_name ?: $l->file_name,
                    'Path Sistem' => $l->file_path,
                ]);

            $this->table(['ID', 'Nomor Arsip', 'Nama Berkas', 'Path Sistem'], $sample);
            $this->line("Gunakan opsi --sync untuk memindai ulang, atau unduh checklist CSV di dashboard web.");
        } else {
            $this->info("Luar biasa! 100% berkas fisik telah lengkap dan tersedia di server.");
        }

        return Command::SUCCESS;
    }
}
