<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            ['name' => 'Pemrograman', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Basis Data', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Jaringan Komputer', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sistem Informasi', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
