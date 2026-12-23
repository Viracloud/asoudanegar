<div class="hero__controls" data-hero-controls hidden>
    <x-site::container class="hero__control-row">
        <div class="hero__indicators" role="group" aria-label="{{ __('hero.carousel') }}">
            @foreach ($slides as $slide)
                <button type="button" class="hero__indicator" data-hero-indicator aria-controls="hero-slide-{{ $loop->iteration }}"
                    aria-label="{{ __('hero.slide_number', ['number' => $loop->iteration, 'total' => count($slides)]) }}"
                    @if ($loop->first) aria-current="true" @endif>
                    <span aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                </button>
            @endforeach
        </div>
        <span class="hero-sr" aria-live="polite" data-hero-announcement></span>
    </x-site::container>
    @if ($settings->hero_autoplay)
        <div class="hero__progress" aria-hidden="true"></div>
    @endif
</div>
