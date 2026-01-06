<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;


class CategoriesSeeder extends Seeder
{
    
    public function run(): void
    {
         $categories = [
            'Sleep Training Tips',
            'Newborn Care',
            'Breastfeeding Nutrition',
            'Parenting Advice',
        ];

        foreach ($categories as $name) {
            Category::firstOrCreate([
                'name' => $name,
                'slug' => Str::slug($name),
            ]);
        }       
    }
}
