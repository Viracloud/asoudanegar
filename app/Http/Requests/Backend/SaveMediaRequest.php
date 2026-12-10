<?php

namespace App\Http\Requests\Backend;

use App\Models\Media;
use App\Services\MediaService;
use Illuminate\Foundation\Http\FormRequest;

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
            $rules['image'] = ['required', ...MediaService::uploadRules()];
        }

        return $rules;
    }

    public function attributes(): array
    {
        return __('cms.attributes');
    }
}
