<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Seeds a fixed, realistic set of categories for the Subo Hotel
     * add-on product catalog, then tops it up with a few random ones
     * via the factory so the CRUD/listing screens have extra data to
     * page through.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Room Amenities',
                'description' => 'Extra in-room comforts guests can add to their stay, from pillows to mini-bar restocks.',
            ],
            [
                'name' => 'Dining & Beverages',
                'description' => 'À la carte food and drink packages available for delivery to the room or poolside.',
            ],
            [
                'name' => 'Spa & Wellness',
                'description' => 'Massage, sauna, and wellness treatments bookable as add-ons to any reservation.',
            ],
            [
                'name' => 'Transport Services',
                'description' => 'Airport transfers, car rentals, and city tour packages arranged through the front desk.',
            ],
            [
                'name' => 'Business & Events',
                'description' => 'Meeting rooms, conference equipment, and event packages for corporate guests.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                [
                    'slug' => Category::uniqueSlug($category['name']),
                    'description' => $category['description'],
                    'is_active' => true,
                ]
            );
        }

        // A few extra random categories so pagination/filtering has more to show.
        Category::factory()->count(3)->create();
    }
}
