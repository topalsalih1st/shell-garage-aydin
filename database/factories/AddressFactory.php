<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Address>
 */
class AddressFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'user_id' => 2,
            'city' =>$this->faker->city,
            'district' =>$this->faker->city,
            'zipcode' =>$this->faker->randomDigitNotZero(),
            'addresss' =>$this->faker->address,
            'is_default' =>$this->faker->boolean   
        ];
    }
}
