<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now(); //variable untuk tanggal (sekarang)
        DB::table('category')->insert([
            'name' => 'Running',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('category')->insert([
            'name' => 'Boost',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
    
}
