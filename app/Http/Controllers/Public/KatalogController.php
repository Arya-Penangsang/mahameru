<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Arsip;
use App\Models\Klasifikasi;
use App\Models\Lampiran;
use App\Models\VisitorDownload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Arsip::with(['klasifikasi', 'lampirans'])
            ->where('status', 'publikasi')
            ->where('level', 'publik');

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('informasi', 'like', "%$q%")
                    ->orWhere('pencipta', 'like', "%$q%")
                    ->orWhere('nomor', 'like', "%$q%");
            });
        }

        if ($request->filled('klasifikasi')) {
            $query->where('klasifikasi_id', $request->input('klasifikasi'));
        }

        if ($request->filled('tahun')) {
            $query->whereYear('tanggal', $request->input('tahun'));
        }

        $arsips = $query->latest('tanggal')->paginate(12)->withQueryString();
        $klasifikasis = Klasifikasi::orderBy('kode')->get();

        return view('public.arsip.index', compact('arsips', 'klasifikasis'));
    }

    public function show($id, Request $request)
    {
        $arsip = Arsip::with(['klasifikasi', 'lampirans', 'user'])
            ->where('status', 'publikasi')
            ->where('level', 'publik')
            ->findOrFail($id);

        // Increment viewer
        $arsip->increment('viewers_count');

        DB::table('arsip_viewers')->insert([
            'arsip_id' => $arsip->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return view('public.arsip.show', compact('arsip'));
    }

    public function preview(Lampiran $lampiran)
    {
        $arsip = $lampiran->arsip;
        // Izinkan staf/admin terotentikasi untuk melihat berkas terlepas status draft/rahasia
        if (!auth()->check()) {
            if (!$arsip || $arsip->status !== 'publikasi' || $arsip->level !== 'publik') {
                abort(403, 'Akses berkas dibatasi.');
            }
        }

        $filename = basename($lampiran->file_path);

        // Cari di lokasi penyimpanan berkas publik (assets/uploads)
        $candidates = array_unique(array_filter([
            public_path('assets/uploads/' . $filename),
            public_path('assets/uploads/' . $lampiran->original_name),
            public_path('assets/uploads/' . $lampiran->file_name),
            public_path('uploads/' . $filename),
            'C:/laragon/www/mahameru-ci4/public/assets/uploads/' . $filename,
        ]));

        foreach ($candidates as $file) {
            if (file_exists($file) && is_file($file)) {
                return response()->file($file, [
                    'Content-Type' => $lampiran->mime_type ?: 'image/jpeg',
                    'Content-Disposition' => 'inline; filename="' . $lampiran->original_name . '"'
                ]);
            }
        }

        // Cek di storage disk local
        if (Storage::disk('local')->exists($lampiran->file_path)) {
            return response()->file(Storage::disk('local')->path($lampiran->file_path), [
                'Content-Type' => $lampiran->mime_type ?: 'application/octet-stream',
                'Content-Disposition' => 'inline; filename="' . $lampiran->original_name . '"'
            ]);
        }

        // Jika fisik file belum dicopy dari server, hasilkan gambar placeholder JPEG via GD
        $imageData = $this->generatePlaceholderImage($lampiran->original_name);
        return response($imageData, 200, [
            'Content-Type' => 'image/jpeg',
            'Content-Disposition' => 'inline; filename="' . $lampiran->original_name . '"',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    /**
     * Dynamic WebP Thumbnail Generator dengan caching pada disk
     * Menghemat bandwidth hingga 85% untuk galeri foto pratinjau dan katalog publik.
     */
    public function thumbnail(Lampiran $lampiran, Request $request)
    {
        $arsip = $lampiran->arsip;
        // Izinkan staf/admin terotentikasi melihat thumbnail arsip berstatus draft/rahasia
        if (!auth()->check()) {
            if (!$arsip || $arsip->status !== 'publikasi' || $arsip->level !== 'publik') {
                abort(403, 'Akses thumbnail dibatasi.');
            }
        }

        $width = (int) $request->input('w', 360);
        if ($width < 80 || $width > 1200) {
            $width = 360;
        }

        $sourceFile = $lampiran->getPhysicalPath();

        // Jika fisik file tidak ditemukan atau ukuran 0 KB
        if (!$sourceFile || !file_exists($sourceFile) || filesize($sourceFile) === 0) {
            $imageData = $this->generatePlaceholderImage($lampiran->original_name);
            return response($imageData, 200, [
                'Content-Type' => 'image/jpeg',
                'Cache-Control' => 'public, max-age=86400',
            ]);
        }

        // Jika bukan gambar (misal dokumen PDF), fallback ke pratinjau
        if (!$lampiran->is_image) {
            return $this->preview($lampiran);
        }

        // Folder penyimpanan thumbnail WebP terkompresi
        $thumbDir = storage_path('app/public/thumbnails');
        if (!File::exists($thumbDir)) {
            File::makeDirectory($thumbDir, 0755, true);
        }

        $thumbFile = $thumbDir . '/' . $lampiran->id . '_' . $width . '.webp';

        // Jika thumbnail cache sudah ada dan lebih baru daripada file sumber
        if (file_exists($thumbFile) && filemtime($thumbFile) >= filemtime($sourceFile)) {
            return response()->file($thumbFile, [
                'Content-Type' => 'image/webp',
                'Cache-Control' => 'public, max-age=604800, immutable',
            ]);
        }

        // Generate Thumbnail WebP Baru Menggunakan PHP GD
        try {
            $imageInfo = @getimagesize($sourceFile);
            if (!$imageInfo) {
                return response()->file($sourceFile);
            }

            $srcWidth = $imageInfo[0];
            $srcHeight = $imageInfo[1];
            $mime = $imageInfo['mime'];

            $srcImage = match ($mime) {
                'image/jpeg', 'image/jpg' => @imagecreatefromjpeg($sourceFile),
                'image/png' => @imagecreatefrompng($sourceFile),
                'image/webp' => @imagecreatefromwebp($sourceFile),
                default => null,
            };

            if (!$srcImage) {
                return response()->file($sourceFile);
            }

            // Hitung dimensi target proporsional
            $targetWidth = min($width, $srcWidth);
            $targetHeight = (int) round(($srcHeight / $srcWidth) * $targetWidth);

            $dstImage = imagecreatetruecolor($targetWidth, $targetHeight);

            // Pertahankan transparansi PNG jika ada
            imagealphablending($dstImage, false);
            imagesavealpha($dstImage, true);
            $transparent = imagecolorallocatealpha($dstImage, 255, 255, 255, 127);
            imagefilledrectangle($dstImage, 0, 0, $targetWidth, $targetHeight, $transparent);

            // Resampling berkualitas tinggi
            imagecopyresampled($dstImage, $srcImage, 0, 0, 0, 0, $targetWidth, $targetHeight, $srcWidth, $srcHeight);

            if (function_exists('imagewebp')) {
                imagewebp($dstImage, $thumbFile, 82);
                imagedestroy($srcImage);
                imagedestroy($dstImage);

                return response()->file($thumbFile, [
                    'Content-Type' => 'image/webp',
                    'Cache-Control' => 'public, max-age=604800, immutable',
                ]);
            } else {
                $jpgThumb = $thumbDir . '/' . $lampiran->id . '_' . $width . '.jpg';
                imagejpeg($dstImage, $jpgThumb, 82);
                imagedestroy($srcImage);
                imagedestroy($dstImage);

                return response()->file($jpgThumb, [
                    'Content-Type' => 'image/jpeg',
                    'Cache-Control' => 'public, max-age=604800, immutable',
                ]);
            }
        } catch (\Throwable $e) {
            return response()->file($sourceFile);
        }
    }

    public function download(Lampiran $lampiran, Request $request)
    {
        // Pastikan arsip berstatus publik
        $arsip = $lampiran->arsip;
        if (!$arsip || $arsip->status !== 'publikasi' || $arsip->level !== 'publik') {
            abort(403, 'Arsip ini tidak tersedia untuk unduhan publik.');
        }

        // Catat statistik unduhan secara aman
        try {
            VisitorDownload::create([
                'lampiran_id' => $lampiran->id,
                'ip_address' => $request->ip(),
            ]);
        } catch (\Throwable $e) {
            // Ignore logging error to prevent download disruption
        }

        $filename = basename($lampiran->file_path);

        $candidates = array_unique(array_filter([
            public_path('assets/uploads/' . $filename),
            public_path('assets/uploads/' . $lampiran->original_name),
            public_path('assets/uploads/' . $lampiran->file_name),
            public_path('uploads/' . $filename),
            'C:/laragon/www/mahameru-ci4/public/assets/uploads/' . $filename,
        ]));

        foreach ($candidates as $file) {
            if (file_exists($file) && is_file($file)) {
                return response()->download($file, $lampiran->original_name);
            }
        }

        // Cek storage
        if (Storage::disk('local')->exists($lampiran->file_path)) {
            return Storage::disk('local')->download($lampiran->file_path, $lampiran->original_name);
        }

        // 4. Jika fisik file belum dicopy, unduh hasilkan gambar arsip
        $imageData = $this->generatePlaceholderImage($lampiran->original_name);
        $dlName = pathinfo($lampiran->original_name, PATHINFO_FILENAME) . '.jpg';
        return response($imageData, 200, [
            'Content-Type' => 'image/jpeg',
            'Content-Disposition' => 'attachment; filename="' . $dlName . '"',
        ]);
    }

    private function generatePlaceholderImage(string $name): string
    {
        $width = 900;
        $height = 600;

        $img = imagecreatetruecolor($width, $height);

        // Background dark modern
        $bg = imagecolorallocate($img, 15, 23, 42); // #0f172a
        imagefill($img, 0, 0, $bg);

        // Border
        $borderColor = imagecolorallocate($img, 51, 65, 85);
        imagerectangle($img, 20, 20, $width - 21, $height - 21, $borderColor);

        // Colors
        $white = imagecolorallocate($img, 248, 250, 252);
        $blue = imagecolorallocate($img, 56, 189, 248);
        $muted = imagecolorallocate($img, 148, 163, 184);
        $dim = imagecolorallocate($img, 100, 116, 139);

        // Center Box (Camera Icon representation)
        imagefilledrectangle($img, 390, 150, 510, 240, imagecolorallocate($img, 30, 41, 59));
        imagerectangle($img, 390, 150, 510, 240, $blue);
        imageellipse($img, 450, 195, 50, 50, $blue);
        imagefilledellipse($img, 490, 170, 10, 10, $blue);

        // Title
        $title = "DOKUMENTASI FOTO ARSIP";
        $titleX = (int)(($width - (strlen($title) * imagefontwidth(5))) / 2);
        imagestring($img, 5, $titleX, 280, $title, $white);

        // Filename
        $display = mb_strimwidth($name, 0, 48, '...');
        $displayX = (int)(($width - (strlen($display) * imagefontwidth(4))) / 2);
        imagestring($img, 4, $displayX, 320, $display, $blue);

        // Info Note
        $note1 = "Salinan arsip fisik resmi tersimpan di Dinas Arpusda Wonosobo";
        $noteX1 = (int)(($width - (strlen($note1) * imagefontwidth(3))) / 2);
        imagestring($img, 3, $noteX1, 380, $note1, $muted);

        $footer = "MAHAMERU | Sistem Manajemen Arsip Hasil Alih Media Baru";
        $footerX = (int)(($width - (strlen($footer) * imagefontwidth(2))) / 2);
        imagestring($img, 2, $footerX, 540, $footer, $dim);

        ob_start();
        imagejpeg($img, null, 90);
        $data = ob_get_clean();
        imagedestroy($img);

        return $data;
    }
}
