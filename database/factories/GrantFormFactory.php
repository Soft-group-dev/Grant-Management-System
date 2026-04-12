<?php

namespace Database\Factories;

use App\Models\GrantForm;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GrantForm>
 */
class GrantFormFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
      public function definition(): array
    {
        return [
            'user_id' => 1,    
            'fio' => fake()->name(),
            'gpa' => fake()->randomFloat(2, 2, 4),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->unique()->safeEmail(),
            'faculty' => fake()->randomElement(['IT', 'Economics', 'Math', 'Physics']),
            'direction' => fake()->jobTitle(),
            'course' => fake()->randomElement(['1', '2', '3', '4']),
            'absences' => fake()->numberBetween(0, 20),
            'lang' => fake()->randomElement(['uz', 'ru', 'en']),
            'group' => fake()->bothify('G-##'),
              // Assuming you have a user with ID 1 in your database
            'reg_status' => fake()->randomElement(['pending']),
            'admin_status' => fake()->randomElement(['pending']),

            'grant_score' => fake()->randomFloat(1, 50, 100),

            // filelar uchun fake path
            'language_certificate' => null,
            'activity_file' => null,

                'grant_type' => fake()->randomElement(['0%']),
                'min_score' => fake()->numberBetween(50, 70),
                'max_score' => fake()->numberBetween(71, 100),
        ];
    }
}
