<section class="about-collaboration" aria-labelledby="about-collaboration-heading">
    <x-site::container>
        <div class="about-collaboration__card">
            <div class="about-collaboration__copy">
                <h2 id="about-collaboration-heading">{{ $about->localized('collaboration_heading') }}</h2>
                <p>{{ $about->localized('collaboration_description') }}</p>
                @if ($collaborationButtons)
                    <div class="about-collaboration__actions">
                        @foreach ($collaborationButtons as $button)
                            <a @class([
                                'about-button',
                                'about-button--primary' => $button['style'] === 'primary',
                                'about-button--secondary' => $button['style'] === 'secondary',
                            ]) href="{{ $button['destination'] }}">
                                <span>{{ $button['label'] }}</span>
                                <span class="about-button__arrow" aria-hidden="true">›</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
            <figure class="about-photo about-collaboration__photo">
                @include('frontend.about.image', [
                    'image' => $collaborationImage,
                    'alt' => $about->localized('collaboration_image_alt'),
                ])
            </figure>
        </div>
    </x-site::container>
</section>
