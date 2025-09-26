<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminDBSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::insert([
            [
                "name" => "Ayman El rifai ",
                "email" => "admin@admin.com",
                "password" => bcrypt('12345678'),
                "email_verified_at"  => Carbon::now(),
                "image"  => "feed-back-1.jpg",
                "facebook_link"  => "",
                "twitter_link"  => "",
                "whatsapp_link"  => "0423371113",
                "pinterest_link"  => "",
                'created_at' => now()
            ],
            [
                "name" => "Mohamed Ali",
                "email" => "user@user.com",
                "password" => bcrypt('12345678'),
                "email_verified_at"  => Carbon::now(),
                "image"  => "feed-back-3.jpg",
                "facebook_link"  => "",
                "twitter_link"  => "",
                "whatsapp_link"  => "",
                "pinterest_link"  => "",
                'created_at' => now()
            ],
            [
                "name" => "Salem Ahmed",
                "email" => "user2@user.com",
                "password" => bcrypt('12345678'),
                "email_verified_at"  => Carbon::now(),
                "image"  => "feedback-2.jpg",
                "facebook_link"  => "",
                "twitter_link"  => "",
                "whatsapp_link"  => "",
                "pinterest_link"  => "",
                'created_at' => now()
            ],

        ]);
    }


}
