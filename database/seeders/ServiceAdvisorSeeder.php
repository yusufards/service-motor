<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceAdvisorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\ServiceAdvisor::create([
            'nip' => 'SA001',
            'nama_advisor' => 'Budi Santoso',
            'no_telepon' => '081234567890'
        ]);

        \App\Models\ServiceAdvisor::create([
            'nip' => 'SA002',
            'nama_advisor' => 'Andi Wijaya',
            'no_telepon' => '089876543210'
        ]);

        \App\Models\ServiceAdvisor::create([
            'nip' => 'SA003',
            'nama_advisor' => 'Citra Lestari',
            'no_telepon' => '085512345678'
        ]);

        \App\Models\ServiceAdvisor::create([
            'nip' => 'SA004',
            'nama_advisor' => 'Dewi Sartika',
            'no_telepon' => '081298765432'
        ]);
    }
}
