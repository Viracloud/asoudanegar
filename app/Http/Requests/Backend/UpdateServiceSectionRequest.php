<?php

namespace App\Http\Requests\Backend;

use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class UpdateServiceSectionRequest extends FormRequest
{
    public const FIELDS = ['services_heading' => 160, 'services_intro' => 500];

    public function authorize(): bool
    {
        return Gate::allows('manage', Service::class);
    }

    public function rules(): array
    {
        $rules = [];
        foreach (array_keys(config('locales.supported')) as $locale) {
            foreach (self::FIELDS as $field => $limit) {
                $rules[$field.'_'.$locale] = ['present', 'nullable', 'string', 'max:'.$limit];
            }
        }
        $rules['services_intro_visible'] = ['required', 'boolean'];

        return $rules;
    }
}
