<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aduan;
use App\Models\AduanTimeline;
use Illuminate\Http\Request;

class AduanController extends Controller
{
    public function index(Request $request)
    {
        $query = Aduan::query();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('tiket', 'like', "%$q%")
                    ->orWhere('nama', 'like', "%$q%")
                    ->orWhere('judul', 'like', "%$q%");
            });
        }

        $aduans = $query->latest('id')->paginate(15)->withQueryString();

        return view('admin.aduan.index', compact('aduans'));
    }

    public function show(Aduan $aduan)
    {
        $aduan->load('timelines.user');
        return view('admin.aduan.show', compact('aduan'));
    }

    public function tanggapi(Request $request, Aduan $aduan)
    {
        $validated = $request->validate([
            'pesan' => ['required', 'string'],
            'status' => ['required', 'in:menunggu,diproses,selesai,ditolak'],
        ], [
            'pesan.required' => 'Pesan tanggapan wajib diisi.',
            'status.required' => 'Pilih status baru.',
        ]);

        // Simpan timeline respon
        AduanTimeline::create([
            'aduan_id' => $aduan->id,
            'user_id' => $request->user()->id,
            'pesan' => $validated['pesan'],
            'status_perubahan' => $validated['status'],
        ]);

        // Update status tiket
        $aduan->update(['status' => $validated['status']]);

        return redirect()->route('admin.aduan.show', $aduan)->with('success', 'Tanggapan berhasil dikirim dan status tiket diperbarui!');
    }
}
