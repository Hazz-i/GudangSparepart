<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Rantai Motor', 'category' => 'semua', 'brand' => 'DID', 'description' => 'Rantai DID, dirancang untuk performa maksimal dan ketahanan dalam perjalanan jauh.', 'price' => 95000, 'original_price' => 100000, 'stock' => 50, 'image' => 'OTIaErqi3E8uuo1HNaZgjMtin2kugmAz3AznivwL.jpg'],
            ['name' => 'Kampas Rem', 'category' => 'Belakang', 'brand' => 'Honda', 'description' => 'Kampas rem belakang Honda Beat, Genio, Scoopy, Spacy, Vario 110, Vario 125, Vario 150, dan Vario 160 CBS.', 'price' => 55500, 'original_price' => 70000, 'stock' => 50, 'image' => 'G6JEIG0tPcfDa5NmpWwZ4uqSVdUIGXR3aM2RqfxM.jpg'],
            ['name' => 'Busi', 'category' => 'semua', 'brand' => 'Yamaha', 'description' => 'Busi Spark Plug CPR9EA-9 (NG).', 'price' => 18000, 'original_price' => 20000, 'stock' => 40, 'image' => 'XtyMDTg2rc4rP9jRQpEu9X3BKkQHMm8uMpem3c31.png'],
            ['name' => 'Kampas Rem', 'category' => 'Depan', 'brand' => 'Honda', 'description' => 'Kampas rem depan Honda Beat, Scoopy, Spacy, Stylo 160, Vario 110, Vario 125, Vario 150, dan Vario 160.', 'price' => 60500, 'original_price' => 70000, 'stock' => 10, 'image' => 'bBuMVrr4a6s7x62X2HjDTVA2Ulu6e345blk6IGX9.jpg'],
            ['name' => 'Roller', 'category' => 'semua', 'brand' => 'Honda', 'description' => 'Roller set Honda Vario 125 eSP.', 'price' => 54000, 'original_price' => 55000, 'stock' => 50, 'image' => 'jM0C2JPvtLZ21nYXiaLguYr5aGN7rGVXBrr6NlSG.jpg'],
            ['name' => 'Aki', 'category' => 'semua', 'brand' => 'Honda', 'description' => 'Aki 6N4-2A-4 GS untuk Honda WIN.', 'price' => 86000, 'original_price' => 90000, 'stock' => 1, 'image' => '55XhjZnvO0DtslbFok6cpMKE8cR2HgQfpW0gRFkX.jpg'],
            ['name' => 'Ban', 'category' => 'Belakang', 'brand' => 'Yamaha', 'description' => 'Ban tubeless belakang 80/90-17 untuk Honda Sonic 150R.', 'price' => 347000, 'original_price' => 350000, 'stock' => 20, 'image' => 's3136f9slDvD4SyqKPq6ciXS35iyccBeGhVwQm78.jpg'],
            ['name' => 'Ban', 'category' => 'Depan', 'brand' => 'Honda', 'description' => 'Ban tubeless depan 110/70-14 untuk Honda PCX 160 K1ZV.', 'price' => 347000, 'original_price' => 380000, 'stock' => 10, 'image' => 'YwgSCJ2YHQ4U9Ks3pbZc9SSoRSyWV8GlJoaoD7FQ.jpg'],
            ['name' => 'Filter Udara', 'category' => 'semua', 'brand' => 'Yamaha', 'description' => 'Saringan udara untuk Honda CRF 150L K84.', 'price' => 88000, 'original_price' => 90000, 'stock' => 24, 'image' => 'E9jiE0QwWGlyGCZcOKKYYmehBcrD9DOe2Ga19BDX.jpg'],
            ['name' => 'Shockbreaker', 'category' => 'Belakang', 'brand' => 'Yamaha', 'description' => 'Shockbreaker belakang Honda Stylo 160.', 'price' => 289000, 'original_price' => 290000, 'stock' => 49, 'image' => 'HO7ZA2kzqCdGpp3fWDjYhCLShRmZcrKPtERMXY1u.jpg'],
            ['name' => 'Piston', 'category' => 'semua', 'brand' => 'Honda', 'description' => 'Seher set, piston kit standar Honda CS1.', 'price' => 128000, 'original_price' => 130000, 'stock' => 40, 'image' => 'TfTOEy4UwmqZkpElK4IUUQ7OUK9BpHIufsNS0CHK.jpg'],
            ['name' => 'Kipas CVT', 'category' => 'semua', 'brand' => 'Yamaha', 'description' => 'Kipas CVT, findrive face Honda BeAT karburator KVY.', 'price' => 29000, 'original_price' => 35000, 'stock' => 40, 'image' => 'e0ry30ZAfbGV94iWoXlBSDHF4MjbeQ8hOjYhMjyf.jpg'],
            ['name' => 'Velg', 'category' => 'Belakang', 'brand' => 'Yamaha', 'description' => 'Velg belakang Honda BeAT karburator ring 14 x 2.15 inci.', 'price' => 729000, 'original_price' => 740000, 'stock' => 37, 'image' => 'JqMOw2hoAxX5ckG5ZxjcgvAPLtCU27UWTmcSDQE1.jpg'],
            ['name' => 'Oli gardan', 'category' => 'Depan', 'brand' => 'Honda', 'description' => 'Oli gardan transmission gear oil fully synthetic.', 'price' => 17800, 'original_price' => 20000, 'stock' => 0, 'image' => '7aQ6JBEwdFf4yEOUJKhqkwQo9EC7RibJbLGNqKQq.jpg'],
        ];

        foreach ($products as $product) {
            $filename = $product['image'];
            $source = database_path('seeders/product-images/' . $filename);

            if (!is_file($source)) {
                throw new RuntimeException("Bundled product image is missing: {$filename}");
            }

            Storage::disk('public')->put('products/' . $filename, file_get_contents($source));

            Product::firstOrCreate(
                [
                    'name' => $product['name'],
                    'category' => $product['category'],
                    'brand' => $product['brand'],
                ],
                [
                    'description' => $product['description'],
                    'original_price' => $product['original_price'],
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                    'status' => match (true) {
                        $product['stock'] === 0 => 'out_of_stock',
                        $product['stock'] <= 10 => 'low_stock',
                        default => 'in_stock',
                    },
                    'image_url' => '/storage/products/' . $filename,
                ]
            );
        }
    }
}
