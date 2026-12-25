<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BlogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => str((string) $this->input('slug'))->slug()->toString(),
            'is_published' => $this->boolean('is_published'),
        ]);
    }

    public function rules(): array
    {
        $currentSlug = $this->route('blog');

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:120',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('blogs', 'slug')->ignore($currentSlug, 'slug'),
                function (string $attribute, mixed $value, \Closure $fail) use ($currentSlug): void {
                    if ($value !== $currentSlug && is_file(resource_path("blogs/{$value}.json"))) {
                        $fail('An article already uses this URL slug.');
                    }
                },
            ],
            'brand' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:80'],
            'excerpt' => ['required', 'string', 'max:500'],
            'lede' => ['nullable', 'string', 'max:2000'],
            'body' => ['required', 'string', 'max:100000'],
            'stats' => ['nullable', 'string', 'max:2000'],
            'read_minutes' => ['nullable', 'integer', 'min:1', 'max:120'],
            'cta_heading' => ['nullable', 'string', 'max:160'],
            'cta_text' => ['nullable', 'string', 'max:500'],
            'seo_title' => ['nullable', 'string', 'max:160'],
            'seo_description' => ['nullable', 'string', 'max:320'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'remove_image' => ['sometimes', 'boolean'],
            'is_published' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'slug.regex' => 'The URL slug may only contain lowercase letters, numbers and dashes.',
            'slug.unique' => 'An article already uses this URL slug.',
            'image.image' => 'The cover image must be a valid image.',
            'image.max' => 'The cover image may not be larger than 4 MB.',
            'body.required' => 'Write the article in the Article body box.',
        ];
    }
}
