<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('profiles')->insert([
            'instansi_name' => 'Bumdes Kita',
            'description' => 'Profil resmi Bumdes Kita.',
            'address' => 'Jl. Pemuda No. 148, Semarang, Jawa Tengah',
            'phone' => '0241234567',
            'facebook' => 'https://facebook.com/bumdeskita',
            'instagram' => 'https://instagram.com/bumdeskita',
            'gmap_embed' => '<iframe src="https://www.google.com/maps/embed?..."></iframe>',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
