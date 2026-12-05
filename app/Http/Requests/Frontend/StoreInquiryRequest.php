<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class StoreInquiryRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:160'],
            'email' => ['required', 'string', 'max:254', 'not_regex:/[\x00-\x20\x7f]/', 'email:rfc'],
            'phone' => ['nullable', 'string', 'max:32', 'regex:/\A\+?[0-9][0-9 ()-]{4,30}[0-9]\z/'],
            'subject' => ['required', 'string', 'max:160', 'not_regex:/[\x00-\x1f\x7f]/'],
            'message' => ['required', 'string', 'max:5000'],
            'website' => ['prohibited'],
            'attachment' => ['prohibited'],
            'attachments' => ['prohibited'],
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

        $response = redirect(route(
            $this->input('return_to') === 'home' ? 'frontend.home' : 'frontend.contact',
            ['locale' => $this->route('locale')]
        ).'#contact')->withErrors($validator);

        throw new ValidationException($validator, $response);
    }
}
