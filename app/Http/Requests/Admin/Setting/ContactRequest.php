<?php

namespace App\Http\Requests\Admin\Setting;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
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
            "email" =>  "required|email:rfc,filter",
            "phone" =>  "required|string|max:20",
            "address" =>  "required|string|max:255",
            "openHourly" =>  "required|string|max:200",
            "facebook_link" =>  "nullable|url",
            "twitter_link" =>  "nullable|url",
            "whatsapp_link" =>  "required|string|max:20",
            "pinterest_link" =>  "nullable|url",
            "description"   => "nullable|string"
        ];
    }
}
