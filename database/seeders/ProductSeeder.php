<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Isi data produk mengikuti title/label yang ada di resources/views/home.blade.php
        $products = [
            [
                'sku' => 'SKU-FREUDIAN-DC',
                'name' => 'Freudian Daniel Caesar',
                'brand' => 'Daniel Caesar',
                'description' => 'Album Freudian - Daniel Caesar',
            ],
            [
                'sku' => 'SKU-BABY-JB',
                'name' => 'Baby Justin Bieber',
                'brand' => 'Justin Bieber',
                'description' => 'Album Baby - Justin Bieber',
            ],
            [
                'sku' => 'SKU-SOS-SZA',
                'name' => 'SOS SZA',
                'brand' => 'SZA',
                'description' => 'Album SOS - SZA',
            ],
            [
                'sku' => 'SKU-KEANE',
                'name' => 'Somewhere Only We Know Keane',
                'brand' => 'Keane',
                'description' => 'Album Somewhere Only We Know - Keane',
            ],
            [
                'sku' => 'SKU-NEVER-ENOUGH-DC',
                'name' => 'Never Enough Daniel Caesar',
                'brand' => 'Daniel Caesar',
                'description' => 'Album Never Enough - Daniel Caesar',
            ],
            [
                'sku' => 'SKU-BLOND-FO',
                'name' => 'Blond Frank Ocean',
                'brand' => 'Frank Ocean',
                'description' => 'Album Blond - Frank Ocean',
            ],
            [
                'sku' => 'SKU-CASE-STUDY-01-DC',
                'name' => 'Case Study 01 Daniel Caesar',
                'brand' => 'Daniel Caesar',
                'description' => 'Album Case Study 01 - Daniel Caesar',
            ],
            [
                'sku' => 'SKU-PARTY-NEXT-DOOR-TWO',
                'name' => 'Party Next Door Two',
                'brand' => 'PartyNextDoor',
                'description' => 'Album Party Next Door Two',
            ],
            [
                'sku' => 'SKU-MORE-LIFE-DR',
                'name' => 'More Life Drake',
                'brand' => 'Drake',
                'description' => 'Album More Life - Drake',
            ],
            [
                'sku' => 'SKU-HEROES-VILLAINS',
                'name' => 'Heroes Villains Metro Boomin',
                'brand' => 'Metro Boomin',
                'description' => 'Album Heroes & Villains - Metro Boomin',
            ],
            [
                'sku' => 'SKU-FUTURE',
                'name' => 'Future',
                'brand' => 'Future',
                'description' => 'Album Future',
            ],
            [
                'sku' => 'SKU-GKMC',
                'name' => 'Good Kid MAAD City Kendrick Lamar',
                'brand' => 'Kendrick Lamar',
                'description' => 'Album Good Kid, M.A.A.D. City',
            ],
            [
                'sku' => 'SKU-DAMN',
                'name' => 'DAMN Kendrick Lamar',
                'brand' => 'Kendrick Lamar',
                'description' => 'Album DAMN - Kendrick Lamar',
            ],
            [
                'sku' => 'SKU-ASTROWORLD',
                'name' => 'Astroworld Travis Scott',
                'brand' => 'Travis Scott',
                'description' => 'Album ASTROWORLD - Travis Scott',
            ],
            [
                'sku' => 'SKU-AMERICAN-DREAM',
                'name' => 'American Dream 21 Savage',
                'brand' => '21 Savage',
                'description' => 'Album American Dream - 21 Savage',
            ],
            [
                'sku' => 'SKU-WE-STILL-DONT-TRUST-YOU',
                'name' => "We Still Don't Trust You Metro Boomin Future",
                'brand' => 'Metro Boomin',
                'description' => "Album We Still Don't Trust You - Metro Boomin Future",
            ],
            [
                'sku' => 'SKU-HOUSE-OF-BALLOONS',
                'name' => 'House of Ballons The Weeknd',
                'brand' => 'The Weeknd',
                'description' => 'Album House of Ballons - The Weeknd',
            ],
            [
                'sku' => 'SKU-WASTELAND',
                'name' => 'Wasteland Brent Faiyaz',
                'brand' => 'Brent Faiyaz',
                'description' => 'Album Wasteland - Brent Faiyaz',
            ],
        ];

        $counter = 1;
        foreach ($products as $product) {
            // gunakan DB::table supaya tidak tergantung fillable/model
            DB::table('products')->updateOrInsert(
                ['sku' => $product['sku']],
                [
                    // Karena kolom id pada migration adalah UUID, kita tidak bisa benar-benar memakai angka 1..n.
                    // Jadi kita buat UUID yang konsisten berdasarkan urutan.
                    'id' => (string) Str::uuid(),

                    'name' => $product['name'],
                    'brand' => $product['brand'],
                    'description' => $product['description'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            $counter++;
        }

    }
}

