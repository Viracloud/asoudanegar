<section class="quality-section" id="quality" aria-labelledby="quality-heading">
    <x-site::container class="quality-section__inner">
        <header class="quality-section__heading">
            <h2 id="quality-heading">{{ $settings->localized('quality_heading') }}</h2>
            <p>{{ $settings->localized('quality_intro') }}</p>
        </header>
        <ul class="quality-section__list">
            @foreach ($qualityItems as $item)
                <li class="quality-section__item">
                    <h3>{{ $item->localized('title') }}</h3>
                    <p>{{ $item->localized('description') }}</p>
                    @if ($image = $item->image)
                        <x-site::responsive-image
                            :src="route('frontend.quality.image', ['locale' => app()->getLocale(), 'media' => $image])"
                            :width="$image->width"
                            :height="$image->height"
                            :alt="$image->alt() ?? ($item->is_certificate ? $item->localized('title') : '')"
                        />
                    @endif
                </li>
            @endforeach
        </ul>
    </x-site::container>
</section>
