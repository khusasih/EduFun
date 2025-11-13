<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Writer;
use Faker\Factory as Faker;

class WriterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        
        for($i = 0; $i <= 5; $i++){
            Writer::create([
            'name' => $faker->name,
            'email' => $faker->unique()->safeEmail,
            ]);
        }
    }
}
