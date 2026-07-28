<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Playlist>
 */
class PlaylistFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
    return [
        'judul_lagu' => $this->faker->sentence(3),
        'penyanyi' => $this->faker->name(),
        'genre' => $this->faker->randomElement(['Pop','pop','rock','stence','pop']),
        'rating' => $this->faker->randomElement([1,2,3,4,5]),
        'mood' => $this->faker->randomElement(['sedih','Romantis','Semangat','Melankolisi','ceria']),
    ];
}
}