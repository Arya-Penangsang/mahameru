<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Klasifikasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        $roles = [
            ['name' => 'admin', 'label' => 'Administrator', 'description' => 'Akses penuh seluruh sistem pengelola'],
            ['name' => 'arsip_semua', 'label' => 'Arsiparis (Semua)', 'description' => 'Akses kelola seluruh arsip (Publik & Rahasia)'],
            ['name' => 'arsip_publik', 'label' => 'Arsiparis (Publik)', 'description' => 'Akses kelola arsip publik saja'],
            ['name' => 'aduan', 'label' => 'Pengelola Aduan', 'description' => 'Akses verifikasi dan respon aduan masyarakat'],
            ['name' => 'klasifikasi', 'label' => 'Pengelola Klasifikasi', 'description' => 'Akses kelola master kode klasifikasi arsip'],
        ];

        $createdRoles = [];
        foreach ($roles as $r) {
            $createdRoles[$r['name']] = Role::updateOrCreate(['name' => $r['name']], $r);
        }

        // 2. Default Administrator
        $admin = User::updateOrCreate(
            ['email' => 'admin@wonosobokab.go.id'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
                'is_active' => true,
            ]
        );

        // Assign all roles to default admin
        $admin->roles()->sync(array_values(array_map(fn($r) => $r->id, $createdRoles)));

        // 3. Default Klasifikasi
        $klasifikasiData = [
            ['kode' => '000', 'nama' => 'UMUM', 'deskripsi' => 'Urusan Umum, Kehumasan, dan Tata Usaha'],
            ['kode' => '100', 'nama' => 'PEMERINTAHAN', 'deskripsi' => 'Tata Praja dan Pemerintahan Daerah'],
            ['kode' => '200', 'nama' => 'POLITIK', 'deskripsi' => 'Politik, Organisasi Kemasyarakatan'],
            ['kode' => '300', 'nama' => 'KEAMANAN DAN KETERTIBAN', 'deskripsi' => 'Keamanan, Ketertiban, dan Perlindungan Masyarakat'],
            ['kode' => '400', 'nama' => 'KESEJAHTERAAN RAKYAT', 'deskripsi' => 'Kesejahteraan Sosial, Pendidikan, Kebudayaan'],
            ['kode' => '500', 'nama' => 'PEREKONOMIAN', 'deskripsi' => 'Perekonomian, Perdagangan, dan Industri'],
            ['kode' => '600', 'nama' => 'PEKERJAAN UMUM DAN KETENAGAKERJAAN', 'deskripsi' => 'Pekerjaan Umum, Penataan Ruang, dan Ketenagakerjaan'],
            ['kode' => '700', 'nama' => 'PENGAWASAN', 'deskripsi' => 'Inspektorat dan Pengawasan'],
            ['kode' => '800', 'nama' => 'KEPEGAWAIAN', 'deskripsi' => 'Manajemen Sumber Daya Manusia dan ASN'],
            ['kode' => '900', 'nama' => 'KEUANGAN', 'deskripsi' => 'Pengelolaan Keuangan dan Aset Daerah'],
        ];

        foreach ($klasifikasiData as $k) {
            Klasifikasi::updateOrCreate(['kode' => $k['kode']], $k);
        }

        // CMS Seeders
        require_once __DIR__ . '/MenuSeeder.php';
        require_once __DIR__ . '/SiteSettingSeeder.php';
        require_once __DIR__ . '/PostSeeder.php';

        $this->call([
            MenuSeeder::class,
            SiteSettingSeeder::class,
            PostSeeder::class,
        ]);
    }
}
