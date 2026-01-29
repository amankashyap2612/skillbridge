<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseRequest extends FormRequest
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
            'category_id'   => 'required|integer',
            'title'         => 'required|string|max:255',
            'description'   => 'nullable|string',
            'price'         => 'nullable|numeric|min:0',
            // 'lessons_count' => 'required|integer|min:1',
            'thumbnail'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required'   => 'Please select course category',
            'title.required'         => 'Course title is required',
            'title.max'              => 'Title cannot exceed 255 characters',
            'lessons_count.required' => 'Total lessons is required',
            'thumbnail.image'        => 'Thumbnail must be an image file',
        ];
    }
}
