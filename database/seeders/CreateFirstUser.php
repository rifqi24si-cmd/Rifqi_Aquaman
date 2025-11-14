<?php

namespace Database\Seeders;

use App\Models\User; // Pastikan 'use App\Models\User' sudah ada
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // Pastikan 'use Illuminate\Support\Facades\Hash' sudah ada
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CreateFirstUser extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'gatot@pcr.ac.id',
            'password' => Hash::make('gatotkaca'), // <-- Ini yang sudah diperbaiki
        ]);
    }
}
