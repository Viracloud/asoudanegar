<?php

namespace App\Services;

use App\Models\AboutCompany;
use App\Models\BusinessArea;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Product;
use App\Models\QualityCommitment;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class PublicNavigation
{
    public const HOME_ROUTE = 'frontend.home';

    public const ROUTES = [self::HOME_ROUTE, AboutCompany::PAGE_ROUTE, BusinessArea::PAGE_ROUTE, Service::PAGE_ROUTE, Product::PAGE_ROUTE, 'frontend.contact'];

    public const ANCHORS = ['activities', 'quality', 'contact', 'site-footer'];

    public const TYPES = ['route', 'anchor', 'external'];

    public function resolve(string $type, string $destination, string $locale, bool $validateOnly = false): ?string
    {
        if ($type === 'anchor' && $destination === 'contact') {
            return route('frontend.contact', ['locale' => $locale]).'#contact';
        }

        return match ($type) {
            'route' => match ($destination) {
                self::HOME_ROUTE => $this->home($locale),
                'frontend.contact' => route('frontend.contact', ['locale' => $locale]),
                AboutCompany::PAGE_ROUTE => $validateOnly || AboutCompany::query()->published()->exists()
                    ? route(AboutCompany::PAGE_ROUTE, ['locale' => $locale])
                    : null,
                BusinessArea::PAGE_ROUTE => $validateOnly || BusinessArea::query()->published()->exists()
                    ? route(BusinessArea::PAGE_ROUTE, ['locale' => $locale])
                    : null,
                Service::PAGE_ROUTE => $validateOnly || Service::query()->published()->exists()
                    ? route(Service::PAGE_ROUTE, ['locale' => $locale])
                    : null,
                Product::PAGE_ROUTE => $validateOnly || Product::query()->published()->exists()
                    ? route(Product::PAGE_ROUTE, ['locale' => $locale])
                    : null,
                default => null,
            },
            'anchor' => in_array($destination, self::ANCHORS, true) && ($destination !== 'quality' || $validateOnly || (Setting::current()->quality_visible && QualityCommitment::query()->published()->exists()))
                && ($home = $this->home($locale))
                ? $home.'#'.$destination
                : null,
            'external' => $this->isExternalUrl($destination) ? $destination : null,
            default => null,
        };
    }

    public function header(string $locale, bool $hasContact): array
    {
        return $this->menu(Menu::HEADER, $locale, $hasContact) ?? $this->fallback($locale);
    }

    public function footer(string $locale, bool $hasContact): array
    {
        return $this->menu(Menu::FOOTER, $locale, $hasContact) ?? [];
    }

    private function menu(string $location, string $locale, bool $hasContact): ?array
    {
        $menu = Menu::query()->where('location', $location)->first();

        if (! $menu) {
            return null;
        }

        if (! $menu->is_active) {
            return [];
        }

        $items = $menu->items()->where('is_active', true)->ordered()->get()->groupBy('parent_id');
        $nav = [];

        foreach ($items->get('', []) as $item) {
            $entry = $this->entry($item, $locale, $hasContact);
            if (! $entry) {
                continue;
            }

            foreach ($items->get($item->id, []) as $child) {
                if ($link = $this->entry($child, $locale, $hasContact)) {
                    $entry['children'][] = $link;
                }
            }

            $nav[] = $entry;
        }

        return $nav;
    }

    private function home(string $locale): ?string
    {
        $route = Route::getRoutes()->getByName(self::HOME_ROUTE);

        if (! $route || ! in_array('GET', $route->methods(), true) || $route->parameterNames() !== ['locale']) {
            return null;
        }

        return route(self::HOME_ROUTE, ['locale' => $locale]);
    }

    private function isExternalUrl(string $url): bool
    {
        if (preg_match('~[\x00-\x20\x7f]~', $url) || str_contains($url, '\\') || ! Str::isUrl($url, ['http', 'https'])) {
            return false;
        }

        $parts = parse_url($url);

        return $parts && ! empty($parts['host']) && ! isset($parts['user']) && ! isset($parts['pass']);
    }

    private function entry(MenuItem $item, string $locale, bool $hasContact): ?array
    {
        $label = $item->label($locale);
        $href = $this->resolve($item->link_type, $item->destination, $locale);

        if ($label === '' || ! $href || ($item->link_type === 'anchor' && $item->destination === 'site-footer' && ! $hasContact)) {
            return null;
        }

        return $this->link($item->id, $label, $item->link_type, $item->destination, $href, $item->new_window, $item->is_cta);
    }

    private function fallback(string $locale): array
    {
        $home = $this->home($locale);
        if (! $home) {
            return [];
        }

        $links = [
            $this->link('home', __('frontend.home'), 'route', self::HOME_ROUTE, $home),
            ($activities = $this->resolve('route', BusinessArea::PAGE_ROUTE, $locale))
                ? $this->link('activities', __('frontend.activities'), 'route', BusinessArea::PAGE_ROUTE, $activities)
                : $this->link('activities', __('frontend.activities'), 'anchor', 'activities', $home.'#activities'),
        ];

        if ($about = $this->resolve('route', AboutCompany::PAGE_ROUTE, $locale)) {
            array_splice($links, 1, 0, [$this->link('about', __('about.title'), 'route', AboutCompany::PAGE_ROUTE, $about)]);
        }

        if ($services = $this->resolve('route', Service::PAGE_ROUTE, $locale)) {
            $links[] = $this->link('services', __('services.title'), 'route', Service::PAGE_ROUTE, $services);
        }

        if ($products = $this->resolve('route', Product::PAGE_ROUTE, $locale)) {
            $links[] = $this->link('products', __('catalog.products'), 'route', Product::PAGE_ROUTE, $products);
        }

        if ($quality = $this->resolve('anchor', 'quality', $locale)) {
            $links[] = $this->link('quality', __('quality.title'), 'anchor', 'quality', $quality);
        }
        $links[] = $this->link('contact', __('frontend.contact'), 'route', 'frontend.contact', route('frontend.contact', ['locale' => $locale]), cta: true);

        return $links;
    }

    private function link(int|string $id, string $label, string $type, string $destination, string $href, bool $newWindow = false, bool $cta = false): array
    {
        return [
            'id' => $id,
            'label' => $label,
            'href' => $href,
            'anchor' => $type === 'anchor' ? $destination : null,
            'current' => $type === 'route' && request()->routeIs($destination) ? 'page' : null,
            'newWindow' => $newWindow,
            'cta' => $cta,
            'children' => [],
        ];
    }
}
