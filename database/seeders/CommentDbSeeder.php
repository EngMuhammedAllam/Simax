<?php

namespace Database\Seeders;

use App\Models\Comment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommentDbSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Comment::insert([
            [
                'blog_id' => 1,
                "name" => "Mohamed Khaled",
                "message" => "This article encapsulates the essence of the topic brilliantly! ",
                "email" => "test@test.com",
                'created_at' => now()

            ],
            [
                'blog_id' => 1,
                "name" => "Ali sayed",
                "message" => "This article encapsulates the essence of the topic brilliantly! ",
                "email" => "test@test.com",
                'created_at' => now()
            ],
            [
                'blog_id' => 1,
                "name" => "Zaeen Ahmed",
                "message" => "I found the article intriguing ",
                "email" => "test@test.com",
                'created_at' => now()
            ],
            [
                'blog_id' => 2,
                "name" => "Mohamed Khaled",
                "message" => "This article encapsulates the essence of the topic brilliantly! ",
                "email" => "test@test.com",
                'created_at' => now()
            ],
            [
                'blog_id' => 2,
                "name" => "Ali sayed",
                "message" => "This article encapsulates the essence of the topic brilliantly! ",
                "email" => "test@test.com",
                'created_at' => now()
            ],
            [
                'blog_id' => 2,
                "name" => "Zaeen Ahmed",
                "message" => "I found the article intriguing ",
                "email" => "test@test.com",
                'created_at' => now()
            ],
            [
                'blog_id' => 3,
                "name" => "Mohamed Khaled",
                "message" => "This article encapsulates the essence of the topic brilliantly! ",
                "email" => "test@test.com",
                'created_at' => now()
            ],
            [
                'blog_id' => 3,
                "name" => "Ali sayed",
                "message" => "This article encapsulates the essence of the topic brilliantly! ",
                "email" => "test@test.com",
                'created_at' => now()
            ],
            [
                'blog_id' => 3,
                "name" => "Zaeen Ahmed",
                "message" => "I found the article intriguing ",
                "email" => "test@test.com",
                'created_at' => now()
            ],
            [
                'blog_id' => 4,
                "name" => "Mohamed Khaled",
                "message" => "This article encapsulates the essence of the topic brilliantly! ",
                "email" => "test@test.com",
                'created_at' => now()
            ],
            [
                'blog_id' => 4,
                "name" => "Ali sayed",
                "message" => "This article encapsulates the essence of the topic brilliantly! ",
                "email" => "test@test.com",
                'created_at' => now()
            ],
            [
                'blog_id' => 4,
                "name" => "Zaeen Ahmed",
                "message" => "I found the article intriguing ",
                "email" => "test@test.com",
                'created_at' => now()
            ],



        ]);
    }
}
