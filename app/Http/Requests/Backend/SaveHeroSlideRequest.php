<?php

namespace App\Http\Requests\Backend;

use App\Models\HeroSlide;
use App\Services\RichTextSanitizer;
use App\Services\PublicNavigation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SaveHeroSlideRequest extends ContentImageRequest
{
    protected const IMAGE_FIELDS = HeroSlide::IMAGE_FIELDS;

    protected function imageOwner(): ?Model
    {
        return $this->route('slide');
    }

    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        $descriptions = [];
        foreach (array_keys(config('locales.supported')) as $locale) {
            $field = 'description_'.$locale;
            $value = $this->input($field);
            if (is_string($value) && strlen($value) <= 30000) {
                $descriptions[$field] = app(RichTextSanitizer::class)->sanitize($value);
            }
        }

        $this->merge($descriptions);
    }

    public function authorize(): bool
    {
        $slide = $this->route('slide');

        return $slide ? Gate::allows('update', $slide) : Gate::allows('create', HeroSlide::class);
    }

    public function rules(): array
    {
        $publishing = $this->boolean('publish');
        $slide = $this->route('slide');
        $secondary = $this->anyFilled(['secondary_type', 'secondary_destination', 'secondary_label_fa', 'secondary_label_ps', 'secondary_label_en']);
        $image = ['nullable', 'integer', Rule::exists('media', 'id')->whereNull('deletion_started_at')];
        $rules = [
            'publish' => ['required', 'boolean'],
            'desktop_image_id' => [Rule::requiredIf($publishing && $this->file('desktop_image_id_upload') === null), ...$image],
            'mobile_image_id' => $image,
            'english_image_id' => $image,
            'alignment' => ['required', Rule::in(HeroSlide::ALIGNMENTS)],
            'overlay' => ['required', 'integer', 'between:60,90'],
            'sort_order' => ['required', 'integer', 'between:0,65535'],
        ];

        foreach (HeroSlide::VISIBILITY_FIELDS as $visibilityField) {
            $rules[$visibilityField] = ['sometimes', 'required', 'boolean'];
        }

        foreach (HeroSlide::FIELDS as $field => $limit) {
            $visibilityField = HeroSlide::VISIBILITY_FIELDS[$field] ?? null;
            $visible = $visibilityField === null || $this->boolean($visibilityField, $slide?->$visibilityField ?? true);
            foreach (array_keys(config('locales.supported')) as $locale) {
                $rules[$field.'_'.$locale] = [
                    Rule::requiredIf($publishing && $visible && ($field !== 'secondary_label' || $secondary)),
                    'nullable', 'string', 'max:'.$limit,
                ];
            }
        }

        foreach (['primary' => $publishing, 'secondary' => $publishing && $secondary] as $cta => $required) {
            $rules[$cta.'_type'] = [Rule::requiredIf($required), 'nullable', Rule::in(PublicNavigation::TYPES)];
            $rules[$cta.'_destination'] = [Rule::requiredIf($required), 'nullable', 'string', 'max:2048'];
        }

        return $rules + $this->imageRules();
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            $navigation = app(PublicNavigation::class);
            foreach (['primary', 'secondary'] as $cta) {
                $type = $this->input($cta.'_type');
                $destination = $this->input($cta.'_destination');
                if ($validator->errors()->hasAny([$cta.'_type', $cta.'_destination']) || ! is_string($destination)) {
                    continue;
                }

                // Drafts may omit the type, but a supplied destination must match an allowed type.
                $types = $type === null ? PublicNavigation::TYPES : [$type];
                foreach ($types as $candidate) {
                    if ($navigation->resolve($candidate, $destination, app()->getLocale(), validateOnly: true) !== null) {
                        continue 2;
                    }
                }
                $validator->errors()->add($cta.'_destination', __('navigation.invalid_destination'));
            }
        }];
    }

    public function attributes(): array
    {
        $attributes = __('hero.fields');
        foreach (HeroSlide::FIELDS as $field => $limit) {
            foreach (config('locales.supported') as $locale => $language) {
                $attributes[$field.'_'.$locale] = $attributes[$field].' ('.$language['label'].')';
            }
        }

        return $attributes;
    }
}
