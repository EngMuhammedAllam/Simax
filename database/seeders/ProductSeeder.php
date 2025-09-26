<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::insert([
            [
                'name' => 'Simax(men Deodorant)',
                // 'image' => 'men.jpg',
                'price' => 100,
                'category_id' => 1
            ],
            [
                'name' => 'Simax(Wommen Deodorant)',
                // 'image' => 'women.jpg',
                'price' => 100,
                'category_id' => 2
            ],
            [
                'name' => 'Simax(men Deodorant)',
                // 'image' => 'men.jpg',
                'price' => 100,
                'category_id' => 1
            ],
            [
                'name' => 'Simax(Wommen Deodorant)',
                // 'image' => 'women.jpg',
                'price' => 100,
                'category_id' => 2
            ],            [
                'name' => 'Simax(men Deodorant)',
                // 'image' => 'men.jpg',
                'price' => 100,
                'category_id' => 1
            ],            [
                'name' => 'Simax(Wommen Deodorant)',
                // 'image' => 'women.jpg',
                'price' => 100,
                'category_id' => 2
            ],
            [
                'name' => 'Simax(men Deodorant)',
                // 'image' => 'men.jpg',
                'price' => 100,
                'category_id' => 1
            ],
            [
                'name' => 'Simax(Wommen Deodorant)',
                // 'image' => 'women.jpg',
                'price' => 100,
                'category_id' => 2
            ],
            [
                'name' => 'Simax(men Deodorant)',
                // 'image' => 'men.jpg',
                'price' => 100,
                'category_id' => 1
            ],


        ]);
    }
}
