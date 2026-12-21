<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\AboutCompany;
use App\Models\BusinessArea;
use App\Models\Media;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\QualityCommitment;
use App\Models\Service;
use App\Models\Setting;
use App\Services\PublicHero;
use App\Services\PublicNavigation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(PublicNavigation $publicNavigation, PublicHero $publicHero): View
    {
        $about = AboutCompany::query()->published()->with('primaryImage')->first();
        $aboutCta = in_array($about?->cta_destination, AboutCompany::LINK_DESTINATIONS, true)
            ? route($about->cta_destination, ['locale' => app()->getLocale()])
            : null;
        $slides = $publicHero->slides(app()->getLocale());
        if (app()->isLocal() && count($slides) === 1) {
            $slides = array_merge($slides, array_fill(0, 2, $slides[0]));
        }

        $areas = BusinessArea::query()->published()->where('show_on_homepage', true)->with('primaryImage')->ordered()->get();

        $services = Service::query()->published()->where('show_on_homepage', true)->with('image')->ordered()->limit(3)->get();

        $products = Product::query()->published()->where('show_on_homepage', true)
            ->with(['image', 'category'])->orderByDesc('is_featured')->ordered()->limit(6)->get();
        $updates = $this->homepageUpdates($areas, $services, $products);

        if (app()->isLocal() && $products->count() === 1 && $products->first()->slug_en === 'design-preview-sample-item') {
            $products = $products->concat(array_fill(0, 3, $products->first()));
        }

        $context = $this->siteContext($publicNavigation);
        $qualityItems = $context['settings']->quality_visible
            ? QualityCommitment::query()->published()->ordered()->with('image')->get()
            : collect();

        return view('frontend.home.index', $context + compact('about', 'aboutCta', 'slides', 'areas', 'services', 'products', 'qualityItems', 'updates'));
    }

    private function homepageUpdates(Collection $areas, Collection $services, Collection $products): array
    {
        $locale = app()->getLocale();
        $sources = [
            [$areas, 'title', 'primaryImage', 'business-areas', __('frontend.activities')],
            [$services, 'title', 'image', 'services', __('services.title')],
            [$products, 'name', 'image', 'products', __('catalog.products')],
        ];
        $updates = [];

        foreach ($sources as [$records, $titleField, $imageRelation, $routeGroup, $category]) {
            foreach ($records as $record) {
                $title = $record->localized($titleField);
                $slug = $record->localized('slug');
                if (blank($title) || blank($slug)) {
                    continue;
                }

                $updates[] = [
                    'title' => $title,
                    'category' => $category,
                    'updatedAt' => $record->updated_at,
                    'href' => route('frontend.'.$routeGroup.'.show', ['locale' => $locale, 'slug' => $slug]),
                    'image' => $record->$imageRelation,
                    'imageRoute' => 'frontend.'.$routeGroup.'.image',
                ];
            }
        }

        return collect($updates)->sortByDesc('updatedAt')->take(3)->values()->map(function (array $update) use ($locale) {
            $image = $update['image'];
            $update['image'] = $image && Storage::disk('media')->exists($image->path) ? [
                'src' => route($update['imageRoute'], ['locale' => $locale, 'media' => $image]),
                'width' => $image->width,
                'height' => $image->height,
                'alt' => $image->alt() ?? '',
                'position' => max(0, min(100, (int) ($image->focal_x ?? 50))).'% '.max(0, min(100, (int) ($image->focal_y ?? 50))).'%',
            ] : null;

            return $update;
        })->all();
    }

    public function about(PublicNavigation $publicNavigation): View
    {
        $about = AboutCompany::query()->published()->with([
            'primaryImage', 'secondaryImage', 'bannerImage', 'collaborationImage',
        ])->firstOrFail();

        foreach (['primaryImage', 'secondaryImage', 'bannerImage', 'collaborationImage'] as $relation) {
            $image = $about->getRelation($relation);
            if ($image && ($image->deletion_started_at || ! Storage::disk('media')->exists($image->path))) {
                $about->setRelation($relation, null);
            }
        }

        $locale = app()->getLocale();
        $whyItems = collect($about->why_items ?? [])->filter(
            fn ($item): bool => is_array($item) && ! empty($item['visible']) && filled($item['label_'.$locale] ?? null)
        )->values();
        $statistics = collect($about->about_statistics ?? [])->filter(
            fn ($item): bool => is_array($item) && ! empty($item['visible'])
                && filled($item['value'] ?? null)
                && filled($item['label_'.$locale] ?? null)
        )->map(function (array $item): array {
            $item['icon'] = in_array($item['icon'] ?? null, AboutCompany::ICONS, true) ? $item['icon'] : 'globe';

            return $item;
        })->values();
        $principles = collect(['mission', 'vision', 'values'])->filter(
            fn (string $field): bool => $about->principles_visible
                && $about->{$field.'_visible'}
                && filled($about->localized($field))
        )->map(fn (string $field): array => [
            'field' => $field,
            'title' => $about->localized($field.'_title') ?: __('about.fields.'.$field),
            'description' => $about->localized($field),
            'icon' => in_array($about->{$field.'_icon'}, AboutCompany::ICONS, true)
                ? $about->{$field.'_icon'}
                : 'diamond',
        ])->values();

        $bannerTitle = $about->localized('banner_title') ?: __('about.title');
        $pageSubtitle = $about->banner_subtitle_visible ? $about->localized('banner_subtitle') : null;
        $collaborationImage = $about->collaborationImage ?? $about->secondaryImage;
        $collaborationButtons = [];
        foreach (['primary', 'secondary'] as $button) {
            $label = $about->localized('collaboration_'.$button.'_label');
            $destination = $about->{'collaboration_'.$button.'_destination'};
            if ($about->{'collaboration_'.$button.'_visible'} && filled($label)
                && in_array($destination, AboutCompany::COLLABORATION_LINK_DESTINATIONS, true)) {
                $collaborationButtons[] = [
                    'label' => $label,
                    'destination' => route($destination, ['locale' => $locale]),
                    'style' => $button,
                ];
            }
        }
        $introCta = $about->introduction_cta_visible
            && $about->cta_destination === 'frontend.contact'
            && filled($about->localized('cta_label'))
                ? route('frontend.contact', ['locale' => $locale])
                : null;
        $context = $this->siteContext($publicNavigation);

        return view('frontend.about.index', $context + [
            'about' => $about,
            'pageRoute' => AboutCompany::PAGE_ROUTE,
            'pageTitle' => $bannerTitle,
            'pageCover' => $this->pageCover(
                $context['settings'], 'about', $bannerTitle, $pageSubtitle, [],
                $about->bannerImage, 'frontend.about.image'
            ),
            'aboutSections' => [
                'introduction' => $about->introduction_visible,
                'principles' => $principles->isNotEmpty(),
                'why' => $about->why_visible && $about->secondaryImage && filled($about->localized('why_heading')) && $whyItems->isNotEmpty(),
                'statistics' => $about->about_statistics_visible && $statistics->isNotEmpty(),
                'collaboration' => $about->collaboration_visible && $collaborationImage
                    && filled($about->localized('collaboration_heading'))
                    && filled($about->localized('collaboration_description')),
            ],
            'principles' => $principles,
            'whyItems' => $whyItems,
            'statistics' => $statistics,
            'collaborationImage' => $collaborationImage,
            'collaborationButtons' => $collaborationButtons,
            'introCta' => $introCta,
            'seoTitle' => $about->localized('seo_title'),
            'seoDescription' => $about->localized('seo_description'),
            'publishedParameters' => array_fill_keys(array_keys(config('locales.supported')), []),
        ]);
    }

    public function contact(PublicNavigation $navigation, Request $request): Response
    {
        $context = $this->siteContext($navigation);
        $pageTitle = $context['settings']->localized('contact_heading') ?: __('contact.title');
        $intro = $context['settings']->localized('contact_intro');
        $introOnCover = $context['settings']->contact_intro_visible;
        $retryInput = $request->session()->pull('contact_retry_input');

        return response()->view('frontend.pages.contact.index', $context + [
            'pageRoute' => 'frontend.contact',
            'pageTitle' => $pageTitle,
            'pageCover' => $this->pageCover($context['settings'], 'contact', $pageTitle, $introOnCover ? $intro : null),
            'formIntro' => ! $introOnCover && filled($intro) ? $intro : __('contact.send_intro'),
            'contactGroups' => collect($context['footerContactLinks'])->groupBy('icon'),
            'contactSocials' => array_filter($context['socialLinks'], fn (array $link) => filled($link['href'] ?? null)),
            'businessHours' => $context['settings']->localized('business_hours'),
            'formValues' => $retryInput === null ? [] : Crypt::decrypt($retryInput),
            'publishedParameters' => array_fill_keys(array_keys(config('locales.supported')), []),
        ])->header('Cache-Control', 'private, no-store');
    }

    public function businessAreas(PublicNavigation $navigation): View
    {
        $context = $this->siteContext($navigation);
        $areas = BusinessArea::query()->published()->with('primaryImage')->ordered()->paginate(12);
        $settings = $context['settings']->load(['businessAreasIntroImage', 'businessAreasCollaborationImage']);
        $pageTitle = $context['settings']->localized('activities_heading') ?: __('business-areas.title');
        $pageSubtitle = $context['settings']->activities_intro_visible
            ? $context['settings']->localized('activities_intro')
            : null;

        return view('frontend.pages.business-areas.index', $context + [
            'areas' => $areas,
            'businessAreasIntroductionReady' => $settings->businessAreasIntroductionReady(),
            'businessAreasCollaborationReady' => $settings->businessAreasCollaborationReady(),
            'businessAreasCollaborationImage' => $settings->availableBusinessAreasCollaborationImage(),
            'pageRoute' => BusinessArea::PAGE_ROUTE,
            'pageTitle' => $pageTitle,
            'pageCover' => $this->pageCover($context['settings'], 'business-areas', $pageTitle, $pageSubtitle),
            'publishedParameters' => array_fill_keys(array_keys(config('locales.supported')), []),
        ]);
    }

    public function businessArea(string $locale, string $slug, PublicNavigation $navigation): View
    {
        $area = BusinessArea::query()->published()->where('slug_'.$locale, $slug)
            ->with(['primaryImage', 'secondaryImage'])->firstOrFail();
        abort_unless($area->localized('slug', $locale) === $slug, 404);
        $context = $this->siteContext($navigation);
        $pageTitle = $area->localized('title', $locale) ?: __('business-areas.title');
        $sectionTitle = $context['settings']->localized('activities_heading') ?: __('business-areas.title');
        $publishedAreas = BusinessArea::query()->published()->ordered()->get([
            'id', 'title_'.$locale, 'slug_'.$locale,
        ]);
        $settings = $context['settings']->load('businessAreasCollaborationImage');
        $collaborationVisible = $settings->businessAreasCollaborationReady($locale);
        $collaborationImage = $collaborationVisible ? $settings->availableBusinessAreasCollaborationImage() : null;
        $contactLinks = array_values(array_filter(
            $context['contactLinks'],
            static fn (array $link): bool => str_starts_with($link['href'], 'tel:')
                || str_starts_with($link['href'], 'mailto:'),
        ));
        $parameters = [];
        foreach (array_keys(config('locales.supported')) as $code) {
            $parameters[$code] = ['slug' => $area->localized('slug', $code)];
        }

        return view('frontend.pages.business-areas.show', $context + [
            'area' => $area,
            'publishedAreas' => $publishedAreas,
            'businessAreaContactLinks' => $contactLinks,
            'businessAreasCollaborationVisible' => $collaborationVisible,
            'businessAreasCollaborationImage' => $collaborationImage,
            'pageRoute' => 'frontend.business-areas.show',
            'pageTitle' => $pageTitle,
            'pageCover' => $this->pageCover($context['settings'], 'business-areas', $pageTitle, null, [[
                'label' => $sectionTitle,
                'url' => route('frontend.business-areas.index', ['locale' => $locale]),
            ]]),
            'publishedParameters' => $parameters,
        ]);
    }

    public function services(PublicNavigation $navigation): View
    {
        $context = $this->siteContext($navigation);
        $pageTitle = $context['settings']->localized('services_heading') ?: __('services.title');
        $pageSubtitle = $context['settings']->services_intro_visible
            ? $context['settings']->localized('services_intro')
            : null;

        return view('frontend.pages.services.index', $context + [
            'services' => Service::query()->published()->with('image')->ordered()->paginate(12),
            'pageRoute' => Service::PAGE_ROUTE,
            'pageTitle' => $pageTitle,
            'pageCover' => $this->pageCover($context['settings'], 'services', $pageTitle, $pageSubtitle),
            'publishedParameters' => array_fill_keys(array_keys(config('locales.supported')), []),
        ]);
    }

    public function service(string $locale, string $slug, PublicNavigation $navigation): View
    {
        $service = Service::query()->published()->where('slug_'.$locale, $slug)->with('image')->firstOrFail();
        abort_unless($service->localized('slug', $locale) === $slug, 404);

        $parameters = [];
        foreach (array_keys(config('locales.supported')) as $code) {
            $translatedSlug = $service->localized('slug', $code);
            if ($translatedSlug !== null) {
                $parameters[$code] = ['slug' => $translatedSlug];
            }
        }

        $context = $this->siteContext($navigation);
        $pageTitle = $service->localized('title', $locale) ?: __('services.title');
        $sectionTitle = $context['settings']->localized('services_heading') ?: __('services.title');

        return view('frontend.pages.services.show', $context + [
            'service' => $service,
            'publishedServices' => Service::query()->published()->ordered()->where('slug_'.$locale, '<>', '')
                ->get(['id', 'title_'.$locale, 'slug_'.$locale]),
            'servicesHeading' => $sectionTitle,
            'pageRoute' => 'frontend.services.show',
            'pageTitle' => $pageTitle,
            'pageCover' => $this->pageCover($context['settings'], 'services', $pageTitle, null, [[
                'label' => $sectionTitle,
                'url' => route('frontend.services.index', ['locale' => $locale]),
            ]]),
            'publishedParameters' => $parameters,
        ]);
    }

    public function products(Request $request, string $locale, PublicNavigation $navigation): View
    {
        $search = $request->string('search', '', strict: true)->trim()->limit(160, '')->toString();
        $slug = $request->string('category', '', strict: true)->trim()->toString();
        $locales = array_keys(config('locales.supported'));
        $categories = ProductCategory::query()->published()->with('image')->ordered()->get();
        $category = $categories->first(fn (ProductCategory $record) => $record->localized('slug', $locale) === $slug);
        $searchParameters = $search === '' ? [] : ['search' => $search];
        $filters = $searchParameters + ($slug === '' ? [] : ['category' => $slug]);
        $products = Product::query()->published()->search($search, $locales)
            ->when($slug !== '', fn ($query) => $query->where('category_id', $category?->id))
            ->with(['image', 'category'])->ordered()->paginate(12)->appends($filters);

        $parameters = [];
        $languageParameters = [];
        foreach ($locales as $code) {
            $parameters[$code] = $category ? ['category' => $category->localized('slug', $code)] : [];
            $languageParameters[$code] = $parameters[$code] + $searchParameters;
        }

        $context = $this->siteContext($navigation);
        $listingTitle = $context['settings']->localized('products_heading') ?: __('catalog.products');
        $pageTitle = $category?->localized('name', $locale) ?: $listingTitle;
        $pageSubtitle = ! $category && $context['settings']->products_intro_visible
            ? $context['settings']->localized('products_intro')
            : null;

        return view('frontend.pages.products.index', $context
            + compact('products', 'category', 'categories', 'search') + [
                'hasFilters' => $filters !== [],
                'languageParameters' => $languageParameters,
                'pageRoute' => Product::PAGE_ROUTE,
                'pageTitle' => $pageTitle,
                'pageCover' => $this->pageCover($context['settings'], 'products', $listingTitle, $pageSubtitle),
                'publishedParameters' => $parameters,
            ]);
    }

    public function product(string $locale, string $slug, PublicNavigation $navigation): View
    {
        $product = Product::query()->published()->where('slug_'.$locale, $slug)
            ->with(['image', 'gallery', 'category'])->firstOrFail();
        abort_unless($product->localized('slug', $locale) === $slug, 404);

        $parameters = [];
        foreach (array_keys(config('locales.supported')) as $code) {
            $parameters[$code] = ['slug' => $product->localized('slug', $code)];
        }

        $context = $this->siteContext($navigation);
        $listingTitle = $context['settings']->localized('products_heading') ?: __('catalog.products');
        $ancestors = [[
            'label' => $listingTitle,
            'url' => route('frontend.products.index', ['locale' => $locale]),
        ]];
        $category = $product->category;
        if ($category?->is_published && filled($category->localized('name', $locale)) && filled($category->localized('slug', $locale))) {
            $ancestors[] = [
                'label' => $category->localized('name', $locale),
                'url' => route('frontend.products.index', [
                    'locale' => $locale,
                    'category' => $category->localized('slug', $locale),
                ]),
            ];
        }
        $pageTitle = $product->localized('name', $locale) ?: $listingTitle;

        return view('frontend.pages.products.show', $context + [
            'product' => $product,
            'pageRoute' => 'frontend.products.show',
            'pageTitle' => $pageTitle,
            'pageCover' => $this->pageCover($context['settings'], 'products', $pageTitle, null, $ancestors),
            'publishedParameters' => $parameters,
        ]);
    }

    private function siteContext(PublicNavigation $publicNavigation): array
    {
        $settings = Setting::current();
        $companyName = $settings->localized('company_name') ?? __('common.brand');
        $theme = in_array($settings->brand_preset, Setting::BRAND_PRESETS, true)
            ? $settings->brand_preset
            : 'navy-gold';
        $directContactLinks = [];

        foreach (['phone_primary', 'phone_secondary'] as $field) {
            if ($phone = $settings->$field) {
                $directContactLinks[$field] = ['label' => $phone, 'href' => 'tel:'.preg_replace('/[^0-9+]/', '', $phone), 'dir' => 'ltr', 'icon' => 'phone'];
            }
        }

        if ($settings->email) {
            $directContactLinks['email'] = ['label' => $settings->email, 'href' => 'mailto:'.$settings->email, 'dir' => 'ltr', 'icon' => 'email'];
        }

        $topbarLinks = array_filter([
            'phone' => $directContactLinks['phone_primary'] ?? $directContactLinks['phone_secondary'] ?? null,
            'email' => $directContactLinks['email'] ?? null,
        ]);
        $contactLinks = array_values($directContactLinks);
        $footerContactLinks = $contactLinks;
        $footerMapLink = null;
        $socialLinks = [
            'facebook' => ['label' => 'Facebook'],
            'instagram' => ['label' => 'Instagram'],
            'tiktok' => ['label' => 'TikTok'],
            'x' => ['label' => 'X'],
        ];

        $whatsappUrl = Setting::whatsappUrl($settings->whatsapp);
        if ($whatsappUrl) {
            $socialLinks['whatsapp'] = [
                'label' => __('cms.attributes.whatsapp'),
                'href' => $whatsappUrl,
            ];
            $contactLinks[] = $socialLinks['whatsapp'];
        }

        foreach (Setting::URL_FIELDS as $field) {
            $url = $settings->$field;

            if ($field === 'map_url' && (! $settings->contact_map_verified || ! Setting::isMapUrl($url))) {
                continue;
            }

            if (Str::isUrl($url, ['http', 'https'])) {
                $link = ['label' => $field === 'map_url' ? __('contact.map') : __('cms.attributes.'.$field), 'href' => $url];
                $contactLinks[] = $link;

                if (in_array($field, Setting::SOCIAL_URL_FIELDS, true)) {
                    $network = Str::beforeLast($field, '_url');
                    $label = match ($network) {
                        'linkedin' => 'LinkedIn',
                        'youtube' => 'YouTube',
                        default => $link['label'],
                    };
                    $socialLinks[$network] = ($socialLinks[$network] ?? ['label' => $label]) + $link;
                } elseif ($field === 'map_url') {
                    $footerMapLink = $link;
                } else {
                    $footerContactLinks[] = $link + ['icon' => 'website'];
                }
            }
        }

        $address = $settings->localized('address');

        $locale = app()->getLocale();
        $brandLogo = $settings->brandLogo($locale);
        $footerLogo = $settings->footer_company_visible ? $settings->brandLogo($locale, dark: true) : null;
        $hasContact = $settings->footer_contact_visible && (bool) ($address || $footerMapLink || $footerContactLinks || $settings->localized('business_hours'));
        $navigation = $publicNavigation->header($locale, $hasContact);
        $footerMenu = $settings->footer_quick_visible ? $publicNavigation->footer($locale, $hasContact) : [];
        $footerBusiness = [];

        if ($settings->footer_business_visible) {
            $footerBusiness = array_merge(
                $this->footerDestinations(BusinessArea::query(), 'frontend.business-areas.show', $locale),
                $this->footerDestinations(Service::query(), 'frontend.services.show', $locale),
            );
            $footerBusiness = array_slice($footerBusiness, 0, 4);
        }

        return compact('settings', 'companyName', 'theme', 'brandLogo', 'footerLogo', 'address', 'contactLinks', 'topbarLinks', 'socialLinks', 'navigation', 'hasContact', 'footerMenu', 'footerBusiness', 'footerContactLinks', 'footerMapLink');
    }

    private function pageCover(
        Setting $settings,
        string $module,
        string $title,
        ?string $subtitle,
        array $ancestors = [],
        ?Media $dedicatedImage = null,
        ?string $dedicatedRoute = null,
    ): array {
        $candidates = [];
        if ($dedicatedImage && $dedicatedRoute) {
            $candidates[] = [$dedicatedImage, $dedicatedRoute, ['media' => $dedicatedImage]];
        }

        [$coverRelation, $coverKind] = match ($module) {
            'business-areas' => ['businessAreasCover', 'business-areas-cover'],
            'services' => ['servicesCover', 'services-cover'],
            'products' => ['productsCover', 'products-cover'],
            'contact' => ['contactCover', 'contact-cover'],
            default => [null, null],
        };

        if ($coverRelation && ($moduleCover = $settings->{$coverRelation})) {
            $candidates[] = [$moduleCover, 'frontend.branding.image', ['kind' => $coverKind]];
        }
        if ($settings->pageCover) {
            $candidates[] = [$settings->pageCover, 'frontend.branding.image', ['kind' => 'page-cover']];
        }

        $breadcrumbs = [[
            'label' => __('frontend.home'),
            'url' => route('frontend.home', ['locale' => app()->getLocale()]),
        ], ...$ancestors, ['label' => $title]];

        return [
            'title' => $title,
            'subtitle' => filled($subtitle) ? $subtitle : null,
            'image' => $this->coverImage($candidates),
            'breadcrumbs' => $breadcrumbs,
        ];
    }

    private function coverImage(array $candidates): ?array
    {
        foreach ($candidates as [$media, $routeName, $parameters]) {
            if (! $media instanceof Media || $media->deletion_started_at
                || ! Storage::disk('media')->exists($media->path)) {
                continue;
            }

            return [
                'src' => route($routeName, ['locale' => app()->getLocale()] + $parameters),
                'width' => $media->width,
                'height' => $media->height,
                'focal_x' => max(0, min(100, (int) ($media->focal_x ?? 50))),
                'focal_y' => max(0, min(100, (int) ($media->focal_y ?? 50))),
            ];
        }

        $fallback = 'assets/frontend/images/industry-1200.jpg';
        if (! is_file(public_path($fallback))) {
            return null;
        }

        $srcset = '';
        if (is_file(public_path('assets/frontend/images/industry-600.jpg'))) {
            $srcset = asset('assets/frontend/images/industry-600.jpg').' 600w, ';
        }

        return [
            'src' => asset($fallback),
            'srcset' => $srcset.asset($fallback).' 1200w',
            'width' => 1200,
            'height' => 800,
            'focal_x' => 50,
            'focal_y' => 50,
            'caption' => __('frontend.photo_caption'),
        ];
    }

    private function footerDestinations(Builder $query, string $route, string $locale): array
    {
        $title = 'title_'.$locale;
        $slug = 'slug_'.$locale;

        return $query->published()->ordered()->get([$title, $slug])
            ->filter(fn ($record) => filled($record->$title) && filled($record->$slug))
            ->map(fn ($record) => [
                'label' => $record->$title,
                'href' => route($route, ['locale' => $locale, 'slug' => $record->$slug]),
            ])->all();
    }
}
