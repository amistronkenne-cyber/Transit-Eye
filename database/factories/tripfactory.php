<?php

namespace Database\Factories;

use App\Models\Agency;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TripFactory extends Factory
{
    public function definition(): array
    {
        $departureAgency = Agency::factory()->create();
        $arrivalAgency = Agency::factory()->create();
        
        return [
            'driver_id' => User::factory()->create(),
            'vehicle_plate' => strtoupper($this->faker->bothify('??-###-??')), // Ex: AB-123-CD
            'departure_agency_id' => $departureAgency->id,
            'arrival_agency_id' => $arrivalAgency->id,
            'status' => $this->faker->randomElement(['scheduled', 'on_road', 'completed']),
        ];
    }
}