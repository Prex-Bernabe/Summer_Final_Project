<?php

namespace Database\Factories;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactMessage>
 */
class ContactMessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'sales_submission_id' => null,
            'subject' => fake()->randomElement([
                'Cancel Booking',
                'Change Dates',
                'General Inquiry',
                'Other',
            ]),
            'message' => fake()->paragraph(),
            'is_read' => false,
        ];
    }

    /**
     * Mark the message as already read.
     */
    public function read(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_read' => true,
        ]);
    }
}
