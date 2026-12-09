<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Beranda
        Menu::updateOrCreate(['url' => '/'], [
            'name' => 'Beranda',
            'icon' => 'bi-house-door',
            'order' => 1,
            'is_active' => true,
            'target' => '_self',
            'type' => 'internal',
        ]);

        // 2. Katalog Arsip
        Menu::updateOrCreate(['url' => '/arsip'], [
            'name' => 'Katalog Arsip',
            'icon' => 'bi-archive',
            'order' => 2,
            'is_active' => true,
            'target' => '_self',
            'type' => 'internal',
        ]);

        // 3. Layanan Kearsipan (Parent Dropdown)
        $layanan = Menu::updateOrCreate(['name' => 'Layanan Kearsipan', 'parent_id' => null], [
            'url' => '#',
            'icon' => 'bi-grid-fill',
            'order' => 3,
            'is_active' => true,
            'target' => '_self',
            'type' => 'internal',
        ]);

        // 3a. Sub: Permohonan & Aduan
        Menu::updateOrCreate(['url' => '/aduan', 'parent_id' => $layanan->id], [
            'name' => 'Permohonan & Aduan',
            'icon' => 'bi-chat-left-dots',
            'order' => 1,
            'is_active' => true,
            'target' => '_self',
            'type' => 'internal',
        ]);

        // 3b. Sub: Lacak Tiket
        Menu::updateOrCreate(['url' => '/aduan/lacak', 'parent_id' => $layanan->id], [
            'name' => 'Lacak Tiket',
            'icon' => 'bi-search',
            'order' => 2,
            'is_active' => true,
            'target' => '_self',
            'type' => 'internal',
        ]);

        // 4. Buku Tamu Digital
        Menu::updateOrCreate(['url' => '/buku-tamu'], [
            'name' => 'Buku Tamu',
            'icon' => 'bi-person-lines-fill',
            'order' => 4,
            'is_active' => true,
            'target' => '_self',
            'type' => 'internal',
        ]);

        // 5. Pameran Virtual (Default Status: OFF / is_active: false)
        Menu::updateOrCreate(['url' => '/pameran-virtual'], [
            'name' => 'Pameran Virtual',
            'icon' => 'bi-brush',
            'order' => 5,
            'is_active' => false,
            'target' => '_self',
            'type' => 'internal',
        ]);
    }
}
