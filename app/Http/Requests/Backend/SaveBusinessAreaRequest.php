<?php

namespace App\Http\Requests\Backend;

use App\Models\BusinessArea;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class SaveBusinessAreaRequest extends ContentImageRequest
{
    protected const IMAGE_FIELDS = BusinessArea::IMAGES;

    protected function imageOwner(): ?Model
    {
        return $this->route('business_area');
    }

    public function authorize(): bool
    {
        return Gate::allows('manage', BusinessArea::class);
    }

    public function rules(): array
    {
        $publishing = $this->boolean('is_published');

        $rules = [
            'display_order' => ['required', 'integer', 'between:0,4294967295'],
            'is_published' => ['required', 'boolean'],
            'show_on_homepage' => ['required', 'boolean'],
            'primary_image_id' => [Rule::requiredIf($publishing && $this->file('primary_image_id_upload') === null), 'nullable', 'integer'],
            'secondary_image_id' => ['nullable', 'integer'],
        ];

        foreach (array_keys(config('locales.supported')) as $locale) {
            foreach (BusinessArea::FIELDS as $field => $limit) {
                $column = $field.'_'.$locale;
                $rules[$column] = [Rule::requiredIf($publishing), 'nullable', 'string', 'max:'.$limit];

                if ($field === 'slug') {
                    $unique = Rule::unique('business_areas', $column);
                    if ($area = $this->route('business_area')) {
                        $unique->ignore($area);
                    }
                    $rules[$column][] = $unique;
                    $rules[$column][] = 'regex:/\A[\p{Ll}\p{Lo}\p{N}][\p{Ll}\p{Lo}\p{M}\p{N}]*(?:-[\p{Ll}\p{Lo}\p{N}][\p{Ll}\p{Lo}\p{M}\p{N}]*)*\z/u';
                }
            }
        }

        return $rules + $this->imageRules();
    }

    public function attributes(): array
    {
        $attributes = [];
        foreach (config('locales.supported') as $locale => $metadata) {
            foreach (BusinessArea::FIELDS as $field => $limit) {
                $attributes[$field.'_'.$locale] = __('business-areas.'.($field === 'title' ? 'area_title' : $field)).' ('.$locale.')';
            }
        }

        return $attributes;
    }
}
