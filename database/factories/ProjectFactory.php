<?php

namespace Database\Factories;


use Illuminate\Database\Eloquent\Factories\Factory;



class ProjectFactory extends Factory
{


    public function definition(): array
    {


        return [

            'name' => $this->faker->sentence(3),


            'description' => $this->faker->paragraph(),


            'status' => $this->faker->randomElement([

                'planning',
                'active',
                'completed'

            ]),


            'priority' => $this->faker->randomElement([

                'low',
                'medium',
                'high'

            ]),


            'start_date' => now(),

            'end_date' => now()->addDays(30),


        ];


    }


}