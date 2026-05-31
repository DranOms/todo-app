<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Allow all requests to create tasks
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255',
                'min:3',
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],
            'due_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            // Title validation messages
            'title.required' => 'Task title is required.',
            'title.string' => 'Task title must be a text string.',
            'title.max' => 'Task title cannot exceed 255 characters.',
            'title.min' => 'Task title must be at least 3 characters.',

            // Description validation messages
            'description.string' => 'Description must be a text string.',
            'description.max' => 'Description cannot exceed 1000 characters.',

            // Category validation messages
            'category_id.required' => 'Please select a category for your task.',
            'category_id.integer' => 'Category must be a valid number.',
            'category_id.exists' => 'The selected category does not exist.',

            // Due date validation messages
            'due_date.required' => 'Due date is required.',
            'due_date.date' => 'Due date must be a valid date (YYYY-MM-DD).',
            'due_date.after_or_equal' => 'Due date cannot be in the past. Please select today or a future date.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'task title',
            'description' => 'task description',
            'category_id' => 'category',
            'due_date' => 'due date',
        ];
    }
}
