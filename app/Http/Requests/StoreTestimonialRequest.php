<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'position' => ['nullable', 'string'],
            'company' => ['nullable', 'string'],
            'avatar' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'is_featured' => ['boolean'],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ];
    }
}
