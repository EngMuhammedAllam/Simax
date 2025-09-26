<?php

namespace Database\Seeders;

use App\Models\AboutAs;
use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UpdateSettingDBSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $setting = Setting::first();
        $setting->update(['description' => 'تأسست شركة "جلوبل جات جينيراشن" عام 2023 كشركة رائدة في مجال صناعة منتجات العناية الشخصية عالية الجودة. تتخصص الشركة في إنتاج وتسويق مجموعة متنوعة من منتجات العناية بالجسم والبشرة التي تلبي احتياجات وتطلعات العملاء. من بين منتجاتنا الرائعة تأتي "فيشر إيفكت"، وهو مزيل للعرق فعّال وموثوق يوفر حماية مطولة ضد رائحة ']);

    }
}
