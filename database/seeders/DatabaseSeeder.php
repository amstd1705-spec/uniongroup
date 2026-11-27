<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with the four ICSoLT portal roles.
     */
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Super Admin ICSoLT',
                'email' => 'superadmin@icsolt-conference.org',
                'role' => User::ROLE_SUPER_ADMIN,
            ],
            [
                'name' => 'Dr. Reviewer ICSoLT',
                'email' => 'reviewer@icsolt-conference.org',
                'role' => User::ROLE_REVIEWER,
            ],
            [
                'name' => 'Peserta ICSoLT',
                'email' => 'peserta@icsolt-conference.org',
                'role' => User::ROLE_PESERTA,
            ],
            [
                'name' => 'Tim Keuangan ICSoLT',
                'email' => 'keuangan@icsolt-conference.org',
                'role' => User::ROLE_KEUANGAN,
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'role' => $account['role'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
