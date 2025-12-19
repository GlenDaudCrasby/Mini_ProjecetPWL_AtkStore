<?php

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
class Atkseeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
         $faker = Faker::create('id_ID');

        $namaBarang = [
            'Pulpen Gel', 'Buku Catatan', 'Pensil 2B', 'Penghapus Karet', 'Penggaris 30cm',
            'Spidol Permanent', 'Stabilo Warna', 'Lem Kertas', 'Cutter Tajam', 'Refill Pulpen',
            'Binder A5', 'Map Plastik', 'Map Kancing', 'Amplop Coklat', 'Sticky Notes',
            'Lakban Bening', 'Gunting Kantor', 'Penjepit Kertas', 'Paper Clip', 'Tinta Printer',
            'Flashdisk 16GB', 'Buku Gambar', 'Stopmap Kertas', 'Kertas HVS A4', 'Kertas Fotokopi',
            'Label Nama', 'Spidol Whiteboard', 'Penghapus Papan', 'Pensil Warna', 'Correction Pen',
            'Correction Tape', 'Buku Agenda', 'Buku Kas', 'Bolpoin Hitam', 'Bolpoin Biru',
            'Bolpoin Merah', 'Penjepit Uang', 'Binder Clip', 'Stempel Otomatis', 'Tinta Stempel',
            'Nota Penjualan', 'Kuitansi', 'Clipboard', 'Cutter Besar', 'Cutter Kecil',
            'Staples', 'Isi Staples', 'Penghapus Pensil', 'Penggaris Besi', 'Penggaris Segitiga'
        ];

        $merekList = [
            'Faber-Castell', 'Joyko', 'Kenko', 'Pilot', 'Zebra', 
            'Deli', 'Snowman', 'Sinar Dunia', 'Kiky', 'Paper One',
            'Stabilo', 'Standard', 'Pentel', 'Artline', 'Faster',
            'Greebel', 'Titi', 'Morning Glory', 'Panther', 'Bantex'
        ];

        for ($i = 1; $i <= 50; $i++) {
            DB::table('atk')->insert([
                'kode_barang' => 'ATK' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'nama_barang' => $namaBarang[$i - 1],
                'merek' => $faker->randomElement($merekList),
                'harga' => $faker->numberBetween(2000, 50000),
                'stok' => $faker->numberBetween(10, 200),
                'warna' => $faker->safeColorName,
                'deskripsi' => $faker->sentence(10),
                'Gambar' => $faker->imageUrl(null, 640, 480)
            ]);
        }
    }
}
