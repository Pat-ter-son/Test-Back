<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'last_name' => 'admin',
            'first_name' => 'admin',
            'phone' => '90522324',
            'login' => 'admin',
            'address' => 'address',
            'commission' => 0,
            'hired_year' => now(),
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
        ]);
    }
}
