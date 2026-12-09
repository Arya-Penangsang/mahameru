<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Klasifikasi;
use Illuminate\Http\Request;

class KlasifikasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Klasifikasi::withCount('arsips');

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('kode', 'like', "%$q%")
                    ->orWhere('nama', 'like', "%$q%");
            });
        }

        $klasifikasis = $query->orderBy('kode')->paginate(20)->withQueryString();

        return view('admin.klasifikasi.index', compact('klasifikasis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:50', 'unique:klasifikasis,kode'],
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
        ], [
            'kode.required' => 'Kode klasifikasi wajib diisi.',
            'kode.unique' => 'Kode klasifikasi sudah terdaftar.',
            'nama.required' => 'Nama klasifikasi wajib diisi.',
        ]);

        Klasifikasi::create($validated);

        return redirect()->route('admin.klasifikasi.index')->with('success', 'Kode klasifikasi baru berhasil ditambahkan!');
    }

    public function update(Request $request, Klasifikasi $klasifikasi)
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:50', 'unique:klasifikasis,kode,' . $klasifikasi->id],
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $klasifikasi->update($validated);

        return redirect()->route('admin.klasifikasi.index')->with('success', 'Kode klasifikasi berhasil diperbarui!');
    }

    public function destroy(Klasifikasi $klasifikasi)
    {
        $klasifikasi->delete();
        return redirect()->route('admin.klasifikasi.index')->with('success', 'Kode klasifikasi berhasil dihapus.');
    }
}
