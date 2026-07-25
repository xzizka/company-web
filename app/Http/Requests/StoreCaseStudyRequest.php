<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCaseStudyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $caseStudyId = $this->route('caseStudy')?->id;

        return [
            'title' => ['required', 'string'],
            'slug' => ['required', 'string', 'unique:case_studies,slug,' . $caseStudyId],
            'client_name' => ['required', 'string'],
            'industry' => ['nullable', 'string'],
            'challenge' => ['required', 'string'],
            'solution' => ['required', 'string'],
            'results' => ['required', 'string'],
            'featured_image' => ['nullable', 'string'],
            'logo' => ['nullable', 'string'],
            'metrics' => ['nullable'],
            'meta_title' => ['nullable', 'string'],
            'meta_description' => ['nullable', 'string'],
            'is_published' => ['boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
