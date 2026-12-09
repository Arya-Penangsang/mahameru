<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name' => 'MAHAMERU V2',
            'site_tagline' => 'Manajemen Arsip Hasil Alih Media Baru',
            'institution_name' => 'Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Wonosobo',
            'address' => 'Jalan Diponegoro No 2 Wonosobo Jawa Tengah (56319)',
            'email' => 'perpusdawsb@gmail.com',
            'phone' => '(0286) 321183',
            'facebook_url' => 'https://facebook.com',
            'instagram_url' => 'https://instagram.com',
            'twitter_url' => 'https://x.com',
            'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.2917721868357!2d109.9009848!3d-7.3626466!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7aa0563fa1ec3d%3A0xaec12b59ecad75e7!2sDinas%20Kearsipan%20dan%20Perpustakaan%20Daerah%20Kabupaten%20Wonosobo!5e0!3m2!1sid!2sid!4v1700000000000',
        ];

        foreach ($settings as $key => $val) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $val]);
        }
    }
}
