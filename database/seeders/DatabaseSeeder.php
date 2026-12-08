<?php

namespace Database\Seeders;

use App\Models\ConferenceRoom;
use App\Models\SitePage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed only clean production baseline data: 4 role accounts, 4 empty rooms, and CMS pages.
     * No dummy abstracts, reviews, invoices, or schedules are created.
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

        $rooms = [
            [
                'code' => 'ROOM-A',
                'name' => 'Room A',
                'track' => 'Track 1 · Social Sciences & Cultural Studies',
                'session_chair' => null,
                'location' => 'Lantai 2 · Wing Utara, BNDCC Nusa Dua',
                'capacity' => 80,
                'slot_duration_minutes' => 10,
                'break_between_slots_minutes' => 1,
                'is_active' => true,
            ],
            [
                'code' => 'ROOM-B',
                'name' => 'Room B',
                'track' => 'Track 3 · Tourism, Hospitality & Destination Management',
                'session_chair' => null,
                'location' => 'Lantai 2 · Wing Selatan, BNDCC Nusa Dua',
                'capacity' => 80,
                'slot_duration_minutes' => 10,
                'break_between_slots_minutes' => 1,
                'is_active' => true,
            ],
            [
                'code' => 'ROOM-C',
                'name' => 'Room C',
                'track' => 'Track 2 · Language, Linguistics & Communication',
                'session_chair' => null,
                'location' => 'Lantai 2 · Ruang Ubud, BNDCC Nusa Dua',
                'capacity' => 60,
                'slot_duration_minutes' => 10,
                'break_between_slots_minutes' => 1,
                'is_active' => true,
            ],
            [
                'code' => 'ROOM-D',
                'name' => 'Room D',
                'track' => 'Track 4 · Interdisciplinary & Emerging Perspectives',
                'session_chair' => null,
                'location' => 'Lantai 2 · Ruang Kintamani, BNDCC Nusa Dua',
                'capacity' => 60,
                'slot_duration_minutes' => 10,
                'break_between_slots_minutes' => 1,
                'is_active' => true,
            ],
        ];

        foreach ($rooms as $room) {
            ConferenceRoom::firstOrCreate(['code' => $room['code']], $room);
        }

        SitePage::syncFromContentFiles(false);

        $this->call(PortalDemoSeeder::class);
    }
}
