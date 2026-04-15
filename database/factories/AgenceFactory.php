<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AgenceFactory extends Factory
{
    public function definition(): array
    {
        $cities = ['Douala', 'Yaoundé', 'Bafoussam', 'Buea', 'Kumba', 'Limbe'];
        $agencies = ['CAMPOST', 'Traveller', 'Socatur', 'FESAFOOT', 'Bata Express', 'Siantou'];
        
        return [
            'name' => $this->faker->randomElement($agencies) . ' ' . $this->faker->randomElement($cities),
            'city' => $this->faker->randomElement($cities),
            'address' => $this->faker->streetAddress(),
            'latitude' => $this->faker->latitude(-2.5, 13.5), // Cameroun
            'longitude' => $this->faker->longitude(8.5, 16.0),  // Cameroun
        ];
    }
}