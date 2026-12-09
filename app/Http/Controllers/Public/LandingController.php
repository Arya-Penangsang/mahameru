<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Arsip;
use App\Models\Visitor;
use App\Models\Klasifikasi;
use App\Models\Banner;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class LandingController extends Controller
{
    /**
     * Tampilan Beranda / Home (dilindungi middleware guestbook)
     */
    public function index()
    {
        // 1. Metrik Publik
        $totalArsip = Arsip::where('status', 'publikasi')->where('level', 'publik')->count();
        $totalViewers = Arsip::where('status', 'publikasi')->where('level', 'publik')->sum('viewers_count');
        $totalVisitor = Visitor::count();

        // 2. Arsip Hari Ini (matching month and day)
        $todayMonthDay = now()->format('-m-d');
        $arsipHariIni = Arsip::with(['klasifikasi', 'lampirans'])
            ->where('status', 'publikasi')
            ->where('level', 'publik')
            ->where('tanggal', 'like', "%$todayMonthDay")
            ->latest('id')
            ->take(8)
            ->get();

        // 3. Klasifikasi Utama
        $topKlasifikasi = Klasifikasi::withCount(['arsips' => function ($q) {
            $q->where('status', 'publikasi')->where('level', 'publik');
        }])->orderByDesc('arsips_count')->take(6)->get();

        // 4. Banner Slider & Berita Kearsipan Terbaru
        $banners = Banner::active()->get();
        $latestPosts = Post::published()->latest('published_at')->take(4)->get();

        return view('public.landing', compact(
            'totalArsip',
            'totalViewers',
            'totalVisitor',
            'arsipHariIni',
            'topKlasifikasi',
            'banners',
            'latestPosts'
        ));
    }

    /**
     * Tampilan Detail Berita / Artikel
     */
    public function showPost($slug)
    {
        $post = Post::published()->where('slug', $slug)->firstOrFail();
        $post->increment('views_count');

        $relatedPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.post_show', compact('post', 'relatedPosts'));
    }

    /**
     * Tampilan Gate / Formulir Prasyarat Buku Tamu
     */
    public function showGate(Request $request)
    {
        // Jika sudah login sebagai staf internal/admin, arahkan langsung ke panel rekap buku tamu di dashboard
        if (auth()->check()) {
            return redirect()->route('admin.visitor.index')->with('info', 'Anda telah masuk sebagai staf/administrator. Menampilkan rekapitulasi buku tamu pengunjung.');
        }

        // Jika pengunjung sudah mengisi buku tamu (session / cookie), langsung tembus
        if ($request->session()->has('guest_checked_in') || $request->hasCookie('mahameru_guest')) {
            return redirect()->route('home');
        }

        // Generate Math CAPTCHA anti-bot
        $num1 = rand(2, 9);
        $num2 = rand(1, 9);
        $request->session()->put('guestbook_captcha_ans', $num1 + $num2);
        $captchaQuestion = "Berapa {$num1} + {$num2} = ?";

        return view('public.buku_tamu_gate', compact('captchaQuestion'));
    }

    /**
     * Proses Pengisian Buku Tamu Masuk
     */
    public function submitGate(Request $request)
    {
        // 1. Cek Honeypot bot detector
        if ($request->filled('_hp_company')) {
            return redirect()->back()->withErrors(['nama' => 'Spam terdeteksi. Silakan coba kembali.']);
        }

        // 2. Validasi Jawaban CAPTCHA
        $correctAnswer = $request->session()->get('guestbook_captcha_ans');
        if ($request->input('captcha') === null || (int)$request->input('captcha') !== (int)$correctAnswer) {
            return redirect()->back()
                ->withInput($request->except('captcha'))
                ->withErrors(['captcha' => 'Jawaban verifikasi keamanan tidak cocok. Silakan hitung ulang.']);
        }

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'tujuan' => ['required', 'string', 'max:500'],
        ], [
            'nama.required' => 'Mohon mengisi Nama Lengkap Anda.',
            'email.required' => 'Alamat email aktif wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'tujuan.required' => 'Pilih atau tuliskan tujuan kunjungan Anda.',
        ]);

        // 3. Sanitasi Anti-Stored XSS (Hapus seluruh tag HTML & skrip)
        $validated['nama'] = strip_tags(trim($validated['nama']));
        $validated['email'] = strip_tags(trim($validated['email']));
        $validated['no_hp'] = strip_tags(trim($validated['no_hp'] ?? ''));
        $validated['alamat'] = strip_tags(trim($validated['alamat'] ?? ''));
        $validated['tujuan'] = strip_tags(trim($validated['tujuan']));

        $validated['ip_address'] = $request->ip();
        $validated['user_agent'] = $request->userAgent();

        $visitor = Visitor::create($validated);

        // Reset CAPTCHA session
        $request->session()->forget('guestbook_captcha_ans');

        // Set session tanda telah verifikasi buku tamu
        $request->session()->put('guest_checked_in', true);
        $request->session()->put('guest_name', $visitor->nama);
        $request->session()->put('guest_id', $visitor->id);

        // Pasang cookie aman dengan HttpOnly flag
        Cookie::queue(Cookie::make('mahameru_guest', (string)$visitor->id, 1440, '/', null, null, true, false, 'lax'));
        Cookie::queue(Cookie::make('mahameru_guest_name', (string)$visitor->nama, 1440, '/', null, null, true, false, 'lax'));

        // Ambil URL yang ingin dituju atau kembali ke beranda
        $intendedUrl = $request->session()->pull('url.intended', route('home'));

        return redirect()->to($intendedUrl)->with(
            'success',
            "Selamat datang di MAHAMERU, {$visitor->nama}! Akses portal kearsipan Kabupaten Wonosobo telah dibuka."
        );
    }

    /**
     * Reset / Ganti identitas buku tamu (jika pengunjung ingin check-in ulang)
     */
    public function resetGuest(Request $request)
    {
        $request->session()->forget(['guest_checked_in', 'guest_name', 'guest_id']);
        Cookie::queue(Cookie::forget('mahameru_guest'));
        Cookie::queue(Cookie::forget('mahameru_guest_name'));

        return redirect()->route('guestbook.gate')->with('info', 'Sesi buku tamu telah direset. Silakan mengisi kembali jika berkunjung.');
    }
}
