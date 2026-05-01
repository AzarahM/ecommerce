<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;
use App\Models\Product;

class CountryProductSeeder extends Seeder
{
    public function run(): void
    {
        // 🇯🇵 Japan
        $japan = Country::create([
            'name' => 'Japan',
            'slug' => 'japan',
            'description' => 'Traditional and modern Japanese culture',
            'image' => 'japan.jpg',
            'theme_color' => '#ff4d4d'
        ]);

        Product::create([
            'country_id' => $japan->id,
            'name' => 'Kimono',
            'category' => 'Clothing',
            'price' => 120.00,
            'description' => 'Traditional Japanese garment',
            'cultural_story' => 'Worn during festivals and ceremonies',
            'image' => 'kimono.jpg'
        ]);

        Product::create([
            'country_id' => $japan->id,
            'name' => 'Sushi Set',
            'category' => 'Food',
            'price' => 25.00,
            'description' => 'Authentic sushi experience',
            'cultural_story' => 'Popular Japanese cuisine worldwide',
            'image' => 'sushi.jpg'
        ]);

        // 🇰🇷 Korea
        $korea = Country::create([
            'name' => 'Korea',
            'slug' => 'korea',
            'description' => 'Korean fashion and beauty',
            'image' => 'korea.jpg',
            'theme_color' => '#4da6ff'
        ]);

        Product::create([
            'country_id' => $korea->id,
            'name' => 'Hanbok',
            'category' => 'Clothing',
            'price' => 100.00,
            'description' => 'Traditional Korean outfit',
            'cultural_story' => 'Worn during celebrations',
            'image' => 'hanbok.jpg'
        ]);

        Product::create([
            'country_id' => $korea->id,
            'name' => 'K-Beauty Skincare',
            'category' => 'Beauty',
            'price' => 40.00,
            'description' => 'Popular Korean skincare products',
            'cultural_story' => 'Famous for glowing skin routines',
            'image' => 'skincare.jpg'
        ]);

        // 🇹🇹 Trinidad & Tobago
        $tt = Country::create([
            'name' => 'Trinidad & Tobago',
            'slug' => 'trinidad',
            'description' => 'Caribbean culture and lifestyle',
            'image' => 'tt.jpg',
            'theme_color' => '#ffcc00'
        ]);

        Product::create([
            'country_id' => $tt->id,
            'name' => 'Steelpan Drum',
            'category' => 'Music',
            'price' => 150.00,
            'description' => 'National instrument',
            'cultural_story' => 'Originated in Trinidad',
            'image' => 'steelpan.jpg'
        ]);

        Product::create([
            'country_id' => $tt->id,
            'name' => 'Carnival Costume',
            'category' => 'Clothing',
            'price' => 200.00,
            'description' => 'Vibrant carnival wear',
            'cultural_story' => 'Used in Trinidad Carnival',
            'image' => 'carnival.jpg'
        ]);
    }
}
