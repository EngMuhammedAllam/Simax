<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlogDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "banar_title" => $this->banar_title,
            "banar_image" => $this->when($this->banar_image, asset('storage/blog/'.$this->banar_image)),
            "banar_text" => $this->banar_text,
            "created_at" => $this->created_at,
            "updated_at" => $this->updated_at
        ];
    }
}
