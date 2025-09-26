<?php

namespace Database\Seeders;

use App\Models\BlogDetail;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlogDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BlogDetail::insert([
            "banar_title" => "عرض جميع المدونات",
            "banar_image" => "176253636.jpg",
//            "banar_text" => "هذا النص هو مثال لنص يمكن ان يستبدل في نفس المساحة، لقد تم توليد هذا النص من مولد النص العربى",
        ]);
    }
}
