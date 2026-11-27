<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SwkBootstrapAdminSeeder extends Seeder
{
    public function run(): void
    {
        $username = trim((string) env('SWK_ADMIN_USERNAME'));
        $password = (string) env('SWK_ADMIN_PASSWORD');

        if ($username === '' && $password === '' && User::where('role', 'super_admin')->exists()) {
            return;
        }

        if ($username === '' || strlen($password) < 14) {
            throw new \RuntimeException('Atur SWK_ADMIN_USERNAME dan SWK_ADMIN_PASSWORD (minimal 14 karakter) sebelum melakukan seeding pada database baru.');
        }

        User::firstOrCreate(
            ['username' => $username],
            [
                'name' => trim((string) env('SWK_ADMIN_NAME', 'Administrator Saka')) ?: 'Administrator Saka',
                'password' => Hash::make($password),
                'role' => 'super_admin',
                'angkatan' => now()->format('Y') . '/' . (now()->year + 1),
                'status' => 'Aktif',
                'must_change_password' => true,
            ]
        );
    }
}
