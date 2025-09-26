<?php

namespace App\Http\Requests\Admin\Blog;

use Illuminate\Foundation\Http\FormRequest;

class BlogRequest extends FormRequest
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
            "title" => "required|string|max:255",
            "blog_content" => "required|string",
            'image' => 'required_without:id|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'slug_url' => "nullable|string|max:255|unique:blogs,slug_url,".$this->id,
            'alt_image' => "nullable|string|max:255",
            'new_redirection' =>"nullable|string|max:255|different:slug_url|unique:blogs,new_redirection,".$this->id,
        ];
    }
}
