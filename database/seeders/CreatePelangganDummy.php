<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // <-- Tetap butuh ini

class CreatePelangganDummy extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // HAPUS baris: $faker = Factory::create();

        foreach (range(1, 100) as $index) {
            DB::table('pelanggan')->insert([
                'first_name' => fake()->firstName, // Ganti $faker-> jadi fake()->
                'last_name'  => fake()->lastName,
                'birthday'   => fake()->date('Y-m-d', '2005-12-31'),
                'gender'     => fake()->randomElement(['Male', 'Female', 'Other']),
                'email'      => fake()->unique()->safeEmail,
                'phone'      => fake()->phoneNumber,
            ]);
        }
    }
}
