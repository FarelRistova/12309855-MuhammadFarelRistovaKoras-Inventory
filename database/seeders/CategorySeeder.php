<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'name' => 'Elektronik',
                'division' => 'Sarpras',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ATK',
                'division' => 'Sarpras',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Furniture',
                'division' => 'Tata Usaha',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kendaraan',
                'division' => 'Sarpras',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Peralatan Kebersihan',
                'division' => 'Tefa',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}