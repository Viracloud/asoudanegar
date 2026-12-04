<?php

namespace App\Http\Requests\Backend;

use App\Models\AboutCompany;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateAboutCompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('update', AboutCompany::class);
    }

    public function rules(): array
    {
        $publishing = $this->boolean('is_published');
        $locales = array_keys(config('locales.supported'));
        $hasCta = $this->anyFilled(['cta_destination', ...array_map(fn ($locale) => 'cta_label_'.$locale, $locales)]);
        $requiresCta = $publishing && $hasCta;
        $image = ['nullable', 'integer', Rule::exists('media', 'id')->whereNull('deletion_started_at')];
        $rules = [
            'is_published' => ['required', 'boolean'],
            'is_visible' => ['required', 'boolean'],
            'primary_image_id' => [Rule::requiredIf($publishing), ...$image],
            'secondary_image_id' => $image,
            'cta_destination' => [Rule::requiredIf($requiresCta), 'nullable', Rule::in([AboutCompany::PAGE_ROUTE])],
        ];

        foreach (AboutCompany::FIELDS as $field => $limit) {
            $required = ($publishing && in_array($field, AboutCompany::REQUIRED_FIELDS, true))
                || ($field === 'cta_label' && $requiresCta);
            foreach ($locales as $locale) {
                $rules[$field.'_'.$locale] = [Rule::requiredIf($required), 'nullable', 'string', 'max:'.$limit];
            }
        }

        return $rules;
    }

    public function attributes(): array
    {
        $labels = __('about.fields');
        foreach (AboutCompany::FIELDS as $field => $limit) {
            foreach (config('locales.supported') as $locale => $language) {
                $labels[$field.'_'.$locale] = $labels[$field].' ('.$language['label'].')';
            }
        }

        return $labels;
    }
}
