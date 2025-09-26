<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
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
            'name' => $this->name ?? null,
            'price' => $this->price ?? null,
            'image' => $this->when($this->image != null , asset('storage/category/'.$this->image)),
            'description' => $this->description ?? null,
            "banar_image" => $this->when( $this->banar_image != null , asset('storage/product/'.$this->banar_image)),
            "banar_title" => $this->banar_title ?? null,
            "category" => $this->category ,
        ];
    }
}
