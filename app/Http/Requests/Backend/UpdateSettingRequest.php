<?php

namespace App\Http\Requests\Backend;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class UpdateSettingRequest extends ContentImageRequest
{
    protected const IMAGE_FIELDS = Setting::BRAND_MEDIA_FIELDS;

    protected function imageOwner(): ?Model
    {
        return Setting::query()->findOrFail(Setting::ID);
    }

    public function authorize(): bool
    {
        return $this->user()->can('access-admin');
    }

    public function rules(): array
    {
        $rules = [
            'brand_preset' => ['required', Rule::in(Setting::BRAND_PRESETS)],
            'email' => ['nullable', 'string', 'max:254', 'email:rfc'],
            'brochure_upload' => ['nullable', 'file', 'extensions:pdf', 'mimes:pdf', 'mimetypes:application/pdf', 'max:10240'],
            'remove_brochure' => ['sometimes', 'boolean'],
            'contact_map_verified' => ['sometimes', 'boolean'],
            'whatsapp_floating_visible' => ['sometimes', 'boolean'],
            'inquiry_notifications' => ['sometimes', 'boolean'],
        ];

        foreach (Setting::BRAND_MEDIA_FIELDS as $field) {
            $rules[$field] = ['nullable', 'integer', Rule::exists('media', 'id')->whereNull('deletion_started_at')];
        }

        foreach (Setting::FOOTER_VISIBILITY as $field) {
            $rules[$field] = ['sometimes', 'boolean'];
        }

        foreach (Setting::COVER_VISIBILITY_FIELDS as $field) {
            $rules[$field] = ['sometimes', 'boolean'];
        }

        foreach (Setting::PHONE_FIELDS as $field) {
            $rules[$field] = ['nullable', 'string', 'max:32', 'regex:/\A\+?[0-9][0-9 ()-]{4,30}[0-9]\z/'];
        }
        $rules['whatsapp'] = ['nullable', 'string', 'max:32', function ($attribute, $value, $fail): void {
            if (! is_string($value) || Setting::whatsappUrl($value) === null) {
                $fail(__('validation.regex', ['attribute' => __('cms.attributes.whatsapp')]));
            }
        }];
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

        foreach (Setting::LOCALIZED_FIELDS + Setting::CONTACT_FIELDS + Setting::PRODUCT_PAGE_FIELDS + Setting::FOOTER_FIELDS as $field => $limit) {
            $keys = array_map(fn ($locale) => "{$field}_{$locale}", array_keys(config('locales.supported')));
            foreach ($keys as $key) {
                $others = implode(',', array_diff($keys, [$key]));
                $rules[$key] = ["required_with:{$others}", 'nullable', 'string', "max:{$limit}"];
            }
        }

        return $rules + $this->imageRules();
    }

    public function attributes(): array
    {
        return __('cms.attributes') + __('footer.fields');
    }
}
