<div class="hero__controls" data-hero-controls hidden>
    <x-site::container class="hero__control-row">
        <button type="button" class="hero__control" data-hero-previous aria-label="{{ __('hero.previous') }}">
            <span class="hero__arrow" aria-hidden="true">←</span>
        </button>
        <div class="hero__indicators" role="group" aria-label="{{ __('hero.carousel') }}">
            @foreach ($slides as $slide)
                <button type="button" class="hero__indicator" data-hero-indicator aria-controls="hero-slide-{{ $loop->iteration }}"
                    aria-label="{{ __('hero.slide_number', ['number' => $loop->iteration, 'total' => count($slides)]) }}"
                    @if ($loop->first) aria-current="true" @endif>
                    <span aria-hidden="true"></span>
                </button>
            @endforeach
        </div>
        <button type="button" class="hero__control" data-hero-next aria-label="{{ __('hero.next') }}">
            <span class="hero__arrow" aria-hidden="true">→</span>
        </button>
        @if ($settings->hero_autoplay)
            <button type="button" class="hero__control hero__playback" data-hero-playback
                data-pause="{{ __('hero.pause') }}" data-play="{{ __('hero.play') }}">{{ __('hero.pause') }}</button>
        @endif
        <span class="hero-sr" aria-live="polite" data-hero-announcement></span>
    </x-site::container>
    @if ($settings->hero_autoplay)
        <div class="hero__progress" aria-hidden="true"></div>
    @endif
</div>
