<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AboutResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            "user_id" => $this->user_id,
            "description" => $this->description,
            "first_image" => $this->when($this->first_image != null , asset('storage/about/'.$this->first_image)),
            "second_image" => $this->when($this->second_image != null , asset('storage/about/'.$this->second_image)),
            "deleted_at" => $this->deleted_at,
            "created_at" => $this->created_at,
            "updated_at" => $this->updated_at,
            "title" => $this->title,
            "alt_first" => $this->alt_first,
            "alt_second" => $this->alt_second,
            "main_header" => $this->main_header
        ];
    }
}
