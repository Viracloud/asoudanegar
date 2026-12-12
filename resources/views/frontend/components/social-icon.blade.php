@props(['network'])

<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
    @switch($network)
        @case('whatsapp')
            <path d="M20.9 11.7a8.9 8.9 0 0 1-13.2 7.8L3 21l1.5-4.6a8.9 8.9 0 1 1 16.4-4.7Z"/>
            <path d="M9 8.1c-.6 0-1.1.7-1.1 1.5 0 2.5 3.2 5.6 5.7 5.6.8 0 1.5-.5 1.5-1.1l-1.9-1.3-.8.9a6.1 6.1 0 0 1-2.9-2.9l.9-.8L9 8.1Z"/>
            @break
        @case('facebook')
            <path d="M15 21v-8h2.8l.5-3H15V8.1c0-1 .3-1.6 1.8-1.6h1.7V3.8a19 19 0 0 0-2.5-.2c-2.5 0-4.2 1.5-4.2 4.3V10H9v3h2.8v8"/>
            @break
        @case('instagram')
            <rect x="3" y="3" width="18" height="18" rx="5"/>
            <circle cx="12" cy="12" r="4"/>
            <circle cx="17.5" cy="6.5" r=".8" fill="currentColor" stroke="none"/>
            @break
        @case('tiktok')
            <path d="M14 3h3a5 5 0 0 0 4 4v3a8 8 0 0 1-4-1.4v6.9a5.5 5.5 0 1 1-5.5-5.5h.5v3h-.5a2.5 2.5 0 1 0 2.5 2.5Z"/>
            @break
        @case('x')
            <path d="M4 4h4.5L20 20h-4.5ZM19.5 4l-6.2 7.2m-2.6 2.6L4.5 20"/>
            @break
        @case('linkedin')
            <rect x="3" y="3" width="18" height="18" rx="2"/>
            <path d="M7.5 16.5V10m4 6.5V10m0 2.5a2.5 2.5 0 0 1 5 0v4"/>
            <circle cx="7.5" cy="7.5" r=".8" fill="currentColor" stroke="none"/>
            @break
        @case('youtube')
            <rect x="3" y="6" width="18" height="12" rx="3"/>
            <path d="m10 9 5 3-5 3Z" fill="currentColor" stroke="none"/>
            @break
    @endswitch
</svg>
