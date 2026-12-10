<?php

namespace App\Http\Requests\Backend;

use App\Models\Product;
use App\Services\MediaService;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;

abstract class ContentImageRequest extends FormRequest
{
    protected const IMAGE_FIELDS = ['image_id'];

    abstract protected function imageOwner(): ?Model;

    protected function prepareForValidation(): void
    {
        $owner = $this->imageOwner();
        foreach (static::IMAGE_FIELDS as $field) {
            if ($this->boolean('remove_'.$field) || $this->file($field.'_upload') !== null) {
                $this->merge([$field => null]);
            } elseif ($owner && ! $this->exists($field)) {
                $this->merge([$field => $owner->getAttribute($field)]);
            }
        }

        if ($owner instanceof Product && ! $this->exists('gallery')) {
            $this->merge(['gallery' => $owner->gallery->reject(
                fn ($image) => $this->boolean('gallery_remove.'.$image->id)
            )->values()->modelKeys()]);
        }
    }

    protected function imageRules(): array
    {
        $rules = [];
        foreach (static::IMAGE_FIELDS as $field) {
            $rules[$field.'_upload'] = ['nullable', ...MediaService::uploadRules()];
        }

        return $rules;
    }

    public function saveWithImages(Closure $save): mixed
    {
        return app(MediaService::class)->saveWithUploads(
            $this->validated(), static::IMAGE_FIELDS, $save
        );
    }
}
