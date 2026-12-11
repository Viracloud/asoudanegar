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

    public function authorize(): bool
    {
        return Gate::allows('update', AboutCompany::class);
    }

    public function rules(): array
    {
        $publishing = $this->boolean('is_published');
        $locales = array_keys(config('locales.supported'));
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
            'secondary_image_id' => $image,
            'cta_destination' => [Rule::requiredIf($requiresCta), 'nullable', Rule::in(AboutCompany::LINK_DESTINATIONS)],
            'statistic_visible' => ['sometimes', 'boolean'],
            'statistic_value' => [Rule::requiredIf($requiresStatistic), 'nullable', 'string', 'max:20', 'regex:/\A\p{Nd}+(?:[.,٫٬]\p{Nd}+)*\+?\z/u'],
            'overlay_destination' => [Rule::requiredIf($requiresOverlay), 'nullable', Rule::in(AboutCompany::LINK_DESTINATIONS)],
        ];

        foreach (AboutCompany::FIELDS as $field => $limit) {
            $required = ($publishing && in_array($field, AboutCompany::REQUIRED_FIELDS, true))
                || ($field === 'cta_label' && $requiresCta)
                || ($field === 'statistic_label' && $requiresStatistic)
                || ($requiresOverlay && in_array($field, ['overlay_heading', 'overlay_link_label'], true));
            foreach ($locales as $locale) {
                $rules[$field.'_'.$locale] = [Rule::requiredIf($required), 'nullable', 'string', 'max:'.$limit];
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

        return $labels;
    }
}
