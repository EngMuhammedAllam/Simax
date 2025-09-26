<?php

namespace App\Http\Requests\Admin\Service;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddServiceRequest extends FormRequest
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
            'slug_url' => "required|string|max:255|unique:services,slug_url",
            'new_redirection' =>"nullable|string|max:255|different:slug_url|unique:services,new_redirection",
            "description" => "required|string",
            'Instant_Business_Growth' => 'sometimes|boolean',
            'Easy_Customer_Service' => 'sometimes|boolean',
            'Quality_Cost_Service' => 'sometimes|boolean',
            'day_Quality_Service' => 'sometimes',
            "alt_image" => "required|string|max:200",
            'start_Price' => 'nullable',
            "image" => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            "file" => 'nullable|file|mimes:pdf|max:2048',
            'meta_title' => "required|string|max:50",
            "keyword" => "nullable",
            "meta_description" => "nullable",
            "schema_data" => "nullable|string"
        ];
    }
}
