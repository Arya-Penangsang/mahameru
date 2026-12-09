<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();

        Post::updateOrCreate(
            ['slug' => 'digitalisasi-arsip-sejarah-wonosobo'],
            [
                'title' => 'Digitalisasi Naskah Kuno dan Arsip Sejarah Kabupaten Wonosobo',
                'excerpt' => 'Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Wonosobo terus menggencarkan program alih media digital guna melestarikan khazanah sejarah daerah.',
                'content' => '<p>Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Wonosobo terus menggencarkan program alih media digital guna melestarikan khazanah sejarah daerah bagi generasi penerus bangsa.</p><p>Melalui portal MAHAMERU, masyarakat dapat mengakses berbagai dokumen bersejarah, foto kuno, hingga naskah penting secara transparan dan aman.</p>',
                'category' => 'Kegiatan Kearsipan',
                'status' => 'published',
                'views_count' => 142,
                'user_id' => $admin?->id,
                'published_at' => now(),
            ]
        );
    }
}
