<?php

namespace App\Services;

use App\Models\AboutCompany;
use App\Models\BusinessArea;
use App\Models\HeroSlide;
use App\Models\Media;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\QualityCommitment;
use App\Models\Service;
use App\Models\Setting;
use Closure;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class MediaService
{
    public static function uploadRules(): array
    {
        return [
            'bail', 'file',
            'max:'.config('media.max_kilobytes'),
            'extensions:jpg,jpeg,png,webp',
            'mimetypes:'.implode(',', array_keys(Media::FORMATS)),
            Rule::dimensions()->maxWidth(config('media.max_width'))->maxHeight(config('media.max_height')),
        ];
    }

    public function saveWithUploads(array $attributes, array $fields, Closure $save): mixed
    {
        $uploads = [];
        foreach ($fields as $field) {
            if (isset($attributes[$field.'_upload'])) {
                $uploads[$field] = $attributes[$field.'_upload'];
            }
            unset($attributes[$field.'_upload']);
        }

        $gallery = $attributes['gallery_uploads'] ?? [];
        unset($attributes['gallery_uploads']);
        if ($uploads === [] && $gallery === []) {
            return $save($attributes);
        }

        $created = [];
        try {
            return DB::transaction(function () use ($attributes, $uploads, $gallery, $save, &$created) {
                foreach ($uploads as $field => $upload) {
                    $created[] = $image = $this->storeForField($upload, $field.'_upload');
                    $attributes[$field] = $image->id;
                }
                foreach ($gallery as $index => $upload) {
                    $created[] = $image = $this->storeForField($upload, 'gallery_uploads.'.$index);
                    $attributes['gallery'][] = $image->id;
                }

                return $save($attributes);
            });
        } catch (Throwable $failure) {
            $disk = Storage::disk('media');
            foreach ($created as $image) {
                try {
                    if (! $disk->delete($image->path)) {
                        throw new RuntimeException("Image write rollback failed for {$image->path}.");
                    }
                } catch (Throwable $cleanupFailure) {
                    report($cleanupFailure);
                }
            }

            throw $failure;
        }
    }

    private function storeForField(UploadedFile $upload, string $field): Media
    {
        try {
            return $this->store($upload, []);
        } catch (ValidationException $failure) {
            throw ValidationException::withMessages([$field => $failure->errors()['image']]);
        }
    }

    public function store(UploadedFile $upload, array $metadata): Media
    {
        $name = $upload->getClientOriginalName();
        if ($upload->getClientOriginalPath() !== $name || preg_match('/[:\p{Cc}\p{Cf}]/u', $name) !== 0) {
            throw ValidationException::withMessages(['image' => __('cms.invalid_image')]);
        }

        $mime = $upload->getMimeType();
        $format = Media::FORMATS[$mime] ?? [];
        $info = @getimagesize($upload->getPathname());

        if (! $info || $info['mime'] !== $mime || ! in_array(strtolower($upload->getClientOriginalExtension()), $format, true)) {
            throw ValidationException::withMessages(['image' => __('cms.invalid_image')]);
        }

        $image = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($upload->getPathname()),
            'image/png' => @imagecreatefrompng($upload->getPathname()),
            'image/webp' => @imagecreatefromwebp($upload->getPathname()),
        };

        if ($image === false) {
            throw ValidationException::withMessages(['image' => __('cms.invalid_image')]);
        }

        if ($mime !== 'image/jpeg') {
            imagepalettetotruecolor($image);
            imagealphablending($image, false);
            imagesavealpha($image, true);
        }

        $stream = tmpfile();
        if ($stream === false) {
            throw new RuntimeException('Could not open an image encoding stream.');
        }

        $disk = Storage::disk('media');
        $path = Str::uuid().'.'.$format[0];
        try {
            $encoded = match ($mime) {
                'image/jpeg' => imagejpeg($image, $stream, 90),
                'image/png' => imagepng($image, $stream),
                'image/webp' => imagewebp($image, $stream, 90),
            };

            $size = ftell($stream);
            if (! $encoded || $size <= 0) {
                throw new RuntimeException('Image encoding failed.');
            }
            if ($size > config('media.max_kilobytes') * 1024) {
                throw ValidationException::withMessages(['image' => __('cms.encoded_size')]);
            }

            rewind($stream);
            try {
                if (! $disk->put($path, $stream)) {
                    throw new RuntimeException('Image storage write failed.');
                }

                return Media::query()->create([
                    ...$metadata,
                    'path' => $path,
                    'original_name' => Str::substr($name, 0, 255),
                    'mime_type' => $mime,
                    'byte_size' => $size,
                    'width' => imagesx($image),
                    'height' => imagesy($image),
                ]);
            } catch (Throwable $failure) {
                if (! $disk->delete($path)) {
                    throw new RuntimeException("Image write rollback failed for {$path}.", previous: $failure);
                }
                throw $failure;
            }
        } finally {
            fclose($stream);
        }
    }

    public function delete(Media $media): void
    {
        DB::transaction(function () use ($media) {
            $locked = Media::query()->lockForUpdate()->findOrFail($media->id);
            if (Setting::query()->whereAny(Setting::BRAND_MEDIA_FIELDS, $locked->id)->exists()) {
                throw ValidationException::withMessages(['media' => __('cms.referenced_image')]);
            }
            if (Setting::query()->whereAny(Setting::BUSINESS_AREAS_MEDIA_FIELDS, $locked->id)->exists()) {
                throw ValidationException::withMessages(['media' => __('business-areas.referenced_image')]);
            }
            if (HeroSlide::query()->referencesImage($locked->id)->exists()) {
                throw ValidationException::withMessages(['media' => __('hero.referenced_image')]);
            }
            if (AboutCompany::query()->referencesImage($locked->id)->exists()) {
                throw ValidationException::withMessages(['media' => __('about.referenced_image')]);
            }
            if (BusinessArea::query()->referencesImage($locked->id)->exists()) {
                throw ValidationException::withMessages(['media' => __('business-areas.referenced_image')]);
            }

            if (QualityCommitment::query()->where('image_id', $locked->id)->exists()) {
                throw ValidationException::withMessages(['media' => __('quality.referenced_image')]);
            }
            if (Service::query()->referencesImage($locked->id)->exists()) {
                throw ValidationException::withMessages(['media' => __('services.referenced_image')]);
            }

            if (ProductCategory::query()->where('image_id', $locked->id)->exists()
                || Product::query()->where('image_id', $locked->id)
                    ->orWhereHas('gallery', fn ($gallery) => $gallery->whereKey($locked->id))->exists()) {
                throw ValidationException::withMessages(['media' => __('cms.referenced_image')]);
            }

            $locked->forceFill(['deletion_started_at' => $locked->deletion_started_at ?? now()])->save();
        });

        $disk = Storage::disk('media');

        try {
            $deleted = $disk->delete($media->path);
        } catch (\League\Flysystem\UnableToDeleteFile $failure) {
            report($failure);
            $deleted = false;
        }

        if (! $deleted) {
            throw ValidationException::withMessages(['media' => __('cms.deletion_retry')]);
        }

        $media->delete();
    }

    public function image(Media $media, bool $public = false): StreamedResponse
    {
        $disk = Storage::disk('media');
        abort_if($media->deletion_started_at || ! $disk->exists($media->path), 404);

        return $disk->response($media->path, $media->path, [
            'Content-Type' => $media->mime_type,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => $public ? 'no-cache' : 'private, no-store',
        ]);
    }
}
