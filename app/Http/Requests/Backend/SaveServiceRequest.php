<?php

namespace App\Http\Requests\Backend;

use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class SaveServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('manage', Service::class);
    }

    public function rules(): array
    {
        $publishing = $this->boolean('is_published');

        $rules = [
            'display_order' => ['required', 'integer', 'between:0,4294967295'],
            'is_published' => ['required', 'boolean'],
            'show_on_homepage' => ['required', 'boolean'],
            'image_id' => [Rule::requiredIf($publishing), 'nullable', 'integer'],
        ];

        foreach (array_keys(config('locales.supported')) as $locale) {
            foreach (Service::FIELDS as $field => $limit) {
                $column = $field.'_'.$locale;
                $rules[$column] = [Rule::requiredIf($publishing && $field !== 'cta_label'), 'nullable', 'string', 'max:'.$limit];

                if ($field === 'slug') {
                    $unique = Rule::unique('services', $column);
                    if ($service = $this->route('service')) {
                        $unique->ignore($service);
                    }
                    $rules[$column][] = $unique;
                    $rules[$column][] = 'regex:/\A[\p{Ll}\p{Lo}\p{N}][\p{Ll}\p{Lo}\p{M}\p{N}]*(?:-[\p{Ll}\p{Lo}\p{N}][\p{Ll}\p{Lo}\p{M}\p{N}]*)*\z/u';
                }
            }
        }

        return $rules;
    }

    public function attributes(): array
    {
        $attributes = [];
        foreach (config('locales.supported') as $locale => $metadata) {
            foreach (Service::FIELDS as $field => $limit) {
                $attributes[$field.'_'.$locale] = __('services.'.($field === 'title' ? 'service_title' : $field)).' ('.$locale.')';
            }
        }

        return $attributes;
    }
}
