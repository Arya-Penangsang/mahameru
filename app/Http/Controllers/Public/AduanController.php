<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Aduan;
use App\Models\AduanTimeline;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AduanController extends Controller
{
    public function create()
    {
        return view('public.aduan.create');
    }

    public function store(Request $request)
    {
        // Cek Honeypot bot detector
        if ($request->filled('_hp_company')) {
            return redirect()->back()->withErrors(['nama' => 'Spam terdeteksi. Silakan coba kembali.']);
        }

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
        ], [
            'nama.required' => 'Nama pelapor wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'judul.required' => 'Judul permohonan / aduan wajib diisi.',
            'deskripsi.required' => 'Rincian aduan wajib diisi.',
        ]);

        // Sanitasi Anti-XSS
        $validated['nama'] = strip_tags(trim($validated['nama']));
        $validated['email'] = strip_tags(trim($validated['email']));
        $validated['no_hp'] = strip_tags(trim($validated['no_hp'] ?? ''));
        $validated['judul'] = strip_tags(trim($validated['judul']));
        $validated['deskripsi'] = strip_tags(trim($validated['deskripsi']));

        // Generate unique ticket
        $tiket = 'ADU-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        while (Aduan::where('tiket', $tiket)->exists()) {
            $tiket = 'ADU-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        }

        $validated['tiket'] = $tiket;
        $validated['status'] = 'menunggu';

        $aduan = Aduan::create($validated);

        // Timeline entry
        AduanTimeline::create([
            'aduan_id' => $aduan->id,
            'user_id' => null,
            'pesan' => 'Pengaduan berhasil diajukan dan sedang menunggu verifikasi petugas.',
            'status_perubahan' => 'menunggu',
        ]);

        return redirect()->route('aduan.lacak', ['tiket' => $tiket])
            ->with('success', "Pengaduan berhasil dibuat dengan nomor tiket: $tiket. Simpan nomor tiket ini untuk memantau status tindak lanjut.");
    }

    public function lacak(Request $request)
    {
        $aduan = null;
        if ($request->filled('tiket')) {
            $tiket = trim($request->input('tiket'));
            $aduan = Aduan::with(['timelines.user'])->where('tiket', $tiket)->first();
        }

        return view('public.aduan.lacak', compact('aduan'));
    }
}
