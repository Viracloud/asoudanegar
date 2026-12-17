<?php

namespace App\Http\Requests\Backend;

use App\Models\QualityCommitment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateQualitySectionRequest extends FormRequest
{
    public const FIELDS = ['quality_heading' => 160, 'quality_intro' => 2000];

    public function authorize(): bool
    {
        return Gate::allows('manage', QualityCommitment::class);
    }

    public function rules(): array
    {
        $rules = ['quality_visible' => ['required', 'boolean']];
        foreach (array_keys(config('locales.supported')) as $locale) {
            foreach (self::FIELDS as $field => $limit) {
                $rules[$field.'_'.$locale] = ['present', Rule::requiredIf($this->boolean('quality_visible')), 'nullable', 'string', 'max:'.$limit];
            }
        }

        return $rules;
    }

    public function attributes(): array
    {
        $attributes = ['quality_visible' => __('quality.quality_visible')];
        foreach (config('locales.supported') as $locale => $language) {
            foreach (array_keys(self::FIELDS) as $field) {
                $attributes[$field.'_'.$locale] = __('quality.'.$field).' ('.$language['label'].')';
            }
        }

        return $attributes;
    }
}
