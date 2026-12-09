<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Models\Banner;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::pluck('value', 'key')->toArray();
        $operatingHours = SiteSetting::getOperatingHours();
        $banners = Banner::ordered()->get();

        return view('admin.setting.index', compact('settings', 'operatingHours', 'banners'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'email' => 'nullable|email|max:100',
            'phone' => 'nullable|string|max:50',
            'favicon' => 'nullable|file|mimes:ico,png,jpg,svg|max:2048',
            'social_thumbnail' => 'nullable|file|mimes:png,jpg,jpeg,webp|max:4096',
        ], [
            'favicon.mimes' => 'Format favicon harus berupa ico, png, jpg, atau svg.',
            'social_thumbnail.mimes' => 'Format thumbnail harus berupa png, jpg, jpeg, atau webp.',
        ]);

        $fields = [
            'site_name',
            'site_description',
            'seo_keywords',
            'site_tagline',
            'institution_name',
            'address',
            'email',
            'phone',
            'facebook_url',
            'instagram_url',
            'twitter_url',
            'youtube_url',
            'latitude',
            'longitude',
        ];

        foreach ($fields as $field) {
            if ($request->has($field)) {
                SiteSetting::set($field, $request->input($field));
            }
        }

        // Sanitasi dan simpan maps_embed (otomatis ekstrak jika berupa kode <iframe>)
        if ($request->has('maps_embed')) {
            $embed = trim((string) $request->input('maps_embed'));
            if (preg_match('/src=["\']([^"\']+)["\']/i', $embed, $matches)) {
                $embed = $matches[1];
            }
            SiteSetting::set('maps_embed', $embed);
        }

        // Proses jam operasional harian
        if ($request->has('jam')) {
            $jamInputs = $request->input('jam');
            $operatingHours = [];
            $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
            foreach ($days as $day) {
                $operatingHours[$day] = [
                    'buka' => $jamInputs[$day]['buka'] ?? '08:00',
                    'tutup' => $jamInputs[$day]['tutup'] ?? '16:00',
                    'is_tutup' => isset($jamInputs[$day]['is_tutup']) && ($jamInputs[$day]['is_tutup'] == '1' || $jamInputs[$day]['is_tutup'] === true),
                ];
            }
            SiteSetting::set('operating_hours', json_encode($operatingHours));
        }

        // Upload Aset Visual (Favicon & Thumbnail) dengan proteksi ekstensi aman
        if ($request->hasFile('favicon')) {
            $file = $request->file('favicon');
            $ext = strtolower($file->getClientOriginalExtension());
            if (in_array($ext, ['ico', 'png', 'jpg', 'svg'])) {
                $fileName = 'favicon_' . time() . '.' . $ext;
                $file->move(public_path('assets/images'), $fileName);
                SiteSetting::set('favicon_path', 'assets/images/' . $fileName);
            }
        }

        if ($request->hasFile('social_thumbnail')) {
            $file = $request->file('social_thumbnail');
            $ext = strtolower($file->getClientOriginalExtension());
            if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp'])) {
                $fileName = 'social_thumb_' . time() . '.' . $ext;
                $file->move(public_path('assets/images'), $fileName);
                SiteSetting::set('social_thumbnail', 'assets/images/' . $fileName);
            }
        }

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan website, kontak, dan peta berhasil disimpan.');
    }
}
