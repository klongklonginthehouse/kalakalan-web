<?php

namespace Database\Factories;

use App\Models\Listing;
use Illuminate\Database\Eloquent\Factories\Factory;

class ListingFactory extends Factory
{
    protected $model = Listing::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'listing_type' => 'donation',
            'price' => null,
            'category' => $this->faker->randomElement(array_keys(config('kalakalan.categories'))),
            'quantity_value' => $this->faker->randomFloat(2, 0.1, 100),
            'quantity_unit' => $this->faker->randomElement(array_keys(config('kalakalan.units'))),
            'condition' => $this->faker->randomElement(config('kalakalan.conditions')),
            'description' => $this->faker->optional()->paragraph(),
            'location' => $this->faker->address(),
            'contact' => $this->faker->phoneNumber(),
            'status' => 'available',
            'user_id' => \App\Models\User::factory(),
        ];
    }
}
