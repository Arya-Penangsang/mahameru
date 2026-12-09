<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use App\Models\Klasifikasi;
use App\Models\Arsip;
use App\Models\Lampiran;
use App\Models\Aduan;
use App\Models\Visitor;

class ImportLegacyData extends Command
{
    protected $signature = 'mahameru:import-legacy {--truncate : Kosongkan tabel sebelum import}';
    protected $description = 'Import data legacy dari database mahameru_db_baru ke sistem baru';

    public function handle(): int
    {
        $this->info('Memulai import data dari mahameru_db_baru...');

        $legacyDb = DB::connection('legacy');

        try {
            $legacyDb->getPdo();
            $this->info('Koneksi ke mahameru_db_baru berhasil.');
        } catch (\Exception $e) {
            $this->error('Gagal terhubung ke database legacy: ' . $e->getMessage());
            return 1;
        }

        if ($this->option('truncate')) {
            $this->warn('Mengosongkan tabel target...');
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            Lampiran::truncate();
            Arsip::truncate();
            Klasifikasi::truncate();
            Aduan::truncate();
            Visitor::truncate();
            DB::table('role_user')->truncate();
            User::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            $this->info('Tabel berhasil dikosongkan.');
        }

        // 1. Roles
        $adminRole = Role::firstOrCreate(
            ['name' => 'admin'],
            ['label' => 'Administrator', 'description' => 'Akses penuh seluruh sistem pengelola']
        );
        $arsipRole = Role::firstOrCreate(
            ['name' => 'arsip_semua'],
            ['label' => 'Arsiparis (Semua)', 'description' => 'Akses kelola seluruh arsip']
        );

        // 2. Import Klasifikasi
        $this->info('Mengimpor klasifikasi...');
        $legacyKlasifikasis = $legacyDb->table('tbl_klasifikasi')->get();
        $klasifikasiCount = 0;
        foreach ($legacyKlasifikasis as $k) {
            $deletedAt = (!empty($k->deleted_at) && $k->deleted_at !== '0000-00-00 00:00:00') ? $k->deleted_at : null;
            $createdAt = (!empty($k->created_at) && $k->created_at !== '0000-00-00 00:00:00') ? $k->created_at : now();
            $updatedAt = (!empty($k->updated_at) && $k->updated_at !== '0000-00-00 00:00:00') ? $k->updated_at : now();

            Klasifikasi::updateOrCreate(
                ['id' => $k->id],
                [
                    'kode' => $k->kode,
                    'nama' => $k->nama,
                    'keterangan' => $k->keterangan ?? null,
                    'deleted_at' => $deletedAt,
                    'created_at' => $createdAt,
                    'updated_at' => $updatedAt,
                ]
            );
            $klasifikasiCount++;
        }
        $this->info("Klasifikasi diimpor: {$klasifikasiCount}");

        // 3. Import Users
        $this->info('Mengimpor users...');
        $legacyUsers = $legacyDb->table('users')->get();
        $userCount = 0;
        foreach ($legacyUsers as $u) {
            $fullName = trim(($u->first_name ?? '') . ' ' . ($u->last_name ?? ''));
            if (empty($fullName)) {
                $fullName = $u->username;
            }

            $email = $u->email;
            if (empty($email)) {
                $email = $u->username . '@wonosobokab.go.id';
            }

            $createdAt = (!empty($u->created_on) && (int)$u->created_on > 86400)
                ? date('Y-m-d H:i:s', (int)$u->created_on)
                : now();

            DB::table('users')->updateOrInsert(
                ['id' => $u->id],
                [
                    'name' => $fullName,
                    'email' => $email,
                    'password' => $u->password,
                    'is_active' => (bool)($u->active ?? 1),
                    'created_at' => $createdAt,
                    'updated_at' => now(),
                ]
            );

            // Check group in legacy
            $group = $legacyDb->table('users_groups')
                ->where('user_id', $u->id)
                ->first();

            $roleToAttach = ($group && $group->group_id == 1) ? $adminRole->id : $arsipRole->id;
            DB::table('role_user')->updateOrInsert(
                ['user_id' => $u->id, 'role_id' => $roleToAttach]
            );

            $userCount++;
        }
        $this->info("User diimpor: {$userCount}");

        // 4. Import Arsip (Chunked for performance)
        $this->info('Mengimpor arsip...');
        $arsipCount = 0;
        $legacyDb->table('tbl_arsip')->orderBy('id')->chunk(500, function ($arsips) use (&$arsipCount) {
            $insertData = [];
            foreach ($arsips as $a) {
                $level = ($a->level == 1) ? 'rahasia' : 'publik';
                $status = match ((int)$a->status) {
                    2 => 'publikasi',
                    3 => 'sampah',
                    default => 'draft'
                };

                $tanggal = (!empty($a->tanggal) && $a->tanggal !== '0000-00-00') ? $a->tanggal : null;
                $deletedAt = (!empty($a->deleted_at) && $a->deleted_at !== '0000-00-00 00:00:00') ? $a->deleted_at : null;
                $createdAt = (!empty($a->created_at) && $a->created_at !== '0000-00-00 00:00:00') ? $a->created_at : now();
                $updatedAt = (!empty($a->updated_at) && $a->updated_at !== '0000-00-00 00:00:00') ? $a->updated_at : now();

                $insertData[] = [
                    'id' => $a->id,
                    'nomor' => $a->nomor,
                    'informasi' => $a->informasi,
                    'pencipta' => $a->pencipta,
                    'tanggal' => $tanggal,
                    'klasifikasi_id' => $a->klasifikasi_id,
                    'user_id' => $a->admin_id,
                    'level' => $level,
                    'status' => $status,
                    'viewers_count' => (int)($a->viewers ?? 0),
                    'deleted_at' => $deletedAt,
                    'created_at' => $createdAt,
                    'updated_at' => $updatedAt,
                ];
                $arsipCount++;
            }
            DB::table('arsips')->upsert(
                $insertData,
                ['id'],
                ['nomor', 'informasi', 'pencipta', 'tanggal', 'klasifikasi_id', 'user_id', 'level', 'status', 'viewers_count', 'deleted_at', 'updated_at']
            );
        });
        $this->info("Arsip diimpor: {$arsipCount}");

        // 5. Import Lampiran (Chunked for performance)
        $this->info('Mengimpor lampiran...');
        $existingArsipIds = DB::table('arsips')->pluck('id')->flip()->all();
        $lampiranCount = 0;
        $legacyDb->table('tbl_lampiran')->orderBy('id')->chunk(1000, function ($lampirans) use (&$lampiranCount, $existingArsipIds) {
            $insertData = [];
            foreach ($lampirans as $l) {
                if (!isset($existingArsipIds[$l->arsip_id])) {
                    continue; // Skip orphan attachment
                }

                $path = $l->url ?? '';
                $filename = basename($path);
                if (empty($filename)) {
                    $filename = 'lampiran_' . $l->id;
                }

                $deletedAt = (!empty($l->deleted_at) && $l->deleted_at !== '0000-00-00 00:00:00') ? $l->deleted_at : null;
                $createdAt = (!empty($l->created_at) && $l->created_at !== '0000-00-00 00:00:00') ? $l->created_at : now();
                $updatedAt = (!empty($l->updated_at) && $l->updated_at !== '0000-00-00 00:00:00') ? $l->updated_at : now();

                $insertData[] = [
                    'id' => $l->id,
                    'arsip_id' => $l->arsip_id,
                    'original_name' => $filename,
                    'file_name' => 'lamp_' . $l->id . '_' . $filename,
                    'file_path' => $path,
                    'mime_type' => $l->type ?? 'application/octet-stream',
                    'file_size' => 0,
                    'deleted_at' => $deletedAt,
                    'created_at' => $createdAt,
                    'updated_at' => $updatedAt,
                ];
                $lampiranCount++;
            }
            DB::table('lampirans')->upsert(
                $insertData,
                ['id'],
                ['arsip_id', 'original_name', 'file_name', 'file_path', 'mime_type', 'deleted_at', 'updated_at']
            );
        });
        $this->info("Lampiran diimpor: {$lampiranCount}");

        // 6. Import Aduan
        $this->info('Mengimpor aduan...');
        $legacyAduan = $legacyDb->table('tbl_aduan')->get();
        $aduanCount = 0;
        foreach ($legacyAduan as $ad) {
            $status = match ((int)($ad->status ?? 1)) {
                2 => 'diproses',
                3 => 'selesai',
                4 => 'ditolak',
                default => 'menunggu'
            };

            $desc = $ad->aduan ?? 'Aduan masyarakat';
            $judul = mb_substr($desc, 0, 80);

            $deletedAt = (!empty($ad->deleted_at) && $ad->deleted_at !== '0000-00-00 00:00:00') ? $ad->deleted_at : null;
            $createdAt = (!empty($ad->created_at) && $ad->created_at !== '0000-00-00 00:00:00') ? $ad->created_at : now();
            $updatedAt = (!empty($ad->updated_at) && $ad->updated_at !== '0000-00-00 00:00:00') ? $ad->updated_at : now();

            Aduan::updateOrCreate(
                ['id' => $ad->id],
                [
                    'tiket' => $ad->kode ?? ('TK-' . str_pad($ad->id, 5, '0', STR_PAD_LEFT)),
                    'nama' => $ad->nama ?? 'Anonim',
                    'email' => $ad->email ?? 'no-email@wonosobokab.go.id',
                    'no_hp' => $ad->no_hp ?? null,
                    'judul' => $judul,
                    'deskripsi' => $desc,
                    'status' => $status,
                    'deleted_at' => $deletedAt,
                    'created_at' => $createdAt,
                    'updated_at' => $updatedAt,
                ]
            );
            $aduanCount++;
        }
        $this->info("Aduan diimpor: {$aduanCount}");

        // 7. Import Visitors
        $this->info('Mengimpor visitor...');
        $visitorCount = 0;
        $legacyDb->table('tbl_visitor')->orderBy('id')->chunk(500, function ($visitors) use (&$visitorCount) {
            $insertData = [];
            foreach ($visitors as $v) {
                $createdAt = (!empty($v->created_at) && $v->created_at !== '0000-00-00 00:00:00') ? $v->created_at : now();
                $updatedAt = (!empty($v->updated_at) && $v->updated_at !== '0000-00-00 00:00:00') ? $v->updated_at : now();

                $insertData[] = [
                    'id' => $v->id,
                    'nama' => 'Pengunjung ' . $v->id,
                    'email' => 'visitor' . $v->id . '@guest.local',
                    'no_hp' => null,
                    'alamat' => null,
                    'tujuan' => 'Kunjungan Portal',
                    'ip_address' => $v->ip ?? null,
                    'user_agent' => $v->user_agent ?? null,
                    'created_at' => $createdAt,
                    'updated_at' => $updatedAt,
                ];
                $visitorCount++;
            }
            DB::table('visitors')->upsert(
                $insertData,
                ['id'],
                ['ip_address', 'user_agent', 'updated_at']
            );
        });
        $this->info("Visitor diimpor: {$visitorCount}");

        $this->info('=========================================');
        $this->info('MIGRASI DATA DARI MAHAMERU_DB_BARU SELESAI!');
        $this->info("Ringkasan Data Baru:");
        $this->info("- Klasifikasi : " . Klasifikasi::count());
        $this->info("- Arsip       : " . Arsip::count());
        $this->info("- Lampiran    : " . Lampiran::count());
        $this->info("- Users       : " . User::count());
        $this->info("- Aduan       : " . Aduan::count());
        $this->info("- Visitor     : " . Visitor::count());
        $this->info('=========================================');

        return 0;
    }
}
