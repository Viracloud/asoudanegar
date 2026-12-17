<?php

namespace App\Services;

use App\Models\HeroSlide;
use App\Models\Media;
use Illuminate\Support\Facades\Storage;

class PublicHero
{
    public function __construct(private PublicNavigation $navigation, private RichTextSanitizer $richTextSanitizer) {}

    public function slides(string $locale): array
    {
        $images = $locale === 'en' ? ['desktopImage', 'mobileImage', 'englishImage'] : ['desktopImage', 'mobileImage'];
        $slides = HeroSlide::query()->published()->ordered()->with($images)->get();
        $presentation = [];

        foreach ($slides as $slide) {
            $english = $locale === 'en' ? $this->image($slide->englishImage, $locale) : null;
            $desktop = $english ?? $this->image($slide->desktopImage, $locale);
            if ($desktop === null) {
                continue;
            }

            $links = [];
            foreach (['primary', 'secondary'] as $cta) {
                $label = $slide->localized($cta.'_label', $locale);
                $href = $this->navigation->resolve($slide->{$cta.'_type'} ?? '', $slide->{$cta.'_destination'} ?? '', $locale);
                if ($label && $href) {
                    $links[] = ['label' => $label, 'href' => $href, 'variant' => $cta];
                }
            }

            $presentation[] = [
                'headline' => $slide->localized('headline', $locale),
                'subtitle' => $slide->subtitle_visible ? $slide->localized('subtitle', $locale) : null,
                'description' => $slide->description_visible
                    ? $this->richTextSanitizer->sanitize($slide->localized('description', $locale) ?? '')
                    : '',
                'desktop' => $desktop,
                'mobile' => $english === null ? $this->image($slide->mobileImage, $locale) : null,
                'mirror_image' => $locale === 'en' && $english === null,
                'alignment' => in_array($slide->alignment, HeroSlide::ALIGNMENTS, true) ? $slide->alignment : 'start',
                'overlay' => max(60, min(90, $slide->overlay)),
                'links' => $links,
            ];
        }

        return $presentation;
    }

    private function image(?Media $image, string $locale): ?array
    {
        if (! $image || ! Storage::disk('media')->exists($image->path)) {
            return null;
        }

        return [
            'src' => route('frontend.hero.image', ['locale' => $locale, 'media' => $image]),
            'width' => $image->width,
            'height' => $image->height,
            'alt' => $image->alt() ?? '',
            'position' => max(0, min(100, (int) ($image->focal_x ?? 50))).'% '.max(0, min(100, (int) ($image->focal_y ?? 50))).'%',
        ];
    }
}
