<?php

namespace App\Http\Requests\Backend;

use App\Models\Setting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('access-admin');
    }

    public function rules(): array
    {
        $rules = [
            'logo_id' => ['nullable', 'integer', Rule::exists('media', 'id')->whereNull('deletion_started_at')],
            'favicon_id' => ['nullable', 'integer', Rule::exists('media', 'id')->whereNull('deletion_started_at')],
            'brand_preset' => ['required', Rule::in(Setting::BRAND_PRESETS)],
            'email' => ['nullable', 'string', 'max:254', 'email:rfc'],
            'contact_map_verified' => ['sometimes', 'boolean'],
            'inquiry_notifications' => ['sometimes', 'boolean'],
        ];

        foreach (Setting::FOOTER_VISIBILITY as $field) {
            $rules[$field] = ['sometimes', 'boolean'];
        }

        foreach (Setting::PHONE_FIELDS as $field) {
            $rules[$field] = ['nullable', 'string', 'max:32', 'regex:/\A\+?[0-9][0-9 ()-]{4,30}[0-9]\z/'];
        }
        foreach (Setting::URL_FIELDS as $field) {
            $rules[$field] = ['nullable', 'string', 'max:2048', 'url:http,https'];
        }
        $rules['map_url'][] = function ($attribute, $value, $fail): void {
            if ($this->boolean('contact_map_verified') && (! is_string($value) || ! Setting::isMapUrl($value))) {
                $fail(__('contact.map_invalid'));
            }
        };
        $rules['map_url'][] = 'required_if:contact_map_verified,1,true';
        $rules['email'][] = 'required_if:inquiry_notifications,1,true';

        foreach (Setting::LOCALIZED_FIELDS + Setting::CONTACT_FIELDS + Setting::FOOTER_FIELDS as $field => $limit) {
            $keys = array_map(fn ($locale) => "{$field}_{$locale}", array_keys(config('locales.supported')));
            foreach ($keys as $key) {
                $others = implode(',', array_diff($keys, [$key]));
                $rules[$key] = ["required_with:{$others}", 'nullable', 'string', "max:{$limit}"];
            }
        }

        return $rules;
    }

    public function attributes(): array
    {
        return __('cms.attributes') + __('footer.fields');
    }
}
