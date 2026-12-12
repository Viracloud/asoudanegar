@php($multiple = count($slides) > 1)
<section @class(['hero', 'hero--without-overlay' => app()->isLocal()]) aria-labelledby="hero-title"
    @if ($multiple)
        data-hero data-autoplay="{{ (int) $settings->hero_autoplay }}"
        data-interval="{{ max(5, min(20, $settings->hero_interval)) }}"
        aria-roledescription="{{ __('hero.carousel') }}"
    @endif>
    <h1 class="hero-sr" id="hero-title">{{ $companyName }}</h1>
    <div class="hero__stage" data-hero-stage>
        @foreach ($slides as $slide)
            @include('frontend.home.sections.hero.slide', ['first' => $loop->first, 'number' => $loop->iteration])
        @endforeach
    </div>
    @if ($multiple)
        @include('frontend.home.sections.hero.controls')
    @endif
</section>
