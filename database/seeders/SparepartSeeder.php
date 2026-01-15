<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SparepartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Sparepart::create([
            'kode_sparepart' => 'SP001',
            'nama_sparepart' => 'Oli Mesin',
            'kategori' => 'Oli',
            'harga_jual' => 55000,
            'stok' => 100
        ]);

        \App\Models\Sparepart::create([
            'kode_sparepart' => 'SP002',
            'nama_sparepart' => 'Kampas Rem Depan',
            'kategori' => 'Rem',
            'harga_jual' => 35000,
            'stok' => 50
        ]);

        \App\Models\Sparepart::create([
            'kode_sparepart' => 'SP003',
            'nama_sparepart' => 'Busi',
            'kategori' => 'Mesin',
            'harga_jual' => 15000,
            'stok' => 200
        ]);

        \App\Models\Sparepart::create([
            'kode_sparepart' => 'SP004',
            'nama_sparepart' => 'Filter Udara',
            'kategori' => 'Mesin',
            'harga_jual' => 45000,
            'stok' => 40
        ]);

        \App\Models\Sparepart::create([
            'kode_sparepart' => 'SP005',
            'nama_sparepart' => 'Van Belt',
            'kategori' => 'Transmisi',
            'harga_jual' => 125000,
            'stok' => 30
        ]);

        \App\Models\Sparepart::create([
            'kode_sparepart' => 'SP006',
            'nama_sparepart' => 'Roller Set',
            'kategori' => 'Transmisi',
            'harga_jual' => 85000,
            'stok' => 35
        ]);

        \App\Models\Sparepart::create([
            'kode_sparepart' => 'SP007',
            'nama_sparepart' => 'Lampu Depan LED',
            'kategori' => 'Listrik',
            'harga_jual' => 75000,
            'stok' => 60
        ]);
    }
}
