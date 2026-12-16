<section class="about-statistics" aria-label="{{ __('about.sections.statistics') }}">
    <x-site::container>
        <div class="about-statistics__grid">
            @foreach ($statistics as $statistic)
                <article class="about-statistics__item">
                    @include('frontend.about.icon', ['icon' => $statistic['icon'] ?? 'globe'])
                    <p class="about-statistics__value" dir="auto">
                        @if (filled($statistic['prefix'] ?? null))<span>{{ $statistic['prefix'] }}</span>@endif
                        <span>{{ $statistic['value'] }}</span>
                        @if (filled($statistic['suffix'] ?? null))<span>{{ $statistic['suffix'] }}</span>@endif
                    </p>
                    <h2>{{ $statistic['label_'.app()->getLocale()] }}</h2>
                </article>
            @endforeach
        </div>
    </x-site::container>
</section>
