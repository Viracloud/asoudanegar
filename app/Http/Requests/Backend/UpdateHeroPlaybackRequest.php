<?php

namespace App\Http\Requests\Backend;

use App\Models\HeroSlide;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class UpdateHeroPlaybackRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', HeroSlide::class);
    }

    public function rules(): array
    {
        return [
            'hero_autoplay' => ['required', 'boolean'],
            'hero_interval' => ['required', 'integer', 'between:5,20'],
        ];
    }

    public function attributes(): array
    {
        return __('hero.fields');
    }
}
