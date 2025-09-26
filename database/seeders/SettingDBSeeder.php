<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingDBSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::create([
            "email" => "globalgeneration@gmail.com",
            "phone" => "0423371113",
            "address" => "مدينة 6 اكتوبر مدينة الفردوس",
            "openHourly" => " Mon - Sat(8am - 5pm)",
            "facebook_link" => "",
            "twitter_link" => "",
            "whatsapp_link" => "0423371113",
            "pinterest_link" => "",
            "banar_title" => "تواصل معنا",
            "banar_image" => "176253636.jpg",
            "created_at" => now()
        ]);
    }
}
