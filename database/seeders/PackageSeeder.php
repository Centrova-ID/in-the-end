<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('packages')->insert([
            [
                'name' => 'Bronze Tier — Wanderer',
                'price' => 9.99,
                'description' => 'Basic alpha access with starter gear pack.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Silver Tier — Sentinel',
                'price' => 24.99,
                'description' => 'Alpha access + exclusive sentinel armor set & bonus credits.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Gold Tier — Vanguard',
                'price' => 49.99,
                'description' => 'Full alpha access + legendary vanguard weapon skin & title.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Platinum Tier — Ascendant',
                'price' => 99.99,
                'description' => 'Everything in Gold + closed beta key, soundtrack & artbook.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
