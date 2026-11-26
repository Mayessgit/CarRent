<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@carrent.test'],
            [
                'name' => 'Yassine Ben Salah',
                'password' => Hash::make('password'),
                'phone' => '+216 22 500 100',
                'address' => '12 avenue Habib Bourguiba, 1001 Tunis',
                'country_code' => 'TN',
                'governorate' => 'Tunis',
                'city' => 'Tunis',
                'postal_code' => '1001',
                'role' => UserRole::Admin,
                'status' => UserStatus::Active,
                'email_verified_at' => now(),
            ]
        );

        $clients = [
            [
                'name' => 'Salma Trabelsi', 'email' => 'sophie@carrent.test',
                'phone' => '+216 22 145 780', 'address' => '12 rue de Marseille, 1001 Tunis',
                'governorate' => 'Tunis', 'city' => 'Tunis', 'postal_code' => '1001',
            ],
            [
                'name' => 'Karim Benali', 'email' => 'karim@carrent.test',
                'phone' => '+216 98 332 410', 'address' => '45 avenue Farhat Hached, 3000 Sfax',
                'governorate' => 'Sfax', 'city' => 'Sfax', 'postal_code' => '3000',
            ],
            [
                'name' => 'Leïla Bouazizi', 'email' => 'lea@carrent.test',
                'phone' => '+216 55 780 112', 'address' => '8 rue Ibn Khaldoun, 4000 Sousse',
                'governorate' => 'Sousse', 'city' => 'Sousse', 'postal_code' => '4000',
            ],
            [
                'name' => 'Mohamed Amrani', 'email' => 'mohamed@carrent.test',
                'phone' => '+216 97 901 440', 'address' => '19 avenue Habib Thameur, 4180 Houmt Souk',
                'governorate' => 'Médenine', 'city' => 'Djerba', 'postal_code' => '4180',
            ],
            [
                'name' => 'Inès Gharbi', 'email' => 'claire@carrent.test',
                'phone' => '+216 52 319 088', 'address' => '27 rue du Maghreb Arabe, 8050 Hammamet',
                'governorate' => 'Nabeul', 'city' => 'Hammamet', 'postal_code' => '8050',
            ],
            [
                'name' => 'Ahmed Tazi', 'email' => 'ahmed@carrent.test',
                'phone' => '+216 99 033 771', 'address' => '60 avenue Habib Bourguiba, 7000 Bizerte',
                'governorate' => 'Bizerte', 'city' => 'Bizerte', 'postal_code' => '7000',
            ],
        ];

        foreach ($clients as $client) {
            User::updateOrCreate(
                ['email' => $client['email']],
                [
                    'name' => $client['name'],
                    'password' => Hash::make('password'),
                    'phone' => $client['phone'],
                    'address' => $client['address'],
                    'country_code' => 'TN',
                    'governorate' => $client['governorate'],
                    'city' => $client['city'],
                    'postal_code' => $client['postal_code'],
                    'role' => UserRole::Client,
                    'status' => UserStatus::Active,
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
