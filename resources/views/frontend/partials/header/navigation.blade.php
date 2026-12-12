<button type="button" class="site-nav-toggle" data-nav-toggle aria-controls="site-navigation" aria-expanded="false" hidden>
    <span class="site-nav-toggle__icon" aria-hidden="true"></span>
    {{ __('navigation.toggle') }}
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
</nav>
