<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTeamMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $memberId = $this->route('teamMember')?->id;

        return [
            'name' => ['required', 'string'],
            'slug' => ['required', 'string', 'unique:team_members,slug,' . $memberId],
            'position' => ['required', 'string'],
            'bio' => ['nullable', 'string'],
            'avatar' => ['nullable', 'string'],
            'email' => ['nullable', 'email'],
            'twitter' => ['nullable', 'string'],
            'linkedin' => ['nullable', 'string'],
            'github' => ['nullable', 'string'],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ];
    }
}
