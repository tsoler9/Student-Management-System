<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $course = $this->route('course');

        return [
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('courses', 'code')->ignore($course),
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Course code is required.',
            'code.unique' => 'This course code is already in use.',
            'name.required' => 'Course name is required.',
        ];
    }

    public function attributes(): array
    {
        return [
            'code' => 'Course Code',
            'name' => 'Course Name',
        ];
    }
}
