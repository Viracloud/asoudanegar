<button type="button" class="site-nav-toggle" data-nav-toggle aria-controls="site-navigation" aria-expanded="false" hidden>
    <span class="site-nav-toggle__icon" aria-hidden="true"></span>
    <span class="hero-sr">{{ __('navigation.toggle') }}</span>
</button>
<nav id="site-navigation" class="site-navigation" aria-label="{{ __('navigation.primary') }}">
    <ul class="site-nav-list">
        @foreach ($navigation as $link)
            <li class="site-nav-item">
                @include('frontend.partials.header.link')
                @if ($link['children'])
                    <button type="button" class="site-nav-disclosure" data-nav-disclosure
                        aria-label="{{ __('navigation.toggle_children', ['label' => $link['label']]) }}"
                        aria-controls="nav-children-{{ $link['id'] }}" aria-expanded="false" hidden>
                        <span class="site-nav-chevron" aria-hidden="true"></span>
                    </button>
                    <ul class="site-nav-children" id="nav-children-{{ $link['id'] }}">
                        @foreach ($link['children'] as $child)
                            <li>@include('frontend.partials.header.link', ['link' => $child])</li>
                        @endforeach
                    </ul>
                @endif
            </li>
        @endforeach
    </ul>
    @if ($settings->brochure_path)
        <a class="site-brochure" href="{{ route('frontend.brochure.download', ['locale' => app()->getLocale()]) }}">
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3" />
            </svg>
            <span>{{ __('navigation.download_brochure') }}</span>
        </a>
    @endif
</nav>
