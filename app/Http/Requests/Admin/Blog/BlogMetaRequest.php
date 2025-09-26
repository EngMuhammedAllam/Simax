<?php

namespace App\Http\Requests\Admin\Blog;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BlogMetaRequest extends FormRequest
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
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'meta_title' => "nullable|string|max:50",
            'alt_image' => "required|string|max:255",
            'new_redirection' =>"nullable|string|max:255|different:slug_url|unique:blogs,new_redirection",
            'canonical_url' => "nullable|string",
            "keyword" => "nullable|string",
            "meta_description" => "nullable|string",
            "schema_data" => "nullable|string"
        ];
    }
}
