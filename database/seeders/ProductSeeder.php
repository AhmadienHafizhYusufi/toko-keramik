<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Granite Tile 60x60 Putih Carrara',
                'slug' => 'granite-tile-60x60-putih-carrara',
                'category' => 'keramik_lantai',
                'unit' => 'dus',
                'price' => 145000,
                'stock' => 45,
                'specs' => [
                    'ukuran' => '60 x 60 cm',
                    'isi_per_dus' => 4,
                    'm2_per_dus' => 1.44,
                    'finish' => 'Glossy',
                    'berat_kg' => 28,
                ],
                'description' => 'Granite tile motif marmer putih Carrara elegan, cocok untuk ruang tamu dan area komersial. Permukaan glossy mudah dibersihkan.',
            ],
            [
                'name' => 'Keramik Lantai 50x50 Terrazzo Abu',
                'slug' => 'keramik-lantai-50x50-terrazzo-abu',
                'category' => 'keramik_lantai',
                'unit' => 'dus',
                'price' => 88000,
                'stock' => 60,
                'specs' => [
                    'ukuran' => '50 x 50 cm',
                    'isi_per_dus' => 4,
                    'm2_per_dus' => 1.00,
                    'finish' => 'Matte / Anti-Slip',
                    'berat_kg' => 19,
                ],
                'description' => 'Keramik lantai motif terrazzo abu-abu modern dengan permukaan matte anti-slip, aman untuk teras maupun dapur.',
            ],
            [
                'name' => 'Keramik Dinding 25x40 Motif Batu Alam',
                'slug' => 'keramik-dinding-25x40-motif-batu-alam',
                'category' => 'keramik_dinding',
                'unit' => 'dus',
                'price' => 68000,
                'stock' => 80,
                'specs' => [
                    'ukuran' => '25 x 40 cm',
                    'isi_per_dus' => 10,
                    'm2_per_dus' => 1.00,
                    'finish' => 'Textured',
                    'berat_kg' => 15,
                ],
                'description' => 'Keramik dinding bertekstur batu alam untuk kamar mandi, pagar, dan fasad rumah.',
            ],
            [
                'name' => 'Semen Tiga Roda 50 Kg',
                'slug' => 'semen-tiga-roda-50-kg',
                'category' => 'semen',
                'unit' => 'sak',
                'price' => 62000,
                'stock' => 120,
                'specs' => [
                    'berat_kg' => 50,
                    'tipe' => 'PCC (Portland Composite Cement)',
                ],
                'description' => 'Semen serbaguna berkualitas tinggi untuk pasangan bata, plesteran, acian, dan pengecoran.',
            ],
            [
                'name' => 'Semen Perekat Keramik MU-400 (25 Kg)',
                'slug' => 'semen-perekat-keramik-mu-400-25-kg',
                'category' => 'semen',
                'unit' => 'sak',
                'price' => 95000,
                'stock' => 55,
                'specs' => [
                    'berat_kg' => 25,
                    'daya_sebar' => '5 m2 / sak',
                ],
                'description' => 'Mortar instan perekat keramik dan granite tile berdaya rekat tinggi, mencegah keramik terangkat (popping).',
            ],
            [
                'name' => 'Cat Tembok Interior Putih 5 Kg',
                'slug' => 'cat-tembok-interior-putih-5-kg',
                'category' => 'cat',
                'unit' => 'kaleng',
                'price' => 135000,
                'stock' => 35,
                'specs' => [
                    'berat_kg' => 5,
                    'finish' => 'Matte',
                    'daya_sebar' => '45 - 50 m2 / lapis',
                ],
                'description' => 'Cat tembok interior rendah bau dengan daya tutup maksimal dan warna putih cerah tahan lama.',
            ],
        ];

        foreach ($products as $item) {
            Product::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
