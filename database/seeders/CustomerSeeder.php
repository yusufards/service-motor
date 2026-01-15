<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Customer::create([
            'nama' => 'Joko',
            'alamat' => 'Jl. Kebon Jeruk',
            'no_telepon' => '081122334455'
        ]);

        \App\Models\Customer::create([
            'nama' => 'Siti',
            'alamat' => 'Jl. Melati',
            'no_telepon' => '085566778899'
        ]);
    }
}
