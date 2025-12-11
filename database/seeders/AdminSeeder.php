<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;          // Tambahkan baris ini!!

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'name' => 'Admin',
            'email' => 'admin@antrian.com',
            'password' => bcrypt('password123'),
        ]);
    }
}