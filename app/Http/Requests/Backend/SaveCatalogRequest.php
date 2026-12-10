<?php

namespace App\Http\Requests\Backend;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Services\MediaService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class SaveCatalogRequest extends ContentImageRequest
{
    protected function imageOwner(): ?Model
    {
        return $this->catalogRecord();
    }

    public function authorize(): bool
    {
        return Gate::allows('manage', $this->catalogRecord()::class);
    }

    public function rules(): array
    {
        $record = $this->catalogRecord();
        $product = $record instanceof Product;
        $publishing = $this->boolean('is_published');
        $rules = [
            'display_order' => ['required', 'integer', 'between:0,4294967295'],
            'is_published' => ['required', 'boolean'],
            'image_id' => [Rule::requiredIf($product && $publishing && $this->file('image_id_upload') === null), 'nullable', 'integer', 'min:1'],
        ];

        if ($product) {
            $rules += [
                'category_id' => [Rule::requiredIf($publishing), 'nullable', 'integer', Rule::exists('product_categories', 'id')],
                'is_featured' => ['required', 'boolean'],
                'show_on_homepage' => ['required', 'boolean'],
                'gallery' => ['sometimes', 'array', 'list', 'max:12'],
                'gallery_uploads' => ['bail', 'sometimes', 'array', 'list', 'max:12', function ($attribute, $files, $fail) {
                    $existing = $this->input('gallery');
                    if (is_array($existing) && count($existing) + count($files) > 12) {
                        $fail(__('validation.max.array', ['attribute' => __('catalog.gallery'), 'max' => 12]));
                    }
                }],
                'gallery_uploads.*' => ['required', ...MediaService::uploadRules()],
                'gallery.*' => ['required', 'integer', 'min:1', 'distinct', 'different:image_id'],
            ];
        }

        foreach (array_keys(config('locales.supported')) as $locale) {
            foreach ($record::FIELDS as $field => $limit) {
                $column = $field.'_'.$locale;
                $required = ! $product || ($publishing && ! in_array($field, Product::SPECIFICATIONS, true));
                $rules[$column] = [$required ? 'required' : 'nullable', 'string', 'max:'.$limit];
                if ($field === 'slug') {
                    $unique = Rule::unique($record->getTable(), $column);
                    $rules[$column][] = $record->exists ? $unique->ignore($record) : $unique;
                    $rules[$column][] = 'regex:/\A[\p{Ll}\p{Lo}\p{N}][\p{Ll}\p{Lo}\p{M}\p{N}]*(?:-[\p{Ll}\p{Lo}\p{N}][\p{Ll}\p{Lo}\p{M}\p{N}]*)*\z/u';
                }
            }
        }

        return $rules + $this->imageRules();
    }

    private function catalogRecord(): Product|ProductCategory
    {
        if ($this->routeIs('backend.product-categories.*')) {
            return $this->route('product_category') ?? new ProductCategory;
        }

        return $this->route('product') ?? new Product;
    }
}
