<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\ValidationException;

class StoreInquiryRequest extends FormRequest
{
    public function rules(): array
    {
        $rules = [
            'email' => ['required', 'string', 'max:254', 'not_regex:/[\x00-\x20\x7f]/', 'email:rfc'],
            'website' => ['prohibited'],
            'attachment' => ['prohibited'],
            'attachments' => ['prohibited'],
        ];

        if ($this->routeIs('frontend.contact.email')) {
            return $rules;
        }

        return $rules + [
            'name' => ['required', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:160'],
            'phone' => ['nullable', 'string', 'max:32', 'regex:/\A\+?[0-9][0-9 ()-]{4,30}[0-9]\z/'],
            'subject' => ['required', 'string', 'max:160', 'not_regex:/[\x00-\x1f\x7f]/'],
            'message' => ['required', 'string', 'max:5000'],
        ];
    }

    public function attributes(): array
    {
        return __('contact.fields');
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($this->allFiles() !== []) {
                $validator->errors()->add('attachments', __('contact.no_attachments'));
            }
        }];
    }

    protected function failedValidation(Validator $validator): void
    {
        if ($this->expectsJson()) {
            parent::failedValidation($validator);
        }

        $locale = ['locale' => $this->route('locale')];
        $response = $this->routeIs('frontend.contact.email')
            ? redirect(route('frontend.home', $locale).'#footer-contact')->withErrors($validator, 'footerContact')
            : redirect(route('frontend.contact', $locale).'#contact')->withErrors($validator);

        if ($this->routeIs('frontend.contact.store') && ! $validator->errors()->hasAny(['website', 'attachment', 'attachments'])) {
            // Keep only bounded form text, encrypted for the next render.
            $values = array_filter(
                $this->only(['name', 'company', 'email', 'phone', 'subject', 'message']),
                fn ($value) => is_string($value) && strlen($value) <= 20_000,
            );

            if ($values !== []) {
                $response->with('contact_retry_input', Crypt::encrypt($values));
            }
        }

        throw new ValidationException($validator, $response);
    }
}
