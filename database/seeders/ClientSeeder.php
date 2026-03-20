<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClientSeeder extends Seeder
{
    public function run()
    {
        DB::table('clients')->insert([
            ['nom' => 'Ali', 'email' => 'ali@gmail.com'],
            ['nom' => 'Sara', 'email' => 'sara@gmail.com'],
            ['nom' => 'Mouna', 'email' => 'mouna@gmail.com'],
            ['nom' => 'Youssef', 'email' => 'youssef@gmail.com']
        ]);
    }
}