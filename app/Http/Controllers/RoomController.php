<?php

namespace App\Http\Controllers;

class RoomController extends Controller
{
    /**
     * Room categories + sample rooms.
     *
     * This is placeholder data so the page works out of the box.
     * Once you have a Room / RoomType model + migrations, replace the
     * body of this method with something like:
     *
     *   RoomType::withCount(['rooms as available' => fn ($q) => $q->where('status', 'available')])->get();
     *
     * and adjust rooms.index / rooms.show accordingly.
     */
    protected function categories(): array
    {
        return [
            'standard' => [
                'label' => 'Standard',
                'rooms' => [
                    [
                        'name' => 'Standard Garden Room',
                        'type' => 'Standard Room',
                        'description' => 'Cozy and comfortable, overlooking the garden courtyard. Queen bed, air-conditioning, free Wi-Fi.',
                        'price' => 3500,
                        'available' => 6,
                        'room_number' => '101',
                        'floor' => 1,
                        'capacity' => 2,
                        'beds' => 1,
                        'wifi' => true,
                        'ac' => true,
                        'image' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=900&q=80',
                    ],
                    [
                        'name' => 'Standard Twin Room',
                        'type' => 'Standard Room',
                        'description' => 'Two single beds, perfect for friends or colleagues travelling together.',
                        'price' => 3800,
                        'available' => 4,
                        'room_number' => '102',
                        'floor' => 1,
                        'capacity' => 2,
                        'beds' => 2,
                        'wifi' => true,
                        'ac' => true,
                        'image' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=900&q=80',
                    ],
                ],
            ],
            'deluxe' => [
                'label' => 'Deluxe',
                'rooms' => [
                    [
                        'name' => 'Deluxe Bay View',
                        'type' => 'Deluxe Room',
                        'description' => 'Floor-to-ceiling windows facing the bay, king bed, and a private balcony.',
                        'price' => 6500,
                        'available' => 3,
                        'room_number' => '103',
                        'floor' => 1,
                        'capacity' => 2,
                        'beds' => 1,
                        'wifi' => true,
                        'ac' => true,
                        'image' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=900&q=80',
                    ],
                    [
                        'name' => 'Deluxe Family Room',
                        'type' => 'Deluxe Room',
                        'description' => 'Spacious layout with a king bed plus a sofa bed, ideal for families.',
                        'price' => 7200,
                        'available' => 2,
                        'room_number' => '104',
                        'floor' => 1,
                        'capacity' => 4,
                        'beds' => 2,
                        'wifi' => true,
                        'ac' => true,
                        'image' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=900&q=80',
                    ],
                ],
            ],
            'suite' => [
                'label' => 'Suite',
                'rooms' => [
                    [
                        'name' => 'Executive Suite',
                        'type' => 'Suite Room',
                        'description' => 'Separate living area, deep soaking tub, and complimentary evening canapés.',
                        'price' => 12800,
                        'available' => 1,
                        'room_number' => '201',
                        'floor' => 2,
                        'capacity' => 3,
                        'beds' => 1,
                        'wifi' => true,
                        'ac' => true,
                        'image' => 'https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=900&q=80',
                    ],
                ],
            ],
            'presidential' => [
                'label' => 'Presidential',
                'rooms' => [
                    [
                        'name' => 'Presidential Suite',
                        'type' => 'Presidential Room',
                        'description' => 'The full Subo Hotel experience — private butler, rooftop terrace, and panoramic bay views.',
                        'price' => 42000,
                        'available' => 1,
                        'room_number' => '301',
                        'floor' => 3,
                        'capacity' => 4,
                        'beds' => 1,
                        'wifi' => true,
                        'ac' => true,
                        'image' => 'https://images.unsplash.com/photo-1591088398332-8a7791972843?auto=format&fit=crop&w=900&q=80',
                    ],
                ],
            ],
        ];
    }

    public function index()
    {
        return $this->show('standard');
    }

    public function show(string $category)
    {
        $categories = $this->categories();

        abort_unless(isset($categories[$category]), 404);

        return view('rooms.index', [
            'categoryLinks' => collect($categories)->map(fn ($c) => $c['label'])->toArray(),
            'activeCategory' => $category,
            'activeLabel' => $categories[$category]['label'],
            'rooms' => $categories[$category]['rooms'],
        ]);
    }
}
