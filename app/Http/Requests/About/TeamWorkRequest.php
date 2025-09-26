<?php

namespace App\Http\Requests\About;

use Illuminate\Foundation\Http\FormRequest;

class TeamWorkRequest extends FormRequest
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
                "password" =>"required_without:id|string|min:6",
                "password_confirmation" =>"required_without:id|same:password",
                "facebook_url" => "nullable|url",
                "twitter_link" => "nullable|url",
                "whatsapp_number" => "nullable",
                "Pinterest_link" => "nullable|url",
                "image" => 'required_without:id|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }
}
