<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->unique()->randomElement([
            'Apex DC5 Frame',
            'T-Motor F60 Pro V',
            'DJI O3 Air Unit',
            'Walksnail Avatar Goggles X',
            'RadioMaster TX16S MKII',
            'TBS Crossfire Nano RX',
            'Hobbywing XRotor G3',
            'Ethix P3 Watermelon Props',
        ]);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => $this->faker->paragraph(),
            'price' => $this->faker->numberBetween(1000, 50000), // $10.00 to $500.00
            'image_url' => $this->faker->imageUrl(640, 480, 'technology'),
        ];
    }
}
