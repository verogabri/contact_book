<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Business;
use App\Models\Person;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $business_id = Business::pluck('id');
        $person_id = Person::pluck('id');

        $task = [
            //
            'title' => fake()->sentence(),
            'description' => fake()->paragraph()
        ];

        if(fake()->boolean(50)) {
            $task['taskable_id'] = fake()->randomElement($business_id);
            $task['taskable_type'] = 'App\Models\Business';
        } else {
            $task['taskable_id'] = fake()->randomElement($person_id);
            $task['taskable_type'] = 'App\Models\Person'; 
        }

        if(fake()->boolean(20)) {
            $task['status'] = 'completed';
            $task['updated_at'] = fake()->dateTimeThisYear();
            $task['completed_at'] = fake()->dateTimeThisYear();
        } else {
            $task['status'] = 'pending';
            // $task['completed_at'] = null;
        }



        return $task;
    }
}
