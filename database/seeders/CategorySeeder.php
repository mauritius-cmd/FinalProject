<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        Category::create(['nama_kategori' => 'Makanan']);
        Category::create(['nama_kategori' => 'Minuman']);
        Category::create(['nama_kategori' => 'Elektronik']);
        Category::create(['nama_kategori' => 'Pakaian']);
    }
}