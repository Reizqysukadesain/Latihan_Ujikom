<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JenisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jenis')->insert([
            'nama_jenis' => 'Paintings',
        ]);

        DB::table('jenis')->insert([
            'nama_jenis' => 'Electronics',
        ]);

        DB::table('jenis')->insert([
            'nama_jenis' => 'Decorations',
        ]);

        DB::table('jenis')->insert([
            'nama_jenis' => 'Tools',
        ]);

        DB::table('jenis')->insert([
            'nama_jenis' => 'Electronic parts',
        ]);

        DB::table('jenis')->insert([
            'nama_jenis' => 'Furnitures',
        ]);

        DB::table('jenis')->insert([
            'nama_jenis' => 'Clothes',
        ]);

        DB::table('jenis')->insert([
            'nama_jenis' => 'Accessories',
        ]);


    }
}
