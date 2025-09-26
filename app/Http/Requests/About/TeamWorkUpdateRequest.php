<?php

namespace App\Http\Requests\About;

use Illuminate\Foundation\Http\FormRequest;

class TeamWorkUpdateRequest extends FormRequest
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
                "name"  => "required|string",
                "email" =>"required|email|unique:users,email,".$this->id,
                "password" =>"nullable|string|min:6",
                "password_confirmation" =>"nullable|same:password",
                "facebook_url" => "nullable|url",
                "twitter_link" => "nullable|url",
                "whatsapp_number" => "nullable",
                "Pinterest_link" => "nullable|url",
                "image" => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }
}
