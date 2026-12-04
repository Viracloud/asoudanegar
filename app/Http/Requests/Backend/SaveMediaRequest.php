<?php

namespace App\Http\Requests\Backend;

use App\Models\Media;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        $media = $this->route('media');

        return $media
            ? $this->user()->can('update', $media)
            : $this->user()->can('create', Media::class);
    }

    public function rules(): array
    {
        $rules = [
            'alt_fa' => ['nullable', 'string', 'max:255'],
            'alt_ps' => ['nullable', 'string', 'max:255'],
            'alt_en' => ['nullable', 'string', 'max:255'],
            'source' => ['nullable', 'string', 'max:255'],
            'license' => ['nullable', 'string', 'max:255'],
            'focal_x' => ['sometimes', 'required', 'integer', 'between:0,100'],
            'focal_y' => ['sometimes', 'required', 'integer', 'between:0,100'],
        ];

        if ($this->isMethod('POST')) {
            $rules['image'] = [
                'bail', 'required', 'file',
                'max:'.config('media.max_kilobytes'),
                'extensions:jpg,jpeg,png,webp',
                'mimetypes:'.implode(',', array_keys(Media::FORMATS)),
                Rule::dimensions()->maxWidth(config('media.max_width'))->maxHeight(config('media.max_height')),
            ];
        }

        return $rules;
    }

    public function attributes(): array
    {
        return __('cms.attributes');
    }
}
