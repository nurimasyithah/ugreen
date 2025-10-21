<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Admin Users
        User::create([
            'nama' => 'Admin UGreen',
            'email' => 'admin@ugreen.com',
            'password' => Hash::make('password'),
            'no_hp' => '081234567890',
            'role' => 'admin',
        ]);

        User::create([
            'nama' => 'Supervisor Green',
            'email' => 'supervisor@ugreen.com',
            'password' => Hash::make('password'),
            'no_hp' => '081234567891',
            'role' => 'admin',
        ]);

        // Regular Users - Pelanggan
        User::create([
            'nama' => 'Andi Wijaya',
            'email' => 'andi.wijaya@gmail.com',
            'password' => Hash::make('password'),
            'no_hp' => '081234567892',
            'role' => 'user',
        ]);

        User::create([
            'nama' => 'Sari Indah Permata',
            'email' => 'sari.indah@gmail.com',
            'password' => Hash::make('password'),
            'no_hp' => '081234567893',
            'role' => 'user',
        ]);

        User::create([
            'nama' => 'Budi Hartono',
            'email' => 'budi.hartono@yahoo.com',
            'password' => Hash::make('password'),
            'no_hp' => '082345678901',
            'role' => 'user',
        ]);

        User::create([
            'nama' => 'Nina Rahayu',
            'email' => 'nina.rahayu@gmail.com',
            'password' => Hash::make('password'),
            'no_hp' => '082345678902',
            'role' => 'user',
        ]);

        User::create([
            'nama' => 'Dedi Kurniawan',
            'email' => 'dedi.kurniawan@hotmail.com',
            'password' => Hash::make('password'),
            'no_hp' => '083456789012',
            'role' => 'user',
        ]);

        User::create([
            'nama' => 'Lina Marlina',
            'email' => 'lina.marlina@gmail.com',
            'password' => Hash::make('password'),
            'no_hp' => '083456789013',
            'role' => 'user',
        ]);

        User::create([
            'nama' => 'Rizki Pratama',
            'email' => 'rizki.pratama@gmail.com',
            'password' => Hash::make('password'),
            'no_hp' => '084567890123',
            'role' => 'user',
        ]);

        User::create([
            'nama' => 'Maya Safitri',
            'email' => 'maya.safitri@outlook.com',
            'password' => Hash::make('password'),
            'no_hp' => '084567890124',
            'role' => 'user',
        ]);
    }
}
