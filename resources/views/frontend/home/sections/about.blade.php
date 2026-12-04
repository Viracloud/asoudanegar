<section class="about-company" id="about" aria-labelledby="about-title">
    <x-site::container>
        <div class="about-company__split">
            <div class="about-company__copy">
                <p class="about-company__eyebrow">{{ $about->localized('eyebrow') }}</p>
                <h2 id="about-title">{{ $about->localized('heading') }}</h2>
                <p class="about-company__lead">{{ $about->localized('introduction') }}</p>
                @if ($aboutCta && filled($about->localized('cta_label')))
                    <x-site::button :href="$aboutCta" variant="secondary">{{ $about->localized('cta_label') }}</x-site::button>
                @endif
            </div>
            @if ($about->primaryImage)
                <figure class="about-company__image">
                    @include('frontend.about.image', ['image' => $about->primaryImage])
                </figure>
            @endif
        </div>
        @include('frontend.about.principles', ['headingLevel' => 'h3'])
    </x-site::container>
</section>
