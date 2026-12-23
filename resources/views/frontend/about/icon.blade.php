<svg class="about-icon" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.1"
    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($icon)
        @case('target')
            <circle cx="24" cy="24" r="17"/><circle cx="24" cy="24" r="10"/><circle cx="24" cy="24" r="3"/>
            <path d="m26 22 14-14m-7 0h7v7"/>
            @break
        @case('eye')
            <path d="M3 24s7-13 21-13 21 13 21 13-7 13-21 13S3 24 3 24Z"/><circle cx="24" cy="24" r="6"/>
            @break
        @case('diamond')
            <path d="M8 8h32l5 8-21 25L3 16l5-8Z"/><path d="m8 8 8 8 8-8 8 8 8-8M3 16h42M16 16l8 25 8-25"/>
            @break
        @case('globe')
            <circle cx="24" cy="24" r="19"/><path d="M5 24h38M24 5a29 29 0 0 1 0 38M24 5a29 29 0 0 0 0 38M8 13h32M8 35h32"/>
            @break
        @case('handshake')
            <path d="m4 18 9-9 9 3 5-2 7 3 10 8-6 7-7-4-7 6-7-4-5 1-8-9Z"/>
            <path d="m13 9 5-4 8 5m-18 9 7 7m12-13-8 7m15-4-8 8m-8-1 5 5 5-4 4 2 4-5"/>
            @break
        @case('box')
            <path d="m24 4 19 10v20L24 44 5 34V14L24 4Z"/><path d="m5 14 19 10 19-10M24 24v20M14 9l19 10"/>
            @break
        @case('calendar')
            <rect x="6" y="9" width="36" height="34" rx="2"/><path d="M15 5v8m18-8v8M6 18h36M14 25h5m5 0h5m5 0h5M14 33h5m5 0h5m-15 6h5"/>
            @break
        @default
            <circle cx="24" cy="24" r="18"/><path d="m15 24 6 6 12-13"/>
    @endswitch
</svg>
