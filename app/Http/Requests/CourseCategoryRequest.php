<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'     => 'required|string|max:255',
            'is_active' => 'required|in:0,1',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'     => 'Title is required',
            'is_active.required' => 'Please select status',
            'is_active.in'       => 'Invalid status selected',
            'thumbnail.image'    => 'Thumbnail must be an image',
        ];
    }
}
