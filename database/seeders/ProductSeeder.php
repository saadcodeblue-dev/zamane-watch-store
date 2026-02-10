<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'id' => 'horologue-01-tourbillon',
                'brand' => 'ZAMANÉ Heritage',
                'model' => 'Tourbillon Squelette',
                'price' => 184000,
                'image' => 'https://images.unsplash.com/photo-1614164185128-e4ec99c436d7?q=80&w=2000&auto=format&fit=crop',
                'category' => 'Masterpieces',
                'movement' => 'Mechanical',
                'description' => 'A hand-wound flying tourbillon with a skeletonized movement and sapphire bridges.',
                'specs' => json_encode(['caseSize' => '42mm', 'bezel' => 'Polished Platinum', 'strap' => 'Hand-Stitched Silk Alligator', 'waterResistance' => '30m']),
                'rating' => 5,
                'reviewsCount' => 15,
                'offer_label' => 'Masterpiece',
                'gallery' => json_encode(['https://images.unsplash.com/photo-1614164185128-e4ec99c436d7?q=80&w=2000&auto=format&fit=crop']),
                'features' => json_encode(['Hand-wound flying tourbillon', 'Skeletonized movement', 'Sapphire bridges'])
            ],
            [
                'id' => 'ap-royal-oak',
                'brand' => 'Audemars Piguet',
                'model' => 'Royal Oak Selfwinding',
                'price' => 54200,
                'image' => 'https://images.unsplash.com/photo-1612817159949-195b6eb9e31a?q=80&w=2000&auto=format&fit=crop',
                'category' => 'Masterpieces',
                'movement' => 'Automatic',
                'description' => '41mm, Rose Gold Case with the signature octagonal bezel and "Grande Tapisserie" dial.',
                'specs' => json_encode(['caseSize' => '41mm', 'bezel' => 'Rose Gold Octagon', 'strap' => 'Rose Gold Bracelet', 'waterResistance' => '50m']),
                'rating' => 5,
                'reviewsCount' => 48,
                'offer_label' => 'Iconic Design',
                'gallery' => json_encode(['https://images.unsplash.com/photo-1612817159949-195b6eb9e31a?q=80&w=2000&auto=format&fit=crop']),
                'features' => json_encode(['Rose Gold Case', 'Grande Tapisserie dial', 'Octagonal bezel'])
            ],
            [
                'id' => 'patek-5712',
                'brand' => 'Patek Philippe',
                'model' => 'Nautilus 5712/1A',
                'price' => 118500,
                'image' => 'https://images.unsplash.com/photo-1523170335258-f5ed11844a49?q=80&w=2000&auto=format&fit=crop',
                'category' => 'Heritage',
                'movement' => 'Mechanical',
                'description' => 'Moon Phases & Power Reserve display with high-end steel finishing. An icon of luxury sports watches.',
                'specs' => json_encode(['caseSize' => '40mm', 'bezel' => 'Polished Steel', 'strap' => 'Steel Link', 'waterResistance' => '60m']),
                'rating' => 5,
                'reviewsCount' => 32,
                'offer_label' => 'Rare Nautilus',
                'gallery' => json_encode(['https://images.unsplash.com/photo-1523170335258-f5ed11844a49?q=80&w=2000&auto=format&fit=crop']),
                'features' => json_encode(['Moon Phases', 'Power Reserve display', 'Steel finishing'])
            ],
            [
                'id' => 'rolex-daytona',
                'brand' => 'Rolex',
                'model' => 'Cosmograph Daytona',
                'price' => 34500,
                'image' => 'https://images.unsplash.com/photo-1547996160-81dfa63595aa?q=80&w=2000&auto=format&fit=crop',
                'category' => 'Professional',
                'movement' => 'Automatic',
                'description' => 'Cerachrom Bezel with Oysterflex strap for the ultimate racing watch. Engineered for precision and endurance.',
                'specs' => json_encode(['caseSize' => '40mm', 'bezel' => 'Ceramic Tachymeter', 'strap' => 'Oysterflex Rubber', 'waterResistance' => '100m']),
                'rating' => 4.5,
                'reviewsCount' => 95,
                'offer_label' => 'Racing Legend',
                'gallery' => json_encode(['https://images.unsplash.com/photo-1547996160-81dfa63595aa?q=80&w=2000&auto=format&fit=crop']),
                'features' => json_encode(['Cerachrom Bezel', 'Oysterflex strap', 'Tachymeter scale'])
            ],
            [
                'id' => 'cartier-santos',
                'brand' => 'Cartier',
                'model' => 'Santos de Cartier',
                'price' => 7800,
                'image' => 'https://images.unsplash.com/photo-1524805444758-089113d48a6d?q=80&w=2000&auto=format&fit=crop',
                'category' => 'Heritage',
                'movement' => 'Automatic',
                'description' => 'The first modern pilot watch, featuring the iconic square case and exposed screws.',
                'specs' => json_encode(['caseSize' => '39.8mm', 'bezel' => 'Polished Steel', 'strap' => 'SmartLink Steel', 'waterResistance' => '100m']),
                'rating' => 4.8,
                'reviewsCount' => 156,
                'offer_label' => 'Pilot Heritage',
                'gallery' => json_encode(['https://images.unsplash.com/photo-1524805444758-089113d48a6d?q=80&w=2000&auto=format&fit=crop']),
                'features' => json_encode(['Square case', 'Exposed screws', 'SmartLink system'])
            ],
            [
                'id' => 'omega-speedmaster',
                'brand' => 'Omega',
                'model' => 'Speedmaster Moonwatch',
                'price' => 6400,
                'image' => 'https://images.unsplash.com/photo-1622434641406-a158123450f9?q=80&w=2000&auto=format&fit=crop',
                'category' => 'Professional',
                'movement' => 'Manual',
                'description' => 'The first watch on the Moon. Tested by NASA for all manned space missions.',
                'specs' => json_encode(['caseSize' => '42mm', 'bezel' => 'Aluminum Tachymeter', 'strap' => 'Nylon Fabric', 'waterResistance' => '50m']),
                'rating' => 4.9,
                'reviewsCount' => 210,
                'offer_label' => 'Moon Watch',
                'gallery' => json_encode(['https://images.unsplash.com/photo-1622434641406-a158123450f9?q=80&w=2000&auto=format&fit=crop']),
                'features' => json_encode(['First watch on the Moon', 'NASA tested', 'Chronograph function'])
            ]
        ];

        foreach ($products as $product) {
            DB::table('products')->updateOrInsert(['id' => $product['id']], $product);
        }
    }
}
