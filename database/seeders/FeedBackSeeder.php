<?php

namespace Database\Seeders;

use App\Models\FeedBack;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FeedBackSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        FeedBack::insert([
            [
                "name" => "علاء عصام محمد",
                "message" => "منتجات الشركة للعناية الشخصية تجعل حياتي أكثر راحة وثقة. استخدمت مزيل العرق ووجدته فعالاً وطويل المفعول، يحافظ على جفاف البشرة ويمنحني شعورًا منعشًا طوال اليوم ",
                "rate" => 4,
                "status" => true,
                "created_at" => now()
            ],
            [
                "name" => "محمد السيد اسماعيل",
                "message" => "أنا سعيدة جدًا بنتائج استخدام منتجات العناية بالبشرة من الشركة. كريم الوجه يترك بشرتي ناعمة ومشرقة، والصابون الطبيعي ينظف بعمق دون أن يسبب جفافًا.",
                "rate" => 5,
                "status" => true,
                "created_at" => now(),
            ],
            [
                "name" => "محمد جمعه عبدالله",
                "message" => "لا يمكنني التخلي عن منتجات الشركة للعناية بالشعر. بفضل الشامبو والبلسم، أصبح شعري أقوى وأكثر لمعانًا، والزيوت الطبيعية تغذي فروة الرأس بعمق.",
                "rate" => 5,
                "status" => true,
                "created_at" => now()
            ],
        ]);
    }
}
