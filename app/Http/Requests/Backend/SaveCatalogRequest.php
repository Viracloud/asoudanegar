<?php

namespace App\Http\Requests\Backend;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class SaveCatalogRequest extends FormRequest
{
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
            'image_id' => [Rule::requiredIf($product && $publishing), 'nullable', 'integer', 'min:1'],
        ];

        if ($product) {
            $rules += [
                'category_id' => [Rule::requiredIf($publishing), 'nullable', 'integer', Rule::exists('product_categories', 'id')],
                'is_featured' => ['required', 'boolean'],
                'show_on_homepage' => ['required', 'boolean'],
                'gallery' => ['sometimes', 'array', 'list', 'max:12'],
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

        return $rules;
    }

    private function catalogRecord(): Product|ProductCategory
    {
        if ($this->routeIs('backend.product-categories.*')) {
            return $this->route('product_category') ?? new ProductCategory;
        }

        return $this->route('product') ?? new Product;
    }
}
