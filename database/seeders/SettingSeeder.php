<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
          DB::table('settings')->insert([
            [
                'key' => 'stock_policy',
                'value' => '1',
                'description' => 'Batasi',
                'created_at' => now(),
                'updated_at' => now(),

            ],
            [
                'key' => 'pos_view',
                'value' => '2',
                'description' => 'Card/standar',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
