<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition()
    {
        return [
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph(3),
            'date' => $this->faker->dateTimeBetween('now', '+3 months'),
            'time' => $this->faker->time('H:i'),
            'venue' => $this->faker->company . ' ' . $this->faker->randomElement(['Hall', 'Center', 'Stadium', 'Theater']),
            'price' => $this->faker->numberBetween(50000, 500000),
            'available_tickets' => $this->faker->numberBetween(0, 1000),
            'status' => $this->faker->randomElement(['draft', 'published', 'cancelled']),
            'category_id' => Category::factory(),
            'created_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ];
    }
}