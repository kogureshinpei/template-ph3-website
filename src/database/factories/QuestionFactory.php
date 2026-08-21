<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Question>
 */
class QuestionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'image' => null, // 使うなら 'image/sample.jpg' とかでもOK
            'text' => $this->faker->sentence(),
            'supplement' => $this->faker->boolean(30) ? $this->faker->sentence() : null,
            // quiz_id は Seeder 側で紐付けるのでここでは書かない
        ];
    }
}
