@php
    $paths = [
        'dashboard' => 'M3 3h8v8H3z M13 3h8v5h-8z M13 10h8v11h-8z M3 13h8v8H3z',
        'settings' => 'M4 6h5m4 0h7M4 12h9m4 0h3M4 18h3m4 0h9M9 4v4m8 2v4m-8 2v4',
        'media' => 'M3 4h18v16H3zM3 16l5-5 4 4 4-5 5 6M8 8h.01',
        'menus' => 'M4 6h16M4 12h16M4 18h16',
        'slides' => 'M4 4h16v16H4zM9 8v8l7-4z',
        'about' => 'M4 21h16M6 21V4l6-2 6 2v17M9 8h.01M15 8h.01M9 12h.01M15 12h.01M9 16h.01M15 16h.01',
        'business-areas' => 'M3 7h18v14H3zM8 7V4h8v3M3 12h18M10 12v2h4v-2',
        'services' => 'M14.7 6.3a4.5 4.5 0 0 0 5.8 5.8l-8.2 8.2a2.1 2.1 0 0 1-3-3l8.2-8.2a4.5 4.5 0 0 0-5.8-5.8l3 3-3 3-3-3a4.5 4.5 0 0 1 6-6',
        'products' => 'm3 7 9-5 9 5v10l-9 5-9-5zM3 7l9 5 9-5M12 12v10',
        'quality' => 'M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11zM9 12l2 2 4-4',
        'categories' => 'M3 6h7l2 2h9v11H3z',
        'inquiries' => 'M4 4h16v13H8l-4 3zM8 9h8M8 13h5',
        'email-form' => 'M3 5h18v14H3zM3 6l9 7 9-7',
        'profile' => 'M20 21a8 8 0 0 0-16 0M12 13a4 4 0 1 0 0-8 4 4 0 0 0 0 8z',
        'logout' => 'M10 17l5-5-5-5M15 12H3M21 3v18h-8',
    ];

    $path = $paths[$name] ?? $paths['dashboard'];
@endphp
<svg class="sidebar-icon sidebar-item-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
    <path d="{{ $path }}" />
</svg>
