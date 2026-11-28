<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Override;

class BooksRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3'],
            'author' => ['required', 'string'],
            'description' => ['required', 'string'],
            'published_year' => [
                'required',
                'date',
                'date_format:Y-m-d',
                'after_or_equal:1000-01-01',
                'before_or_equal:9999-12-31',
                ],
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id'
                ]
        ];
    }

    public function messages()
    {
        return [
            'published_year.date_format' => 'Date is Invalid',
            'published_year.after_or_equal' => 'Date is Invalid',
            'published_year.before_or_equal' => 'Date is Invalid',
        ];
    }
}
