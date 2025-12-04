<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AdScriptTask>
 */
class AdScriptTaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reference_script' => $this->faker->paragraph,
            'outcome_description' => $this->faker->sentence,
            'new_script' => null,
            'analysis' => null,
            'status' => 'pending',
        ];
    }
}
