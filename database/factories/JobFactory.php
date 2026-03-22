<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Employer;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Job>
 */
class JobFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employer_id' =>Employer::factory(),
            'title' => $this->faker->jobTitle(),
            'salary' => $this->faker->numberBetween(40000, 120000),
            'description' => $this->faker->paragraphs(4, true),
            'location' => $this->faker->city(),
            'schedule' => $this->faker->randomElement(['Full Time', 'Part Time']),
            'url' => $this->faker->url(),
            'category' => $this->faker->randomElement([
                'Web Development', 
                'Graphic Development', 
                'Embedded', 
                'Management', 
                'AI/ML', 
                'DevOps', 
                'Other']),
            'featured' => $this->faker->boolean(20), // 20% chance of being featured
        ];
    }
}
