<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCareerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $careerId = $this->route('career')?->id;

        return [
            'title' => ['required', 'string'],
            'slug' => ['required', 'string', 'unique:careers,slug,' . $careerId],
            'department' => ['nullable', 'string'],
            'location' => ['nullable', 'string'],
            'type' => ['required', 'in:full-time,part-time,contract,remote'],
            'description' => ['required', 'string'],
            'requirements' => ['nullable'],
            'benefits' => ['nullable'],
            'salary_range' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string'],
            'meta_description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
