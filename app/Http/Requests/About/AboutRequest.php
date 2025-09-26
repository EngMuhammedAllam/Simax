<?php

namespace App\Http\Requests\About;

use Illuminate\Foundation\Http\FormRequest;

class AboutRequest extends FormRequest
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
            "description" => "required|string",
            "alt_first" => "required|string",
            "alt_second" => "required|string",
            "first_image" => 'required_without:id|image|mimes:jpeg,png,jpg,gif|max:2048',
            "second_image" => 'required_without:id|image|mimes:jpeg,png,jpg,gif|max:2048',
            "title" => "required|string"
        ];
    }
}
