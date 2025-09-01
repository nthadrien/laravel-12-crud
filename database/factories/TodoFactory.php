<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\project;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\todo>
 */
class TodoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "name"=>fake() -> name(),
            "description"=> fake() -> realText(200),
            "is_completed"=> false,
            "dateline"=> now(),
            'priority_level'=> fake() -> numberBetween(0,5),
            "project_id"=> project::inRandomOrder()->first()->id,
        ];
    }
}
