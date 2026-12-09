<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureGuestBookFilled
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Bypass Akses Internal: Staf / Pegawai yang sudah login
        if (auth()->check()) {
            return $next($request);
        }

        // 2. Bypass Pengunjung yang sudah mengisi buku tamu (Session atau Cookie 24 Jam)
        if ($request->session()->has('guest_checked_in')) {
            return $next($request);
        }

        if ($request->hasCookie('mahameru_guest')) {
            $guestName = $request->cookie('mahameru_guest_name') ?? 'Pengunjung';
            $request->session()->put('guest_checked_in', true);
            $request->session()->put('guest_name', $guestName);
            return $next($request);
        }

        // 3. Simpan URL tujuan agar setelah isi buku tamu langsung diarahkan ke sana
        if (!$request->is('buku-tamu*') && !$request->is('login*') && !$request->is('arsip/berkas*')) {
            $request->session()->put('url.intended', $request->fullUrl());
        }

        // 4. Arahkan pengunjung umum ke halaman Gate Buku Tamu
        return redirect()->route('guestbook.gate');
    }
}
