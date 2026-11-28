<?php

namespace Database\Seeders;

use App\Models\Categories;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $category1 = new Categories([
            'name' => 'Novel',
        ]);
        $category2 = new Categories([
            'name' => 'Fiction',
        ]);
        $category3 = new Categories([
            'name' => 'Education',
        ]);
        $category1->save();
        $category2->save();
        $category3->save();
    }
}
