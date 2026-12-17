<?php

namespace App\Services;

use App\Models\HeroSlide;
use App\Models\Media;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class HeroSlideEditor
{
    public function save(?HeroSlide $slide, array $attributes, bool $publish): void
    {
        DB::transaction(function () use ($slide, $attributes, $publish) {
            $ids = array_filter(array_intersect_key($attributes, array_flip(HeroSlide::IMAGE_FIELDS)));
            $media = Media::query()->available()->whereKey(array_values($ids))->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            foreach ($ids as $field => $id) {
                $image = $media->get($id);
                if (! $image || ($publish && ! Storage::disk('media')->exists($image->path))) {
                    throw ValidationException::withMessages([$field => __('cms.unavailable_image')]);
                }
            }

            // Lock in the same order as branding writes. The singleton serializes slot allocation.
            Setting::query()->lockForUpdate()->findOrFail(Setting::ID);
            $record = $slide ? HeroSlide::query()->lockForUpdate()->findOrFail($slide->id) : new HeroSlide;
            $slot = $publish ? ($record->publication_slot ?? $this->availableSlot()) : null;

            $resettableFields = array_diff($record->getFillable(), HeroSlide::VISIBILITY_FIELDS);
            $record->fill(array_replace(array_fill_keys($resettableFields, null), $attributes));
            $record->forceFill(['publication_slot' => $slot])->save();
        }, 3);
    }

    private function availableSlot(): int
    {
        $used = HeroSlide::query()->published()->lockForUpdate()->pluck('publication_slot')->all();
        $slots = array_diff(HeroSlide::SLOTS, $used);
        if ($slots === []) {
            throw ValidationException::withMessages(['publish' => __('hero.limit_reached')]);
        }

        return reset($slots);
    }
}
