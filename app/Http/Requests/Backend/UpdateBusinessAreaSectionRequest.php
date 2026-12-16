<?php

namespace App\Http\Requests\Backend;

use App\Models\AboutCompany;
use App\Models\BusinessArea;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateBusinessAreaSectionRequest extends ContentImageRequest
{
    protected const IMAGE_FIELDS = Setting::BUSINESS_AREAS_MEDIA_FIELDS;

    public const FIELDS = [
        'activities_heading' => 160,
        'activities_intro' => 500,
        ...Setting::BUSINESS_AREAS_PAGE_FIELDS,
    ];

    protected function imageOwner(): ?Model
    {
        return Setting::query()->findOrFail(Setting::ID);
    }

    public function authorize(): bool
    {
        return Gate::allows('manage', BusinessArea::class);
    }

    public function rules(): array
    {
        $introductionVisible = $this->boolean('business_areas_introduction_visible');
        $collaborationVisible = $this->boolean('business_areas_collaboration_visible');
        $secondaryLabels = array_map(
            fn (string $locale) => 'business_areas_collaboration_secondary_label_'.$locale,
            array_keys(config('locales.supported')),
        );
        $secondaryConfigured = filled($this->input('business_areas_collaboration_secondary_destination'))
            || collect($secondaryLabels)->contains(fn (string $field) => filled($this->input($field)));

        $rules = [];
        foreach (array_keys(config('locales.supported')) as $locale) {
            foreach (self::FIELDS as $field => $limit) {
                $required = ($introductionVisible && in_array($field, [
                    'business_areas_intro_eyebrow',
                    'business_areas_intro_heading',
                    'business_areas_intro_description',
                ], true)) || ($collaborationVisible && in_array($field, [
                    'business_areas_collaboration_heading',
                    'business_areas_collaboration_description',
                    'business_areas_collaboration_primary_label',
                ], true)) || ($secondaryConfigured && in_array($field, [
                    'business_areas_collaboration_secondary_label',
                ], true));

                $rules[$field.'_'.$locale] = [
                    'present', Rule::requiredIf($required), 'nullable', 'string', 'max:'.$limit,
                ];
            }
        }

        $rules['activities_intro_visible'] = ['required', 'boolean'];
        $rules['business_areas_introduction_visible'] = ['required', 'boolean'];
        $rules['business_areas_collaboration_visible'] = ['required', 'boolean'];
        $rules['business_areas_collaboration_primary_destination'] = [
            Rule::requiredIf($collaborationVisible), 'nullable', 'string',
            Rule::in(AboutCompany::COLLABORATION_LINK_DESTINATIONS),
        ];
        $rules['business_areas_collaboration_secondary_destination'] = [
            Rule::requiredIf($secondaryConfigured), 'nullable', 'string',
            Rule::in(AboutCompany::COLLABORATION_LINK_DESTINATIONS),
        ];

        foreach (Setting::BUSINESS_AREAS_MEDIA_FIELDS as $field) {
            $rules[$field] = [
                Rule::requiredIf($field === 'business_areas_intro_image_id'
                    && $introductionVisible
                    && $this->file($field.'_upload') === null),
                'nullable', 'integer', Rule::exists('media', 'id')->whereNull('deletion_started_at'),
            ];
        }

        return $rules + $this->imageRules();
    }

    public function attributes(): array
    {
        $attributes = [
            'activities_intro_visible' => __('business-areas.cover_subtitle_visible'),
            'business_areas_introduction_visible' => __('business-areas.introduction_visible'),
            'business_areas_collaboration_visible' => __('business-areas.collaboration_visible'),
            'business_areas_intro_image_id' => __('business-areas.introduction_image'),
            'business_areas_collaboration_image_id' => __('business-areas.collaboration_image'),
            'business_areas_collaboration_primary_destination' => __('business-areas.primary_destination'),
            'business_areas_collaboration_secondary_destination' => __('business-areas.secondary_destination'),
        ];

        foreach (config('locales.supported') as $locale => $metadata) {
            foreach (self::FIELDS as $field => $limit) {
                $attributes[$field.'_'.$locale] = __('business-areas.'.$field).' ('.$locale.')';
            }
        }

        return $attributes;
    }
}
