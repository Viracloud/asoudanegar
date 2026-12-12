<div class="site-topbar">
    <x-site::container class="site-topbar__inner">
        <div class="site-topbar__contacts">
            @foreach ($topbarLinks as $type => $link)
                <a class="site-topbar__link" href="{{ $link['href'] }}" aria-label="{{ __('contact.fields.'.$type) }}: {{ $link['label'] }}">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        @if ($type === 'phone')
                            <path d="M7 3H4a1 1 0 0 0-1 1v1a16 16 0 0 0 16 16h1a1 1 0 0 0 1-1v-3l-5-2-2 2a12 12 0 0 1-7-7l2-2-2-5Z"/>
                        @else
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m4 7 8 6 8-6"/>
                        @endif
                    </svg>
                    <bdi dir="{{ $link['dir'] }}">{{ $link['label'] }}</bdi>
                </a>
            @endforeach
        </div>
        <div class="site-topbar__actions">
            <x-site::language-selector :page-route="$pageRoute ?? 'frontend.home'" :published-parameters="$publishedParameters ?? []" />
            <span class="site-topbar__divider" aria-hidden="true">|</span>
            <ul class="site-topbar__social" aria-label="{{ __('cms.tabs.social') }}" role="list">
                @foreach ($socialLinks as $network => $link)
                    <li>
                        @isset($link['href'])
                            <a class="site-topbar__social-icon" href="{{ $link['href'] }}" aria-label="{{ $link['label'] }}">
                                @include('frontend.partials.header.social-icon', ['network' => $network])
                            </a>
                        @else
                            <span class="site-topbar__social-icon" role="img" aria-label="{{ $link['label'] }}">
                                @include('frontend.partials.header.social-icon', ['network' => $network])
                            </span>
                        @endisset
                    </li>
                @endforeach
            </ul>
        </div>
    </x-site::container>
</div>
