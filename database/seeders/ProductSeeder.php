<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Urban Bomber Jacket',
                'slug' => 'urban-bomber-jacket',
                'category' => 'Men',
                'price' => 129000,
                'image' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?q=80&w=1936&auto=format&fit=crop',
                'description' => 'Jaket bomber dengan desain modern untuk gaya kasual.',
            ],
            [
                'name' => 'Classic White Tee',
                'slug' => 'classic-white-tee',
                'category' => 'Men',
                'price' => 35000,
                'image' => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?q=80&w=1964&auto=format&fit=crop',
                'description' => 'Kaos putih polos bahan katun premium.',
            ],
            [
                'name' => 'Oxford Button Down',
                'slug' => 'oxford-button-down',
                'category' => 'Men',
                'price' => 89000,
                'image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?q=80&w=1888&auto=format&fit=crop',
                'description' => 'Kemeja Oxford klasik cocok untuk kerja dan santai.',
            ],
            [
                'name' => 'Summer Breeze Dress',
                'slug' => 'summer-breeze-dress',
                'category' => 'Women',
                'price' => 145000,
                'image' => 'https://images.unsplash.com/photo-1620799140408-ed5341cd2431?q=80&w=2072&auto=format&fit=crop',
                'description' => 'Gaun musim panas yang ringan dan nyaman.',
            ],
            [
                'name' => 'Elegant Silk Scarf',
                'slug' => 'elegant-silk-scarf',
                'category' => 'Accessories',
                'price' => 45000,
                'image' => 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?q=80&w=1935&auto=format&fit=crop',
                'description' => 'Syal sutra elegan dengan motif minimalis.',
            ],
            [
                'name' => 'Leather Weekend Bag',
                'slug' => 'leather-weekend-bag',
                'category' => 'Accessories',
                'price' => 299000,
                'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?q=80&w=1974&auto=format&fit=crop',
                'description' => 'Tas kulit premium untuk perjalanan akhir pekan.',
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
