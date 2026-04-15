<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LendingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('lendings')->insert([
            [
                'item_id' => 1,
                'name' => 'Ahmad Fauzi',
                'total' => 2,
                'description' => 'Borrowed for project work',
                'created_at' => now()->subDays(5),
                'edited_by' =>  'Staff IT',
            ],
            [
                'item_id' => 2,
                'name' => 'Sofia Rahma',
                'total' => 1,
                'description' => 'Borrowed for presentation',
                'created_at' => now()->subDays(3),
                'edited_by' =>  'Staff IT',
            ],
            [
                'item_id' => 3,
                'name' => 'Siti Nurhaliza',
                'total' => 3,
                'description' => 'Borrowed for photography project',
                'created_at' => now()->subDays(1),
                'edited_by' =>  'Staff IT',
            ],
            [
                'item_id' => 4,
                'name' => 'Rizky Pratama',
                'total' => 3,
                'description' => 'Borrowed for office work',
                'created_at' => now()->subDays(2),
                'edited_by' =>  'Staff IT',
            ],
        ]);
    }
}
