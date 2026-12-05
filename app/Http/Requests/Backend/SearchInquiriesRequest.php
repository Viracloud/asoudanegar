<?php

namespace App\Http\Requests\Backend;

use App\Models\Inquiry;
use Illuminate\Foundation\Http\FormRequest;

class SearchInquiriesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage', Inquiry::class);
    }

    public function rules(): array
    {
        return ['search' => ['nullable', 'string', 'max:120'], 'clear' => ['sometimes', 'boolean']];
    }
}
