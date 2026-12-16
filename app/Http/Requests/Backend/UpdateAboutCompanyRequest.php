<?php

namespace App\Http\Requests\Backend;

use App\Models\AboutCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateAboutCompanyRequest extends ContentImageRequest
{
    protected const IMAGE_FIELDS = AboutCompany::IMAGES;

    protected function imageOwner(): ?Model
    {
        return AboutCompany::query()->findOrFail(AboutCompany::ID);
    }

    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        foreach (['why_items', 'about_statistics'] as $field) {
            if ($this->exists($field.'_present') && ! $this->exists($field)) {
                $this->merge([$field => []]);
            }
        }
    }

    public function authorize(): bool
    {
        return Gate::allows('update', AboutCompany::class);
    }

    public function rules(): array
    {
        $publishing = $this->boolean('is_published');
        $locales = array_keys(config('locales.supported'));
        $whyActive = $publishing && $this->boolean('why_visible');
        $statisticsActive = $publishing && $this->boolean('about_statistics_visible');
        $collaborationActive = $publishing && $this->boolean('collaboration_visible');
        $hasCta = $this->anyFilled(['cta_destination', ...array_map(fn ($locale) => 'cta_label_'.$locale, $locales)]);
        $requiresCta = $publishing && $hasCta;
        $requiresStatistic = $publishing && $this->boolean('statistic_visible');
        $requiresOverlay = $publishing && $this->anyFilled([
            'overlay_destination',
            ...array_map(fn ($locale) => 'overlay_heading_'.$locale, $locales),
            ...array_map(fn ($locale) => 'overlay_link_label_'.$locale, $locales),
        ]);
        $image = ['nullable', 'integer', Rule::exists('media', 'id')->whereNull('deletion_started_at')];
        $rules = [
            'is_published' => ['required', 'boolean'],
            'is_visible' => ['required', 'boolean'],
            'primary_image_id' => [Rule::requiredIf($publishing && $this->file('primary_image_id_upload') === null), ...$image],
            'secondary_image_id' => [Rule::requiredIf($whyActive && $this->file('secondary_image_id_upload') === null), ...$image],
            'cta_destination' => [Rule::requiredIf($requiresCta), 'nullable', Rule::in(AboutCompany::LINK_DESTINATIONS)],
            'statistic_visible' => ['sometimes', 'boolean'],
            'statistic_value' => [Rule::requiredIf($requiresStatistic), 'nullable', 'string', 'max:20', 'regex:/\A\p{Nd}+(?:[.,٫٬]\p{Nd}+)*\+?\z/u'],
            'overlay_destination' => [Rule::requiredIf($requiresOverlay), 'nullable', Rule::in(AboutCompany::LINK_DESTINATIONS)],
            'banner_subtitle_visible' => ['sometimes', 'boolean'],
            'introduction_visible' => ['sometimes', 'boolean'],
            'introduction_cta_visible' => ['sometimes', 'boolean'],
            'principles_visible' => ['sometimes', 'boolean'],
            'mission_visible' => ['sometimes', 'boolean'],
            'vision_visible' => ['sometimes', 'boolean'],
            'values_visible' => ['sometimes', 'boolean'],
            'why_visible' => ['sometimes', 'boolean'],
            'about_statistics_visible' => ['sometimes', 'boolean'],
            'collaboration_visible' => ['sometimes', 'boolean'],
            'collaboration_primary_visible' => ['sometimes', 'boolean'],
            'collaboration_secondary_visible' => ['sometimes', 'boolean'],
            'why_items_present' => ['sometimes', Rule::in(['1', 1])],
            'about_statistics_present' => ['sometimes', Rule::in(['1', 1])],
            'why_items' => [Rule::requiredIf($whyActive), 'nullable', 'array', 'max:12', ...($whyActive ? ['min:1'] : [])],
            'why_items.*' => ['required', 'array:label_fa,label_ps,label_en,visible'],
            'why_items.*.visible' => ['required', 'boolean'],
            'about_statistics' => [Rule::requiredIf($statisticsActive), 'nullable', 'array', 'max:8', ...($statisticsActive ? ['min:1'] : [])],
            'about_statistics.*' => ['required', 'array:value,prefix,suffix,label_fa,label_ps,label_en,icon,visible'],
            'about_statistics.*.value' => [Rule::requiredIf($statisticsActive), 'nullable', 'string', 'max:20', 'regex:/\A\p{Nd}+(?:[.,٫٬]\p{Nd}+)*\z/u'],
            'about_statistics.*.prefix' => ['nullable', 'string', 'max:8'],
            'about_statistics.*.suffix' => ['nullable', 'string', 'max:8'],
            'about_statistics.*.icon' => ['required', Rule::in(AboutCompany::ICONS)],
            'about_statistics.*.visible' => ['required', 'boolean'],
            'banner_image_id' => $image,
            'collaboration_image_id' => [Rule::requiredIf($collaborationActive && $this->file('collaboration_image_id_upload') === null), ...$image],
            'mission_icon' => ['sometimes', Rule::in(AboutCompany::ICONS)],
            'vision_icon' => ['sometimes', Rule::in(AboutCompany::ICONS)],
            'values_icon' => ['sometimes', Rule::in(AboutCompany::ICONS)],
        ];

        foreach ($locales as $locale) {
            $rules['why_items.*.label_'.$locale] = [Rule::requiredIf($whyActive), 'nullable', 'string', 'max:200'];
            $rules['about_statistics.*.label_'.$locale] = [Rule::requiredIf($statisticsActive), 'nullable', 'string', 'max:160'];
        }

        foreach (['primary', 'secondary'] as $button) {
            $field = 'collaboration_'.$button.'_label';
            $labels = array_map(fn ($locale) => $field.'_'.$locale, $locales);
            $destination = 'collaboration_'.$button.'_destination';
            $visible = 'collaboration_'.$button.'_visible';
            $requiresButton = $collaborationActive && $this->boolean($visible) && $this->anyFilled([$destination, ...$labels]);
            $rules[$destination] = [Rule::requiredIf($requiresButton), 'nullable', Rule::in(AboutCompany::COLLABORATION_LINK_DESTINATIONS)];
            foreach ($labels as $label) {
                $rules[$label] = [Rule::requiredIf($requiresButton), 'nullable', 'string', 'max:100'];
            }
        }

        foreach (AboutCompany::FIELDS as $field => $limit) {
            $required = ($publishing && in_array($field, AboutCompany::REQUIRED_FIELDS, true))
                || ($field === 'cta_label' && $requiresCta)
                || ($field === 'statistic_label' && $requiresStatistic)
                || ($requiresOverlay && in_array($field, ['overlay_heading', 'overlay_link_label'], true));
            if (in_array($field, ['why_eyebrow', 'why_heading'], true)) {
                $required = $whyActive;
            }
            if (in_array($field, ['collaboration_heading', 'collaboration_description'], true)) {
                $required = $collaborationActive;
            }
            foreach ($locales as $locale) {
                $rules[$field.'_'.$locale] ??= [Rule::requiredIf($required), 'nullable', 'string', 'max:'.$limit];
            }
        }

        return $rules + $this->imageRules();
    }

    public function attributes(): array
    {
        $labels = __('about.fields');
        foreach (AboutCompany::FIELDS as $field => $limit) {
            foreach (config('locales.supported') as $locale => $language) {
                $labels[$field.'_'.$locale] = $labels[$field].' ('.$language['label'].')';
            }
        }
        foreach (config('locales.supported') as $locale => $language) {
            $labels['why_items.*.label_'.$locale] = __('about.actions.why_item').' ('.$language['label'].')';
            $labels['about_statistics.*.label_'.$locale] = __('about.fields.statistic_label').' ('.$language['label'].')';
        }
        foreach (AboutCompany::IMAGES as $field) {
            $labels[$field] = __('about.fields.'.$field);
            $labels[$field.'_upload'] = __('about.fields.'.$field);
        }
        foreach ([
            'banner_subtitle_visible', 'introduction_visible', 'introduction_cta_visible',
            'principles_visible', 'mission_visible', 'vision_visible', 'values_visible',
            'why_visible', 'about_statistics_visible', 'collaboration_visible',
            'collaboration_primary_visible', 'collaboration_secondary_visible',
        ] as $field) {
            $labels[$field] = __('about.controls.'.$field);
        }
        $labels['why_items.*.visible'] = __('about.visible');
        $labels['about_statistics.*.value'] = __('about.fields.statistic_value');
        $labels['about_statistics.*.prefix'] = __('about.prefix');
        $labels['about_statistics.*.suffix'] = __('about.suffix');
        $labels['about_statistics.*.icon'] = __('about.fields.mission_icon');
        $labels['about_statistics.*.visible'] = __('about.visible');

        return $labels;
    }
}
