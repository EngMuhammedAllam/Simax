<?php

namespace Database\Seeders;

use App\Models\AboutAs;
use App\Models\Partner;
use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MainTitleDBSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $title = Setting::first();
        $title->update([
            'feed_back_title' => '<h2 data-sider-select-id="c817eb35-1f8e-4c1f-9b4e-8d1ad22190ad"><strong data-sider-select-id="7b5086bc-ed99-4b3f-95aa-049f1a8d2a1a">اراء العملاء</strong></h2><p>تفخر بتقديم منتجات عالية الجودة لجميع احتياجاتكم اليومية هذه المنتجات صنعت من خامات محليه</p>' ,
            'blog_title' => '<h2><strong data-sider-select-id="2c868a15-99a8-4917-95bc-6b7df0802828">أحدث الأخبار والمقالات</strong></h2><p>تفخر بتقديم منتجات عالية الجودة لجميع احتياجاتكم اليومية هذه المنتجات صنعت من خامات محليه</p><p><br></p>' ,
            'product_title' => '<h2 data-sider-select-id="4614e71f-86ac-4d46-ad89-ac59e89c3cf5"><strong data-sider-select-id="15a45485-cf64-4356-9bcd-776283d556c5">عرض جميع المنتجات</strong></h2><p>تفخر بتقديم منتجات عالية الجودة لجميع احتياجاتكم اليومية هذه المنتجات صنعت من خامات محليه</p>',
            'category_title' => '<h2 data-sider-select-id="03eb0cd7-f756-4452-abfb-c728341376a0"><strong data-sider-select-id="02e0fec7-68a8-4b85-a056-ec99be54a18e">عرض جميع الاقسام</strong></h2><p>المنتجات الرئيسيه لدينا</p>',
            'contact_us_title' => '<h2 data-sider-select-id="7ed960cf-3522-4d1f-aba8-ef20275db391">المقر الرئيسي</h2>',
            'footer_explore' => '<h1><strong style="color: rgb(0, 71, 178);">Explore</strong></h1><p><br></p>',
            'footer_contact_us' => '<h1><strong style="color: rgb(0, 71, 178);">Contact Us</strong></h1><h1><br></h1>',
            'footer_description' =>'<p><br></p><p>With over 15 years of expertise,</p><p>we specialize in delivering swift and effective structural </p><p>repairs that enhance the foundational stability<span class="ql-cursor"></span></p>',
        ]);

    }
}
