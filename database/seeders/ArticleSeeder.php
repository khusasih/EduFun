<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Article;
use App\Models\Category;
use App\Models\Writer;
use Faker\Factory as Faker;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        foreach(Category::all() as $category){
            for($i = 0; $i <= 5; $i++){
                Article::create([
                    'title' => $faker->sentence,
                    'content' => $faker->paragraph(5),
                    'date' => $faker->date(),
                    'writer_id' => Writer::inRandomOrder()->first()->id,
                    'category_id' => $category->id,
                ]);
            }
        }
    }
}
