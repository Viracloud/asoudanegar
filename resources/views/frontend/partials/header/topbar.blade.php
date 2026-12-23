<div class="site-topbar">
    <x-site::container class="site-topbar__inner">
        <div class="site-topbar__contacts">
            @foreach ($topbarLinks as $type => $link)
                <a class="site-topbar__link" href="{{ $link['href'] }}" aria-label="{{ __('contact.fields.'.$type) }}: {{ $link['label'] }}">
                    <x-site::contact-icon :type="$type" />
                    <bdi dir="{{ $link['dir'] }}">{{ $link['label'] }}</bdi>
                </a>
            @endforeach
        </div>
        <div class="site-topbar__actions">
            <x-site::language-selector :page-route="$pageRoute ?? 'frontend.home'" :published-parameters="$publishedParameters ?? []" />
            <span class="site-topbar__divider" aria-hidden="true">|</span>
            <ul class="site-topbar__social" aria-label="{{ __('cms.tabs.social') }}" role="list">
                @foreach ($socialLinks as $network => $link)
                    @continue($network === 'whatsapp')
                    <li>
                        @isset($link['href'])
                            <a class="site-topbar__social-icon" href="{{ $link['href'] }}" aria-label="{{ $link['label'] }}">
                                <x-site::social-icon :network="$network" />
                            </a>
                        @else
                            <span class="site-topbar__social-icon" role="img" aria-label="{{ $link['label'] }}">
                                <x-site::social-icon :network="$network" />
                            </span>
                        @endisset
                    </li>
                @endforeach
            </ul>
        </div>
    </x-site::container>
</div>
