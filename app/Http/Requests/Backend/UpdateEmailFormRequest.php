<?php

namespace App\Http\Requests\Backend;

use App\Models\Inquiry;
use App\Models\Setting;
use Illuminate\Foundation\Http\FormRequest;

class UpdateEmailFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage', Inquiry::class);
    }

    public function rules(): array
    {
        $rules = [];
        foreach (Setting::EMAIL_FORM_FIELDS as $field => $limit) {
            foreach (array_keys(config('locales.supported')) as $locale) {
                $rules[$field.'_'.$locale] = ['nullable', 'string', 'max:'.$limit];
            }
        }

        return $rules;
    }

    public function attributes(): array
    {
        $attributes = [];
        foreach (array_keys(Setting::EMAIL_FORM_FIELDS) as $field) {
            foreach (config('locales.supported') as $locale => $language) {
                $attributes[$field.'_'.$locale] = __('footer.fields.'.$field).' ('.$language['label'].')';
            }
        }

        return $attributes;
    }
}
