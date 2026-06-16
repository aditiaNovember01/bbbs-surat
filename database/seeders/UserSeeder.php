<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Jalankan database seeds.
     */
    public function run(): void
    {
        // Buat Admin
        User::updateOrCreate(
            ['email' => 'admin@barungbarungbelantaiselatan.com'],
            [
                'nama' => 'Administrator',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // Buat Wali Nagari
        User::updateOrCreate(
            ['email' => 'walinagari@barungbarungbelantaiselatan.com'],
            [
                'nama' => 'Wali Nagari Hendro Wardani S.Or',
                'password' => Hash::make('wali123'),
                'role' => 'wali',
            ]
        );

        // Buat beberapa wali nagari tambahan untuk testing
        User::updateOrCreate(
            ['email' => 'sekretaris@barungbarungbelantaiselatan.com'],
            [
                'nama' => 'Sekretaris Nagari',
                'password' => Hash::make('sekretaris123'),
                'role' => 'wali',
            ]
        );

        User::updateOrCreate(
            ['email' => 'bendahara@barungbarungbelantaiselatan.com'],
            [
                'nama' => 'Bendahara Nagari',
                'password' => Hash::make('bendahara123'),
                'role' => 'wali',
            ]
        );

        $this->command->info('Data pengguna berhasil dibuat!');
        $this->command->info('Admin: admin@barungbarungbelantaiselatan.com / admin123');
        $this->command->info('Wali Nagari: walinagari@barungbarungbelantaiselatan.com / wali123');
    }
}
