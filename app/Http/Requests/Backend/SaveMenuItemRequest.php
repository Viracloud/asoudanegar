<?php

namespace App\Http\Requests\Backend;

use App\Services\PublicNavigation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SaveMenuItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('update', $this->route('menu'));
    }

    public function rules(): array
    {
        return [
            'label_fa' => ['required', 'string', 'max:120'],
            'label_ps' => ['required', 'string', 'max:120'],
            'label_en' => ['required', 'string', 'max:120'],
            'parent_id' => ['present', 'nullable', 'integer', 'min:1'],
            'link_type' => ['required', Rule::in(PublicNavigation::TYPES)],
            'destination' => ['required', 'string', 'max:2048'],
            'sort_order' => ['required', 'integer', 'between:0,65535'],
            'is_active' => ['required', 'boolean'],
            'new_window' => ['required', 'boolean'],
            'is_cta' => ['required', 'boolean'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if (! $validator->errors()->hasAny(['link_type', 'destination'])
                && ! app(PublicNavigation::class)->resolve($this->input('link_type'), $this->input('destination'), app()->getLocale(), validateOnly: true)) {
                $validator->errors()->add('destination', __('navigation.invalid_destination'));
            }
        }];
    }

    public function attributes(): array
    {
        return __('navigation.attributes');
    }
}
