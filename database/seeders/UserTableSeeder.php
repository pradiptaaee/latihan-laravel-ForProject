<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now(); //variable untuk tanggal (sekarang)
        DB::table('users')->insert([
            'name' => 'dipta Ganteng',
            'email' => 'pradipta@gmail.com',
            'password' => '12345678',
            'email_verified_at' => $now,
            
        ]);
    }
}
