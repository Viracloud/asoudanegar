<div id="hero-slide-{{ $number }}" class="hero__slide hero__slide--{{ $slide['alignment'] }}" data-hero-slide
    style="--hero-overlay: {{ $slide['overlay'] }}%; --hero-focal: {{ $slide['desktop']['position'] }}; --hero-mobile-focal: {{ $slide['mobile']['position'] ?? $slide['desktop']['position'] }}"
    @unless ($first) hidden inert aria-hidden="true" @endunless>
    @unless ($first)<template data-hero-picture>@endunless
    <picture @class(['hero__picture', 'hero__picture--mirrored' => $slide['mirror_image']])>
        @if ($mobile = $slide['mobile'])
            <source media="(max-width: 47.99rem)" srcset="{{ $mobile['src'] }}" width="{{ $mobile['width'] }}" height="{{ $mobile['height'] }}">
        @endif
        <x-site::responsive-image :src="$slide['desktop']['src']" :width="$slide['desktop']['width']"
            :height="$slide['desktop']['height']" :alt="$slide['desktop']['alt']" :priority="$first" />
    </picture>
    @unless ($first)</template>@endunless
    <x-site::container class="hero__content">
        <div class="hero__copy">
            @if (filled($slide['subtitle']))
                <p class="hero__subtitle">{{ $slide['subtitle'] }}</p>
            @endif
            <h2 class="hero__headline">{{ $slide['headline'] }}</h2>
            @if ($slide['description'] !== '')
                <div class="hero__description">{!! $slide['description'] !!}</div>
            @endif
            @if ($slide['links'])
                <div class="hero__actions">
                    @foreach ($slide['links'] as $link)
                        <x-site::button :href="$link['href']" :variant="$link['variant']">{{ $link['label'] }}</x-site::button>
                    @endforeach
                </div>
            @endif
        </div>
    </x-site::container>
</div>
