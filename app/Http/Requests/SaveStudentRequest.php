<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'scholarship_accredited' => $this->has('scholarship_accredited'),
        ]);
    }

    public function rules(): array
    {
        $student = $this->route('student');

        return [
            'course_id' => ['required', 'exists:courses,id'],

            'first_name' => [
                'required',
                'string',
                'max:255',
            ],

            'middle_name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'last_name' => [
                'required',
                'string',
                'max:255',
            ],

            'gender' => [
                'required',
                'in:male,female',
            ],

            'dob' => [
                'required',
                'date_format:Y-m-d',
            ],

            'address' => [
                'required',
            ],

            'contact_number' => [
                'required',
                'string',
                Rule::unique('students', 'contact_number')->ignore($student),
            ],

            'status' => [
                'required',
                Rule::in([
                    'active',
                    'inactive',
                    'suspended',
                    'expelled',
                    'graduated',
                    'onleave',
                ]),
            ],

            'scholarship_accredited' => [
                'boolean',
            ],

            'avatar' => [
                'nullable',
                'image',
                'max:2048',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'course_id.required' => 'Please select a course.',
            'first_name.required' => 'First Name is required.',
            'last_name.required' => 'Last Name is required.',
            'status.required' => 'Please select a status.',
            'avatar.image' => 'Avatar must be an image.',
        ];
    }

    public function attributes(): array
    {
        return [
            'course_id' => 'Course',
            'first_name' => 'First Name',
            'middle_name' => 'Middle Name',
            'last_name' => 'Last Name',
            'gender' => 'Gender',
            'dob' => 'Date of Birth',
            'address' => 'Address',
            'contact_number' => 'Contact Number',
            'status' => 'Status',
            'scholarship_accredited' => 'Scholarship Accredited',
            'avatar' => 'Avatar',
        ];
    }
}