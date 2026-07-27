<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreWebhookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'url' => 'required|url|max:500',
            'events' => 'required|array|min:1',
            'events.*' => 'string|in:blog.article.published,contact.message.received,newsletter.subscriber.created,webhook.test',
            'description' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ];
    }
}
