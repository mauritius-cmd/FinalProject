<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
        ]);

        // Generate 10 produk dummy pake factory
        \App\Models\Product::factory(10)->create();
    }
}