<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('t_users')->insert([
            'name' => 'User',
            'email' => 'user@snackland.com',
            'password' => Hash::make('123456789'),
            'email_verified_at' => now(),
            'active_flag' => 1
        ]);
    }
}
