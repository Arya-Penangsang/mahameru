<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Arsip;
use App\Models\Lampiran;
use App\Models\Klasifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ArsipHealthController extends Controller
{
    /**
     * Dashboard Pusat Audit Kelengkapan Berkas & Pelacak File Hilang
     */
    public function index(Request $request)
    {
        // 1. Ambil Statistik dari Cache (TTL 10 menit untuk efisiensi tinggi)
        $stats = Cache::remember('mahameru_health_stats', 600, function () {
            $totalArsip = Arsip::count();
            $totalLampiran = Lampiran::count();
            $missingLampiranCount = Lampiran::missing()->count();
            $availableLampiranCount = Lampiran::available()->count();

            $percentComplete = $totalLampiran > 0
                ? round(($availableLampiranCount / $totalLampiran) * 100, 1)
                : 100.0;

            $arsipMissingCount = Arsip::withMissingFiles()->count();
            $arsipCompleteCount = Arsip::withCompleteFiles()->count();
            $arsipEmptyCount = Arsip::withoutFiles()->count();

            return compact(
                'totalArsip',
                'totalLampiran',
                'missingLampiranCount',
                'availableLampiranCount',
                'percentComplete',
                'arsipMissingCount',
                'arsipCompleteCount',
                'arsipEmptyCount'
            );
        });

        extract($stats);

        // 2. Kueri Berkas yang Hilang / Perlu Dilengkapi
        $query = Lampiran::with(['arsip.klasifikasi', 'arsip.user'])
            ->missing()
            ->latest('id');

        // Filter Pencarian Teks
        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($w) use ($q) {
                $w->where('original_name', 'like', "%{$q}%")
                  ->orWhere('file_name', 'like', "%{$q}%")
                  ->orWhereHas('arsip', function ($a) use ($q) {
                      $a->where('nomor', 'like', "%{$q}%")
                        ->orWhere('informasi', 'like', "%{$q}%")
                        ->orWhere('pencipta', 'like', "%{$q}%");
                  });
            });
        }

        // Filter Berdasarkan Klasifikasi
        if ($request->filled('klasifikasi_id')) {
            $query->whereHas('arsip', function ($a) use ($request) {
                $a->where('klasifikasi_id', $request->klasifikasi_id);
            });
        }

        $missingFiles = $query->paginate(20)->withQueryString();
        $klasifikasis = Klasifikasi::where('is_active', true)->orderBy('kode')->get();

        return view('admin.arsip.health', compact(
            'totalArsip',
            'totalLampiran',
            'missingLampiranCount',
            'availableLampiranCount',
            'percentComplete',
            'arsipMissingCount',
            'arsipCompleteCount',
            'arsipEmptyCount',
            'missingFiles',
            'klasifikasis'
        ));
    }

    /**
     * Export Lembar Kerja Checklist Lapangan (CSV) untuk Berkas Hilang
     * Memungkinkan arsiparis mencetak atau membuka di Excel guna inspeksi rak fisik di depo.
     */
    public function exportCsv(Request $request)
    {
        $filename = 'checklist-berkas-hilang-mahameru-' . date('Ymd-His') . '.csv';

        $query = Lampiran::with(['arsip.klasifikasi', 'arsip.user'])
            ->missing()
            ->orderBy('arsip_id', 'desc');

        if ($request->filled('klasifikasi_id')) {
            $query->whereHas('arsip', function ($a) use ($request) {
                $a->where('klasifikasi_id', $request->klasifikasi_id);
            });
        }

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($w) use ($q) {
                $w->where('original_name', 'like', "%{$q}%")
                  ->orWhere('file_name', 'like', "%{$q}%")
                  ->orWhereHas('arsip', function ($a) use ($q) {
                      $a->where('nomor', 'like', "%{$q}%")
                        ->orWhere('informasi', 'like', "%{$q}%")
                        ->orWhere('pencipta', 'like', "%{$q}%");
                  });
            });
        }

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($query) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar terbaca sempurna dengan format rapi di Microsoft Excel
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Header Baris CSV
            fputcsv($handle, [
                'No',
                'ID Lampiran',
                'Nomor Arsip',
                'Kode Klasifikasi',
                'Nama Berkas yang Dicari',
                'Uraian / Ringkasan Arsip',
                'Pencipta Arsip',
                'Tanggal Dokumen',
                'Status Fisik',
                'Checklist Lapangan (Ada / Belum)',
                'Catatan Rak / Depo',
                'URL Rekam Sistem'
            ], ';');

            $no = 1;
            // Gunakan chunking untuk efisiensi memori ribuan data
            $query->chunk(500, function ($lampirans) use ($handle, &$no) {
                foreach ($lampirans as $item) {
                    $arsip = $item->arsip;
                    fputcsv($handle, [
                        $no++,
                        $item->id,
                        $arsip ? $arsip->nomor : '-',
                        $arsip && $arsip->klasifikasi ? $arsip->klasifikasi->kode . ' - ' . $arsip->klasifikasi->nama : '-',
                        $item->original_name ?: $item->file_name,
                        $arsip ? Str::limit(strip_tags($arsip->informasi), 120) : '-',
                        $arsip ? $arsip->pencipta : '-',
                        $arsip && $arsip->tanggal ? $arsip->tanggal->format('d/m/Y') : '-',
                        '0 KB (Fisik Hilang)',
                        '[  ] Ditemukan   [  ] Belum Ada',
                        '',
                        $arsip ? url('/dashboard/arsip/' . $arsip->id) : '-',
                    ], ';');
                }
            });

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Sinkronisasi Otomatis: Pindai berkas fisik di folder assets/uploads
     * Jika file fisik sudah ada namun di database masih tercatat 0 KB, perbarui ukurannya.
     */
    public function syncExistingFiles(Request $request)
    {
        $uploadsDir = public_path('assets/uploads');
        if (!File::exists($uploadsDir)) {
            File::makeDirectory($uploadsDir, 0755, true);
        }

        $missingLampirans = Lampiran::missing()->get();
        $syncedCount = 0;

        foreach ($missingLampirans as $lampiran) {
            $matchedFile = $lampiran->getPhysicalPath();

            if ($matchedFile && file_exists($matchedFile) && filesize($matchedFile) > 0) {
                $size = filesize($matchedFile);
                $ext = strtolower(pathinfo($matchedFile, PATHINFO_EXTENSION));
                $mime = mime_content_type($matchedFile) ?: ($ext === 'pdf' ? 'application/pdf' : 'image/jpeg');

                $lampiran->update([
                    'file_size' => $size,
                    'mime_type' => $mime,
                ]);

                $syncedCount++;
            }
        }

        // Flush cache counter agar data langsung ter-update
        Cache::forget('mahameru_health_stats');
        Cache::forget('mahameru_arsip_tab_counts');

        return redirect()->route('admin.arsip.health')->with(
            'success',
            "Sinkronisasi selesai! {$syncedCount} berkas lampiran yang sudah ada di disk berhasil diverifikasi dan ukurannya diperbarui ke database."
        );
    }

    /**
     * Batch Upload dengan Auto-Matching Otomatis
     * Petugas mengunggah banyak file sekaligus, sistem mencocokkannya ke lampiran arsip yang hilang.
     */
    public function batchUpload(Request $request)
    {
        $request->validate([
            'files' => ['required', 'array', 'min:1'],
            'files.*' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:25600'],
        ], [
            'files.required' => 'Pilih minimal satu file foto/dokumen untuk diunggah.',
            'files.*.mimes' => 'Format file yang didukung hanya JPG, JPEG, PNG, dan PDF.',
            'files.*.max' => 'Ukuran setiap file maksimal 25MB.',
        ]);

        $uploadsDir = public_path('assets/uploads');
        if (!File::exists($uploadsDir)) {
            File::makeDirectory($uploadsDir, 0755, true);
        }

        $uploadedFiles = $request->file('files');
        $matchedCount = 0;
        $unmatchedFiles = [];

        foreach ($uploadedFiles as $file) {
            if (!$file->isValid()) {
                continue;
            }

            $originalName = $file->getClientOriginalName();
            $cleanBaseName = pathinfo($originalName, PATHINFO_FILENAME);
            $ext = strtolower($file->getClientOriginalExtension());

            // 1. Cari lampiran yang cocok dan berstatus hilang
            // Prioritas A: Pencocokan nama file asli persis
            $targetLampiran = Lampiran::missing()
                ->where('original_name', $originalName)
                ->first();

            // Prioritas B: Pencocokan nama file di kolom file_name atau file_path
            if (!$targetLampiran) {
                $targetLampiran = Lampiran::missing()
                    ->where(function ($q) use ($originalName) {
                        $q->where('file_name', $originalName)
                          ->orWhere('file_path', 'like', "%{$originalName}%");
                    })
                    ->first();
            }

            // Prioritas C: Pencocokan nama dasar (tanpa ekstensi)
            if (!$targetLampiran && strlen($cleanBaseName) >= 5) {
                $targetLampiran = Lampiran::missing()
                    ->where('original_name', 'like', "%{$cleanBaseName}%")
                    ->first();
            }

            // Simpan file fisik ke assets/uploads
            $storedFileName = (string) Str::uuid() . '.' . $ext;
            $file->move($uploadsDir, $storedFileName);
            $fullPath = $uploadsDir . '/' . $storedFileName;
            $fileSize = filesize($fullPath);
            $mimeType = $ext === 'pdf' ? 'application/pdf' : 'image/' . ($ext === 'jpg' ? 'jpeg' : $ext);

            if ($targetLampiran) {
                $targetLampiran->update([
                    'file_name' => $storedFileName,
                    'file_path' => 'assets/uploads/' . $storedFileName,
                    'file_size' => $fileSize,
                    'mime_type' => $mimeType,
                ]);
                $matchedCount++;
            } else {
                $unmatchedFiles[] = $originalName;
            }
        }

        // Flush cache counter
        if ($matchedCount > 0) {
            Cache::forget('mahameru_health_stats');
            Cache::forget('mahameru_arsip_tab_counts');
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'matched_count' => $matchedCount,
                'unmatched_count' => count($unmatchedFiles),
                'unmatched_files' => $unmatchedFiles,
                'message' => "{$matchedCount} file berhasil dicocokkan otomatis dan dipulihkan!",
            ]);
        }

        $msg = "Batch upload selesai! {$matchedCount} berkas foto/dokumen berhasil dicocokkan otomatis dan dipulihkan.";
        if (!empty($unmatchedFiles)) {
            $msg .= " (" . count($unmatchedFiles) . " file belum cocok dengan nama berkas di database, namun tetap disimpan di server).";
        }

        return redirect()->route('admin.arsip.health')->with('success', $msg);
    }
}
