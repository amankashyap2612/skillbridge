<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuestionRequest extends FormRequest
{
    public function authorize()
    {
        return true; // agar permission lagani ho to yahan
    }

    public function rules()
    {
        return [
            'course_id'       => 'required', 
            'question'        => 'required|string',
            'option_a'        => 'required|string',
            'option_b'        => 'required|string',
            'option_c'        => 'required|string',
            'option_d'        => 'required|string',
            'correct_answer'  => 'required|in:A,B,C,D',
            'marks'           => 'required|numeric|min:0', 
            'is_active'          => 'nullable|in:0,1',
            'type'            => 'required|string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'course_id.required'      => 'Course is required',
            'question.required'       => 'Question is required',
            'correct_answer.required' => 'Please select correct answer',
        ];
    }
}
