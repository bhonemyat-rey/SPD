<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    protected function prepareForValidation(): void
    {
        $title = trim((string) $this->input('title', ''));
        $rawSlug = trim((string) $this->input('slug', ''));
        $slug = $rawSlug !== '' ? Str::slug($rawSlug) : Str::slug($title);

        $liveUrl = trim((string) $this->input('live_url', ''));
        $githubUrl = trim((string) $this->input('github_url', ''));

        $this->merge([
            'title' => $title,
            'slug' => $slug,
            'live_url' => $liveUrl !== '' ? $liveUrl : null,
            'github_url' => $githubUrl !== '' ? $githubUrl : null,
            'featured' => $this->boolean('featured'),
            'published' => $this->boolean('published'),
            'sort_order' => $this->filled('sort_order') ? (int) $this->input('sort_order') : 0,
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $categories = (array) config('portfolio.categories', []);
        $maxKb = (int) config('portfolio.media.max_upload_kb', 5120);

        return [
            'title' => ['required', 'string', 'min:2', 'max:180'],
            'slug' => [
                'required',
                'string',
                'max:180',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('projects', 'slug'),
            ],
            'category' => ['required', 'string', Rule::in($categories)],
            'short_description' => ['required', 'string', 'max:500'],
            'description' => ['required', 'string', 'max:15000'],
            'problem' => ['nullable', 'string', 'max:8000'],
            'purpose' => ['nullable', 'string', 'max:8000'],
            'contribution' => ['nullable', 'string', 'max:8000'],
            'year' => ['nullable', 'string', 'max:20'],
            'role' => ['nullable', 'string', 'max:160'],
            'technologies_input' => ['nullable', 'string', 'max:2000'],
            'technologies' => ['nullable', 'array'],
            'technologies.*' => ['string', 'max:80'],
            'features_input' => ['nullable', 'string', 'max:6000'],
            'features' => ['nullable', 'array'],
            'features.*' => ['string', 'max:300'],
            'live_url' => ['nullable', 'string', 'max:500', 'url:http,https'],
            'github_url' => ['nullable', 'string', 'max:500', 'url:http,https'],
            'thumbnail' => ['nullable', 'file', 'image', 'mimes:jpeg,jpg,png,webp', 'max:'.$maxKb],
            'gallery_images' => ['nullable', 'array', 'max:12'],
            'gallery_images.*' => ['file', 'image', 'mimes:jpeg,jpg,png,webp', 'max:'.$maxKb],
            'gallery_alt_texts' => ['nullable', 'array'],
            'gallery_alt_texts.*' => ['nullable', 'string', 'max:255'],
            'gallery_captions' => ['nullable', 'array'],
            'gallery_captions.*' => ['nullable', 'string', 'max:255'],
            'featured' => ['boolean'],
            'published' => ['boolean'],
            'sort_order' => ['integer', 'min:0', 'max:9999'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'slug.unique' => 'A project with this slug already exists. Choose a unique slug.',
            'slug.regex' => 'Slug may only contain lowercase letters, numbers, and hyphens.',
            'live_url.url' => 'Live Website URL must be a valid HTTP or HTTPS URL (e.g. https://example.com).',
            'github_url.url' => 'GitHub URL must be a valid HTTP or HTTPS URL (e.g. https://github.com/user/repo).',
            'thumbnail.mimes' => 'Thumbnail must be a JPEG, PNG, or WebP image.',
            'thumbnail.max' => 'Thumbnail may not be larger than 5 MB.',
            'gallery_images.*.mimes' => 'Each gallery screenshot must be a JPEG, PNG, or WebP image.',
            'gallery_images.*.max' => 'Each gallery screenshot may not be larger than 5 MB.',
        ];
    }

    /**
     * @return array<int, string>
     */
    public function parsedTechnologies(): array
    {
        if (is_array($this->input('technologies'))) {
            return array_values(array_unique(array_filter(
                array_map(fn (mixed $item): string => trim((string) $item), $this->input('technologies')),
                fn (string $item): bool => $item !== ''
            )));
        }

        $raw = (string) $this->input('technologies_input', '');
        $parts = preg_split('/[\r\n,]+/', $raw) ?: [];

        return array_values(array_unique(array_filter(
            array_map('trim', $parts),
            fn (string $item): bool => $item !== ''
        )));
    }

    /**
     * @return array<int, string>
     */
    public function parsedFeatures(): array
    {
        if (is_array($this->input('features'))) {
            return array_values(array_filter(
                array_map(fn (mixed $item): string => trim((string) $item), $this->input('features')),
                fn (string $item): bool => $item !== ''
            ));
        }

        $raw = (string) $this->input('features_input', '');
        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];

        return array_values(array_filter(
            array_map('trim', $lines),
            fn (string $item): bool => $item !== ''
        ));
    }
}
