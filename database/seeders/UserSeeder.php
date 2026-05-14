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
        $users = [
            [
                'name' => 'Administrator',
                'email' => 'admin@netsolutions.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now()
            ],
            [
                'name' => 'Kasir',
                'email' => 'kasir@netsolutions.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now()
            ],
            [
                'name' => 'Gudang',
                'email' => 'gudang@netsolutions.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now()
            ]
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
