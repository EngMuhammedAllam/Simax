<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Material;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
//        $this->call(AdminDBSeeder::class);
//        $this->call(BlogDBSeeder::class);
//        $this->call(CategorySeeder::class);
//        $this->call(ProductSeeder::class);
//        $this->call(SettingDBSeeder::class);
//        $this->call(FeedBackSeeder::class);
//        $this->call(HomeLandDBSeed::class);
//        $this->call(MetaDBSeed::class);
//        $this->call(UpdateSettingDBSeeder::class);
//        $this->call(MainTitleDBSeed::class);

        $this->call(AdminDBSeeder::class);
        $this->call(BlogDBSeeder::class);
        $this->call(CategorySeeder::class);
        $this->call(ProductSeeder::class);
        $this->call(CommentDbSeeder::class);
        $this->call(SettingDBSeeder::class);
        $this->call(FeedBackSeeder::class);
        $this->call(HomeLandDBSeed::class);
        $this->call(MetaDBSeed::class);
        $this->call(UpdateSettingDBSeeder::class);
        $this->call(MainTitleDBSeed::class);
    }
}
