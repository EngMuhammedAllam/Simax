<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlogResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id ?? null,
            'title' => $this->title ?? null,
            'image' => $this->when($this->image != null , asset('storage/blog/'.$this->image)),
            "short_content" => $this->short_content ?? null,
            'content' => $this->content ?? null,
            "user_id" => $this->user_id,
            "slug_url" => $this->slug_url,
            "new_redirection" => $this->new_redirection,
            "alt_image" => $this->alt_image,
            "banar_title" => $this->banar_title,
            "banar_image" => $this->when($this->banar_image != null , asset('storage/blog/'.$this->banar_image)),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
        ];
    }
}
