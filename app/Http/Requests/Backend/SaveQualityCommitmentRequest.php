<?php

namespace App\Http\Requests\Backend;

use App\Models\QualityCommitment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class SaveQualityCommitmentRequest extends ContentImageRequest
{
    protected function imageOwner(): ?Model
    {
        return $this->route('item');
    }

    public function authorize(): bool
    {
        return Gate::allows('manage', QualityCommitment::class);
    }

    public function rules(): array
    {
        $publishing = $this->boolean('is_published');
        $certificate = $this->boolean('is_certificate');

        $rules = [
            'display_order' => ['required', 'integer', 'between:0,4294967295'],
            'is_published' => ['required', 'boolean'],
            'is_certificate' => ['required', 'boolean'],
            'image_id' => ['nullable', 'integer'],
            'certificate_approved' => [Rule::excludeIf(! $certificate), Rule::requiredIf($publishing), $publishing ? 'accepted' : 'boolean'],
            'certificate_evidence' => [Rule::excludeIf(! $certificate), Rule::requiredIf($publishing), 'nullable', 'string', 'max:2000'],
        ];

        foreach (array_keys(config('locales.supported')) as $locale) {
            foreach (QualityCommitment::FIELDS as $field => $limit) {
                $rules[$field.'_'.$locale] = [Rule::requiredIf($publishing), 'nullable', 'string', 'max:'.$limit];
            }
        }

        return $rules + $this->imageRules();
    }

    public function attributes(): array
    {
        $attributes = [
            'display_order' => __('services.display_order'),
            'is_published' => __('services.is_published'),
            'is_certificate' => __('quality.is_certificate'),
            'image_id' => __('quality.optional_image'),
            'image_id_upload' => __('quality.optional_image'),
            'certificate_approved' => __('quality.certificate_approved'),
            'certificate_evidence' => __('quality.certificate_evidence'),
        ];

        foreach (config('locales.supported') as $locale => $language) {
            $attributes['title_'.$locale] = __('quality.item_title').' ('.$language['label'].')';
            $attributes['description_'.$locale] = __('quality.description').' ('.$language['label'].')';
        }

        return $attributes;
    }
}
