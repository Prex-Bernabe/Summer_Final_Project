<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seeds hand-picked products for each named hotel category (so the
     * catalog reads naturally), then fills in random products via the
     * factory across all categories to exercise the Category::products()
     * / Product::category() relationship at scale.
     */
    public function run(): void
    {
        $productsByCategory = [
            'Room Amenities' => [
                ['name' => 'Extra Pillow Set', 'price' => 250, 'stock' => 40],
                ['name' => 'Premium Mini-Bar Restock', 'price' => 1200, 'stock' => 25],
                ['name' => 'Room Fragrance Diffuser', 'price' => 450, 'stock' => 15],
            ],
            'Dining & Beverages' => [
                ['name' => 'In-Room Breakfast Platter', 'price' => 650, 'stock' => 50],
                ['name' => 'Poolside BBQ Package', 'price' => 2200, 'stock' => 10],
                ['name' => 'Wine & Cheese Tasting Set', 'price' => 1800, 'stock' => 12],
            ],
            'Spa & Wellness' => [
                ['name' => '60-Minute Swedish Massage', 'price' => 1500, 'stock' => 20],
                ['name' => 'Couples Sauna Session', 'price' => 2000, 'stock' => 8],
                ['name' => 'Aromatherapy Facial', 'price' => 1300, 'stock' => 18],
            ],
            'Transport Services' => [
                ['name' => 'Airport Pickup (Sedan)', 'price' => 800, 'stock' => 30],
                ['name' => 'Half-Day City Tour', 'price' => 3500, 'stock' => 6],
                ['name' => 'Private Van Rental (8hrs)', 'price' => 4500, 'stock' => 5],
            ],
            'Business & Events' => [
                ['name' => 'Meeting Room Half-Day Rental', 'price' => 5000, 'stock' => 4],
                ['name' => 'Projector & AV Package', 'price' => 1500, 'stock' => 6],
                ['name' => 'Conference Coffee Break Set', 'price' => 900, 'stock' => 20],
            ],
        ];

        foreach ($productsByCategory as $categoryName => $products) {
            $category = Category::where('name', $categoryName)->first();

            if (!$category) {
                continue;
            }

            foreach ($products as $product) {
                Product::updateOrCreate(
                    ['category_id' => $category->id, 'name' => $product['name']],
                    [
                        'slug' => Product::uniqueSlug($product['name']),
                        'description' => "Add {$product['name']} to your Subo Hotel stay.",
                        'price' => $product['price'],
                        'stock' => $product['stock'],
                        'is_active' => true,
                    ]
                );
            }
        }

        // Bulk random products spread across existing categories, to
        // demonstrate the factory + relationship at larger scale.
        Category::all()->each(function (Category $category) {
            Product::factory()
                ->count(3)
                ->create(['category_id' => $category->id]);
        });
    }
}
