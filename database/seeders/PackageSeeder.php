<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Package::create([
            'kode_package' => 'PKG001',
            'nama_package' => 'Service Ringan',
            'deskripsi' => 'Ganti oli, cek kelistrikan, cek rem',
            'harga_package' => 50000
        ]);

        \App\Models\Package::create([
            'kode_package' => 'PKG002',
            'nama_package' => 'Service Besar',
            'deskripsi' => 'Turun mesin, bersihkan karburator/injeksi',
            'harga_package' => 150000
        ]);

        \App\Models\Package::create([
            'kode_package' => 'PKG003',
            'nama_package' => 'Ganti Oli + Tune Up',
            'deskripsi' => 'Ganti oli mesin, cek filter udara, cek busi',
            'harga_package' => 75000
        ]);

        \App\Models\Package::create([
            'kode_package' => 'PKG004',
            'nama_package' => 'Service CVT',
            'deskripsi' => 'Bersihkan CVT, cek roller, cek v-belt',
            'harga_package' => 60000
        ]);
    }
}
