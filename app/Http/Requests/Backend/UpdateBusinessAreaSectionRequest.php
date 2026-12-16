<?php

namespace App\Http\Requests\Backend;

use App\Models\BusinessArea;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class UpdateBusinessAreaSectionRequest extends FormRequest
{
    public const FIELDS = ['activities_heading' => 160, 'activities_intro' => 500];

    public function authorize(): bool
    {
        return Gate::allows('manage', BusinessArea::class);
    }

    public function rules(): array
    {
        $rules = [];
        foreach (array_keys(config('locales.supported')) as $locale) {
            foreach (self::FIELDS as $field => $limit) {
                $rules[$field.'_'.$locale] = ['present', 'nullable', 'string', 'max:'.$limit];
            }
        }
        $rules['activities_intro_visible'] = ['required', 'boolean'];

        return $rules;
    }
}
