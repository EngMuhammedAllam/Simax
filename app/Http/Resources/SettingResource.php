<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return  [
            "id" => $this->id,
            "email" => $this->email,
            "phone" => $this->phone,
            "address" => $this->address,
            "logo" => $this->logo,
            "openWeekly" => $this->openWeekly,
            "openHourly" => $this->openHourly  ,
            "facebook_link" => $this->facebook_link  ,
            "twitter_link" => $this->twitter_link  ,
            "whatsapp_link" => $this->whatsapp_link  ,
            "pinterest_link" => $this->pinterest_link  ,
            "description" => $this->description  ,
            "cron_time" => $this->cron_time  ,
            "blog_title" => $this->blog_title  ,
            "category_title" => $this->category_title  ,
            "product_title" => $this->product_title  ,
            "service_title" => $this->service_title  ,
            "feed_back_title" => $this->feed_back_title  ,
            "material" => $this->material  ,
            "team_title" => $this->team_title   ,
            "gallery_title"  => $this->gallery_title  ,
            "contact_us_title"  => $this->contact_us_title  ,
             "footer_image"  => $this->footer_image  ,
            "footer_explore"  => $this->footer_explore  ,
            "footer_contact_us"  => $this->footer_contact_us  ,
            "footer_description"  => $this->footer_description  ,
            "service_image"  => $this->when($this->service_image != null , asset('storage/services/images/'.$this->service_image)),
            "banar_title" => $this->banar_title,
            "banar_image" => $this->when($this->banar_image != null , asset('storage/home/'.$this->banar_image)),


            ];
    }
}
