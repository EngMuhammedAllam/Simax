<?php

namespace Database\Seeders;

use App\Models\Catergory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Catergory::create(
            [
                'name' => 'منتجات الرجال',
                'image' => 'men.jpg',
                'description' => 'منتجات الرجال',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        );

        Catergory::create(
            [
                'name' => 'منتجات النساء',
                'image' => 'women.jpg',
                'description' => 'منتجات النساء',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
