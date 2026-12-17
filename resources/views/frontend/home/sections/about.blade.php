@php
    $locale = app()->getLocale();
    $tabs = [
        'company' => [
            'label' => $about->localized('about_tab_label') ?? __('about.title'),
            'text' => $about->localized('introduction'),
        ],
        'vision' => [
            'label' => $about->localized('vision_tab_label') ?? __('about.fields.vision'),
            'text' => $about->localized('vision'),
        ],
        'contact' => [
            'label' => $about->localized('contact_tab_label') ?? __('contact.title'),
            'text' => $about->localized('contact_tab_description') ?? $settings->localized('contact_intro'),
        ],
    ];
    $statisticLabel = $about->localized('statistic_label');
    $showStatistic = $about->statistic_visible && filled($about->statistic_value) && filled($statisticLabel);
    $checklist = array_filter(
        array_map($about->localized(...), ['checklist_item_one', 'checklist_item_two', 'checklist_item_three']),
        filled(...),
    );
    $overlayHeading = $about->localized('overlay_heading');
    $overlayLinkLabel = $about->localized('overlay_link_label');
@endphp

<section @class(['about-home', 'about-home--with-image' => $about->primaryImage]) id="about" aria-labelledby="about-title" data-about-tabs>
    <x-site::container class="about-home__card">
        @if ($about->primaryImage)
            <figure class="about-home__image">
                @include('frontend.about.image', ['image' => $about->primaryImage])
                @if (filled($overlayHeading) && filled($overlayLinkLabel) && in_array($about->overlay_destination, \App\Models\AboutCompany::LINK_DESTINATIONS, true))
                    <figcaption class="about-home__overlay">
                        <p class="about-home__overlay-heading">{{ $overlayHeading }}</p>
                        <a href="{{ route($about->overlay_destination, ['locale' => $locale]) }}">
                            {{ $overlayLinkLabel }}
                            <span class="about-home__arrow" aria-hidden="true"><span>→</span></span>
                        </a>
                    </figcaption>
                @endif
            </figure>
        @endif

        <div class="about-home__content">
            <p class="about-home__eyebrow">{{ $about->localized('eyebrow') }}</p>
            <h2 id="about-title">{{ $about->localized('heading') }}</h2>

            <div class="about-home__tab-list" aria-labelledby="about-title" data-about-tab-list hidden>
                @foreach ($tabs as $name => $tab)
                    <button type="button" id="about-tab-{{ $name }}" aria-controls="about-panel-{{ $name }}">
                        {{ $tab['label'] }}
                    </button>
                @endforeach
            </div>
            <div class="about-home__panels">
                @foreach ($tabs as $name => $tab)
                    <section class="about-home__panel" id="about-panel-{{ $name }}" data-about-tab-panel>
                        <h3 class="about-home__panel-heading">{{ $tab['label'] }}</h3>
                        @if ($name === 'company')
                            <x-site::content-preview :summary="$tab['text']" :description="$about->localized('description')" :lines="5" />
                        @elseif (filled($tab['text']))
                            <p>{{ $tab['text'] }}</p>
                        @endif
                        @if ($name === 'company')
                            <a href="{{ route('frontend.about', ['locale' => $locale]) }}">{{ __('frontend.read_more') }}</a>
                        @elseif ($name === 'contact')
                            <a href="{{ route('frontend.contact', ['locale' => $locale]) }}">{{ __('contact.page_link') }}</a>
                        @elseif ($name === 'vision' && blank($tab['text']))
                            <a href="{{ route('frontend.about', ['locale' => $locale]) }}">{{ __('about.title') }}</a>
                        @endif
                    </section>
                @endforeach
            </div>

            @if ($showStatistic || $checklist)
                <div class="about-home__highlights">
                    @if ($showStatistic)
                        <p class="about-home__statistic">
                            <bdi dir="ltr">{{ $about->statistic_value }}</bdi>
                            <span>{{ $statisticLabel }}</span>
                        </p>
                    @endif
                    @if ($checklist)
                        <ul class="about-home__checklist" role="list">
                            @foreach ($checklist as $item)
                                <li><span aria-hidden="true">✓</span>{{ $item }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endif

            @if ($aboutCta && filled($about->localized('cta_label')))
                <x-site::button :href="$aboutCta" class="about-home__cta">{{ $about->localized('cta_label') }}</x-site::button>
            @endif
        </div>
    </x-site::container>
</section>
