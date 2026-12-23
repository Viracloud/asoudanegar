<section class="quality-section" id="quality" aria-labelledby="quality-heading">
    <x-site::container class="quality-section__inner">
        <header class="quality-section__heading">
            <h2 class="home-section-title" id="quality-heading">{{ $settings->localized('quality_heading') }}</h2>
            <p>{{ $settings->localized('quality_intro') }}</p>
        </header>
        <ul class="quality-section__list">
            @foreach ($qualityItems as $item)
                <li class="quality-section__item">
                    <h3 id="quality-item-{{ $item->id }}">{{ $item->localized('title') }}</h3>
                    @if ($description = $item->localized('description'))
                        <details class="quality-section__description">
                            <summary aria-labelledby="quality-toggle-{{ $item->id }} quality-item-{{ $item->id }}">
                                <span class="content-preview content-preview--3 quality-section__preview">{{ $description }}</span>
                                <span id="quality-toggle-{{ $item->id }}" class="quality-section__toggle button button--secondary home-button">
                                    <span class="quality-section__more">{{ __('frontend.read_more') }}</span>
                                    <span class="quality-section__less">{{ __('frontend.show_less') }}</span>
                                </span>
                            </summary>
                            <p>{{ $description }}</p>
                        </details>
                    @endif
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
