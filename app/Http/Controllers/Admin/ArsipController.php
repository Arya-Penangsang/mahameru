<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Arsip;
use App\Models\Klasifikasi;
use App\Models\Lampiran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ArsipController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Arsip::with(['klasifikasi', 'user', 'lampirans']);

        if ($user->hasRole('arsip_publik') && !$user->hasRole('arsip_semua') && !$user->hasRole('admin')) {
            $query->where('level', 'publik');
        }

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('informasi', 'like', "%$q%")
                    ->orWhere('pencipta', 'like', "%$q%")
                    ->orWhere('nomor', 'like', "%$q%")
                    ->orWhere('keterangan_fisik', 'like', "%$q%");
            });
        }

        if ($request->input('status') === 'sampah') {
            $query->onlyTrashed();
        } elseif ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('level')) {
            $query->where('level', $request->input('level'));
        }

        if ($request->filled('klasifikasi_id')) {
            $query->where('klasifikasi_id', $request->input('klasifikasi_id'));
        }

        // Filter Kelengkapan Berkas Lampiran
        $statusBerkas = $request->input('status_berkas', 'semua');
        if ($statusBerkas === 'hilang') {
            $query->withMissingFiles();
        } elseif ($statusBerkas === 'kosong') {
            $query->withoutFiles();
        } elseif ($statusBerkas === 'lengkap') {
            $query->withCompleteFiles();
        }

        // Hitung jumlah data per kategori kelengkapan berkas untuk badge tab (dengan cache 10 menit)
        $tabCounts = Cache::remember('mahameru_arsip_tab_counts', 600, function () {
            return [
                'semua' => Arsip::count(),
                'hilang' => Arsip::withMissingFiles()->count(),
                'kosong' => Arsip::withoutFiles()->count(),
                'lengkap' => Arsip::withCompleteFiles()->count(),
            ];
        });

        $arsips = $query->latest('id')->paginate(15)->withQueryString();
        $klasifikasis = Klasifikasi::orderBy('kode')->get();

        return view('admin.arsip.index', compact('arsips', 'klasifikasis', 'statusBerkas', 'tabCounts'));
    }

    public function create()
    {
        $klasifikasis = Klasifikasi::where('is_active', true)->orderBy('kode')->get();
        return view('admin.arsip.create', compact('klasifikasis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor' => ['required', 'string', 'max:100'],
            'informasi' => ['required', 'string'],
            'pencipta' => ['required', 'string', 'max:255'],
            'keterangan_fisik' => ['nullable', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'klasifikasi_id' => ['required', 'exists:klasifikasis,id'],
            'level' => ['required', 'in:publik,rahasia'],
            'status' => ['required', 'in:draft,publikasi'],
            'lampiran.*' => [
                'nullable',
                'file',
                'mimes:pdf,png,jpg,jpeg',
                'max:25600', // max 25MB per file
            ],
        ], [
            'nomor.required' => 'Nomor arsip wajib diisi.',
            'informasi.required' => 'Ringkasan informasi arsip wajib diisi.',
            'pencipta.required' => 'Pencipta arsip wajib diisi.',
            'tanggal.required' => 'Tanggal arsip wajib diisi.',
            'klasifikasi_id.required' => 'Pilih kode klasifikasi.',
            'lampiran.*.mimes' => 'Format berkas hanya boleh PDF, PNG, atau JPG/JPEG.',
            'lampiran.*.max' => 'Ukuran berkas maksimal 25MB.',
        ]);

        $validated['user_id'] = $request->user()->id;

        $arsip = Arsip::create($validated);

        // Upload berkas aman (Proteksi Anti-PHP2Shell)
        if ($request->hasFile('lampiran')) {
            foreach ($request->file('lampiran') as $file) {
                if ($file->isValid()) {
                    $originalName = $file->getClientOriginalName();
                    $ext = $file->getClientOriginalExtension();
                    $uuid = (string)Str::uuid();
                    $fileName = $uuid . '.' . strtolower($ext);
                    $path = $file->storeAs('private/arsip', $fileName, 'local');

                    Lampiran::create([
                        'arsip_id' => $arsip->id,
                        'original_name' => $originalName,
                        'file_name' => $fileName,
                        'file_path' => $path,
                        'mime_type' => $file->getClientMimeType(),
                        'file_size' => $file->getSize(),
                    ]);
                }
            }
        }

        $this->clearArsipCache();
        return redirect()->route('admin.arsip.index')->with('success', 'Arsip baru berhasil ditambahkan!');
    }

    public function show(Arsip $arsip)
    {
        $arsip->load(['klasifikasi', 'user', 'lampirans']);
        return view('admin.arsip.show', compact('arsip'));
    }

    public function edit(Arsip $arsip)
    {
        $klasifikasis = Klasifikasi::where('is_active', true)->orderBy('kode')->get();
        return view('admin.arsip.edit', compact('arsip', 'klasifikasis'));
    }

    public function update(Request $request, Arsip $arsip)
    {
        $validated = $request->validate([
            'nomor' => ['required', 'string', 'max:100'],
            'informasi' => ['required', 'string'],
            'pencipta' => ['required', 'string', 'max:255'],
            'keterangan_fisik' => ['nullable', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'klasifikasi_id' => ['required', 'exists:klasifikasis,id'],
            'level' => ['required', 'in:publik,rahasia'],
            'status' => ['required', 'in:draft,publikasi,sampah'],
            'lampiran.*' => [
                'nullable',
                'file',
                'mimes:pdf,png,jpg,jpeg',
                'max:25600',
            ],
        ]);

        $arsip->update($validated);

        if ($request->hasFile('lampiran')) {
            foreach ($request->file('lampiran') as $file) {
                if ($file->isValid()) {
                    $originalName = $file->getClientOriginalName();
                    $ext = $file->getClientOriginalExtension();
                    $uuid = (string)Str::uuid();
                    $fileName = $uuid . '.' . strtolower($ext);
                    $path = $file->storeAs('private/arsip', $fileName, 'local');

                    Lampiran::create([
                        'arsip_id' => $arsip->id,
                        'original_name' => $originalName,
                        'file_name' => $fileName,
                        'file_path' => $path,
                        'mime_type' => $file->getClientMimeType(),
                        'file_size' => $file->getSize(),
                    ]);
                }
            }
        }

        $this->clearArsipCache();
        return redirect()->route('admin.arsip.show', $arsip)->with('success', 'Data arsip berhasil diperbarui!');
    }

    public function destroy(Arsip $arsip)
    {
        $arsip->delete();
        $this->clearArsipCache();
        return redirect()->route('admin.arsip.index')->with('success', 'Arsip berhasil dipindahkan ke sampah.');
    }

    public function destroyLampiran(Lampiran $lampiran)
    {
        // Hapus fisik jika ada
        if (Storage::disk('local')->exists($lampiran->file_path)) {
            Storage::disk('local')->delete($lampiran->file_path);
        }

        $arsipId = $lampiran->arsip_id;
        $lampiran->delete();
        $this->clearArsipCache();

        return redirect()->route('admin.arsip.show', $arsipId)->with('success', 'Berkas lampiran berhasil dihapus.');
    }

    /**
     * Ganti / Unggah Ulang berkas fisik untuk lampiran tertentu
     */
    public function replaceLampiran(Request $request, Lampiran $lampiran)
    {
        $request->validate([
            'berkas' => ['required', 'file', 'mimes:pdf,png,jpg,jpeg', 'max:25600'],
        ], [
            'berkas.required' => 'Pilih file baru yang ingin diunggah.',
            'berkas.mimes' => 'Format file harus PDF, PNG, atau JPG/JPEG.',
            'berkas.max' => 'Ukuran file maksimal 25MB.',
        ]);

        $file = $request->file('berkas');
        $ext = strtolower($file->getClientOriginalExtension());
        $uuid = (string) \Illuminate\Support\Str::uuid();
        $fileName = $uuid . '.' . $ext;

        // Simpan langsung ke assets/uploads publik
        $destination = public_path('assets/uploads');
        if (!\Illuminate\Support\Facades\File::exists($destination)) {
            \Illuminate\Support\Facades\File::makeDirectory($destination, 0755, true);
        }
        $file->move($destination, $fileName);

        // Update catatan lampiran di database
        $lampiran->update([
            'file_name' => $fileName,
            'file_path' => 'assets/uploads/' . $fileName,
            'mime_type' => 'image/' . ($ext === 'jpg' ? 'jpeg' : $ext),
            'file_size' => filesize($destination . '/' . $fileName),
        ]);

        $this->clearArsipCache();

        return redirect()->route('admin.arsip.show', $lampiran->arsip_id)->with('success', "Berkas '{$lampiran->original_name}' berhasil diperbarui dan diunggah ulang.");
    }

    /**
     * Pulihkan arsip dari tong sampah (Soft-Delete Restore)
     */
    public function restore($id)
    {
        $arsip = Arsip::onlyTrashed()->findOrFail($id);
        $arsip->restore();
        $this->clearArsipCache();
        return back()->with('success', "Arsip #{$arsip->nomor} berhasil dipulihkan dari tong sampah.");
    }

    /**
     * Ubah status arsip ke Publikasi
     */
    public function publish($id)
    {
        $arsip = Arsip::findOrFail($id);
        $arsip->update(['status' => 'publikasi']);
        $this->clearArsipCache();
        return back()->with('success', "Arsip #{$arsip->nomor} berhasil dipublikasikan.");
    }

    /**
     * Kembalikan arsip ke status Draft
     */
    public function draft($id)
    {
        $arsip = Arsip::findOrFail($id);
        $arsip->update(['status' => 'draft']);
        $this->clearArsipCache();
        return back()->with('success', "Arsip #{$arsip->nomor} berhasil dikembalikan ke draft.");
    }

    /**
     * Hapus cache statistik counter arsip
     */
    private function clearArsipCache(): void
    {
        Cache::forget('mahameru_arsip_tab_counts');
        Cache::forget('mahameru_health_stats');
    }
}
