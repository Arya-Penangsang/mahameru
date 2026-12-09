<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class ResetAdminPassword extends Command
{
    protected $signature = 'mahameru:reset-password {email=maulanaichwana@gmail.com} {password=admin123}';
    protected $description = 'Reset password akun administrator atau staf';

    public function handle(): int
    {
        $email = $this->argument('email');
        $password = $this->argument('password');

        $user = User::where('email', $email)->first();

        if (!$user) {
            // Jika user tidak ditemukan, buat akun admin baru
            $this->warn("User dengan email {$email} tidak ditemukan. Membuat akun baru...");
            $user = User::create([
                'name' => 'Administrator Mahameru',
                'email' => $email,
                'password' => Hash::make($password),
                'is_active' => true,
            ]);

            // Assign role admin
            $adminRole = Role::where('name', 'admin')->first();
            if ($adminRole) {
                $user->roles()->attach($adminRole->id);
            }

            $this->info("Akun baru berhasil dibuat!");
        } else {
            $user->password = Hash::make($password);
            $user->is_active = true;
            $user->save();
            $this->info("Password untuk {$email} berhasil diperbarui!");
        }

        $this->table(['Field', 'Keterangan'], [
            ['Nama', $user->name],
            ['Email', $user->email],
            ['Password Baru', $password],
            ['Status', $user->is_active ? 'Aktif' : 'Non-Aktif'],
        ]);

        return 0;
    }
}
