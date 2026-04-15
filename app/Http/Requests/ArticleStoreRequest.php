<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArticleStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['required', 'string', 'max:500'],
            'body' => ['required', 'string', 'min:80'],
            'category' => ['required', 'string', 'max:120'],
            'tags' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:draft,review,published'],
            'is_featured' => ['required', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
