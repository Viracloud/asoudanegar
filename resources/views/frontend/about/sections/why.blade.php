<section class="about-why" aria-labelledby="about-why-heading">
    <x-site::container>
        <div class="about-why__grid">
            <figure class="about-photo about-why__photo">
                @include('frontend.about.image', [
                    'image' => $about->secondaryImage,
                    'alt' => $about->localized('secondary_image_alt'),
                ])
            </figure>
            <div class="about-why__copy">
                @if ($about->localized('why_eyebrow'))
                    <p class="about-eyebrow">{{ $about->localized('why_eyebrow') }}</p>
                @endif
                <h2 id="about-why-heading">{{ $about->localized('why_heading') }}</h2>
                @if ($about->localized('why_introduction'))
                    <p class="about-why__lead">{{ $about->localized('why_introduction') }}</p>
                @endif
                <ul class="about-why__list">
                    @foreach ($whyItems as $item)
                        <li>
                            <span class="about-why__check" aria-hidden="true">✓</span>
                            <span>{{ $item['label_'.app()->getLocale()] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </x-site::container>
</section>
