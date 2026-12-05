<?php

namespace App\Http\Requests\Backend;

use App\Models\Menu;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class SaveMenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        $menu = $this->route('menu');

        return $menu ? Gate::allows('update', $menu) : Gate::allows('create', Menu::class);
    }

    public function rules(): array
    {
        $menu = $this->route('menu');

        return [
            'identifier' => ['required', 'string', 'max:64', 'regex:/\A[a-z][a-z0-9-]*\z/', Rule::unique('menus')->ignore($menu)],
            'location' => ['required', Rule::in(Menu::LOCATIONS), Rule::unique('menus')->ignore($menu)],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return __('navigation.attributes');
    }
}
