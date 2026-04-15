<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('items')->insert([
            [
                'category_id' => 1,
                'name' => 'Meja',
                'total' => 10,
                'repair' => 0,
                'lending' => 0,
            ],
            [
                'category_id' => 1,
                'name' => 'Bangku',
                'total' => 10,
                'repair' => 0,
                'lending' => 0,
            ],
            [
                'category_id' => 2,
                'name' => 'Komputer',
                'total' => 18,
                'repair' => 0,
                'lending' => 0,
            ],
            [
                'category_id' => 2,
                'name' => 'kertas',
                'total' => 10,
                'repair' => 0,
                'lending' => 0,
            ],
            [
                'category_id' => 3,
                'name' => 'Sampah otomatis',
                'total' => 15,
                'repair' => 0,
                'lending' => 0,
            ],
            [
                'category_id' => 3,
                'name' => 'Camera sony z10',
                'total' => 20,
                'repair' => 0,
                'lending' => 0,
            ],
        ]);
    }
}
