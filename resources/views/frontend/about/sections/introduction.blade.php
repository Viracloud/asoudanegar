<section class="about-introduction" aria-labelledby="about-introduction-heading">
    <x-site::container>
        <div class="about-introduction__grid">
            <div class="about-introduction__copy">
                @if ($about->localized('eyebrow'))
                    <p class="about-eyebrow">{{ $about->localized('eyebrow') }}</p>
                @endif
                <h2 id="about-introduction-heading">{{ $about->localized('heading') }}</h2>
                @if ($about->localized('introduction'))
                    <p class="about-introduction__lead">{{ $about->localized('introduction') }}</p>
                @endif
                @if ($about->localized('description'))
                    <p class="about-introduction__description">{{ $about->localized('description') }}</p>
                @endif
                @if ($introCta)
                    <a class="about-button about-button--primary" href="{{ $introCta }}">
                        <span>{{ $about->localized('cta_label') }}</span>
                        <span class="about-button__arrow" aria-hidden="true">›</span>
                    </a>
                @endif
            </div>
            @if ($about->primaryImage)
                <figure class="about-photo about-introduction__photo">
                    @include('frontend.about.image', [
                        'image' => $about->primaryImage,
                        'alt' => $about->localized('primary_image_alt'),
                    ])
                </figure>
            @endif
        </div>
    </x-site::container>
</section>
