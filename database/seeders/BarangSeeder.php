<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan kategori dan lokasi sudah ada
        $kategoriId = DB::table('kategoris')->first()->id ?? 1;
        $lokasiId = DB::table('lokasis')->first()->id ?? 1;

        DB::table('barangs')->insert([
            [
                'kode_barang' => 'BRG001',
                'nama_barang' => 'Laptop Dell XPS 13',
                'kategori_id' => $kategoriId,
                'lokasi_id' => $lokasiId,
                'jumlah' => 5,
                'satuan' => 'Unit',
                'kondisi' => 'Baik',
                'tanggal_pengadaan' => '2024-01-15',
                'gambar' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_barang' => 'BRG002',
                'nama_barang' => 'Proyektor Epson EB-X41',
                'kategori_id' => $kategoriId,
                'lokasi_id' => $lokasiId,
                'jumlah' => 3,
                'satuan' => 'Unit',
                'kondisi' => 'Baik',
                'tanggal_pengadaan' => '2024-02-20',
                'gambar' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_barang' => 'BRG003',
                'nama_barang' => 'Kursi Kantor Ergonomis',
                'kategori_id' => $kategoriId,
                'lokasi_id' => $lokasiId,
                'jumlah' => 10,
                'satuan' => 'Unit',
                'kondisi' => 'Baik',
                'tanggal_pengadaan' => '2024-03-10',
                'gambar' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}