<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BuyerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       DB::table('buyers')->insert([
        'username'=>'epan',
        'password'=>bcrypt('epansikma'),
        'no_telp'=>'083808133278'
       ]);
    }
}
