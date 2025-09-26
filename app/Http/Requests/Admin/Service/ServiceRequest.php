<?php

namespace App\Http\Requests\Admin\Service;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ServiceRequest extends FormRequest
{


    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "name" => "required|string|max:200",
            "title" => "required|string|max:200",
            "description" => "required|string",
            'Instant_Business_Growth' => 'sometimes|boolean',
            'Easy_Customer_Service' => 'sometimes|boolean',
            'Quality_Cost_Service' => 'sometimes|boolean',
            'day_Quality_Service' => 'sometimes',
            'start_Price' => 'nullable',
            "image" => 'required_without:id|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            "file" => 'nullable|file|mimes:pdf|max:2048',
            'slug_url' => "required|string|max:255|unique:services,slug_url,".$this->id,
            'new_redirection' =>"nullable|string|max:255|different:slug_url|unique:services,new_redirection,".$this->id,
            'alt_image' => "required|string|max:200",
        ];
    }
}
