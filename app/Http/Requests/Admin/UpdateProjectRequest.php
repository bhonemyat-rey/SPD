<?php

namespace App\Http\Requests\Admin;

use App\Models\Project;
use Illuminate\Validation\Rule;

class UpdateProjectRequest extends StoreProjectRequest
{
    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        $this->merge([
            'remove_thumbnail' => $this->boolean('remove_thumbnail'),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $rules = parent::rules();

        /** @var Project|null $project */
        $project = $this->route('project');

        $rules['slug'] = [
            'required',
            'string',
            'max:180',
            'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
            Rule::unique('projects', 'slug')->ignore($project?->id),
        ];

        $rules['remove_thumbnail'] = ['boolean'];
        $rules['existing_images'] = ['nullable', 'array'];
        $rules['existing_images.*.alt_text'] = ['nullable', 'string', 'max:255'];
        $rules['existing_images.*.caption'] = ['nullable', 'string', 'max:255'];
        $rules['existing_images.*.sort_order'] = ['nullable', 'integer', 'min:0', 'max:9999'];
        $rules['existing_images.*.delete'] = ['nullable', 'boolean'];

        return $rules;
    }
}
