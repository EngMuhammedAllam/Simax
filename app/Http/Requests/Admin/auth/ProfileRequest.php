<?php

namespace App\Http\Requests\Admin\auth;

use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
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
            "name" =>"required|string|max:200",
            "email" =>"required|email|unique:users,email,".$this->id,
            "password" =>"nullable|string|min:6",
            "password_confirmation" =>"nullable|same:password",
            "facebook_url" => "nullable",
            "twitter_link" => "nullable",
            "whatsapp_number" => "nullable",
            "Pinterest_link" => "nullable",
            "image" => 'required_without:id|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];
    }
}
