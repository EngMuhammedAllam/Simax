<?php

namespace Database\Seeders;

use App\Models\HomeCover;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class HomeLandDBSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('home_covers')->truncate();
        Schema::enableForeignKeyConstraints();
        HomeCover::create([
            "image"=> "176253636.jpg",
            'first_title' => ' شركة رائدة في مجال العناية الشخصية الجوده هى الأهم',
            "sm_text" => "تفخر بتقديم منتجات عالية الجودة لجميع احتياجاتكم اليومية",
            "mobile" => '0423371113'
        ]);
    }
}
