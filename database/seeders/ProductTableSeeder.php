<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\FAcades\DB;
use App\Models\Product;

class ProductTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::factory()->count(50)->create();
        
        $now= now(); //variable untuk tanggal (sekarang)
        DB::table('products')->insert([
            'name' => 'sepatu',
            'brand_id' => 1,    // misal id brand Nike
            'category_id' => 1, // misal id kategori Running
            'price' => 12000000,
            'stock' => 120,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // DB::table('products')->insert([
        //     'name' => 'Samsung',
        //     'price' => 24000000,
        //     'stock' => 120,
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);
    }
}
