<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePricingPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $planId = $this->route('pricingPlan')?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'unique:pricing_plans,slug,' . $planId],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'interval' => ['required', 'in:monthly,yearly'],
            'features' => ['nullable'],
            'is_popular' => ['boolean'],
            'sort_order' => ['integer'],
            'cta_text' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string'],
            'meta_description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }
}
