<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLocaleRequest extends FormRequest
{
    protected $redirectRoute = 'backend.dashboard';

    public function rules(): array
    {
        return [
            'locale' => ['required', 'string', Rule::in(array_keys(config('locales.supported')))],
        ];
    }
}
