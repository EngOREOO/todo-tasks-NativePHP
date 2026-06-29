@props(['name' => 'circle', 'class' => 'w-6 h-6'])

@php
    $paths = [
        'check' => '<path d="M20 6 9 17l-5-5"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'trash' => '<path d="M3 6h18M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2m2 0v14a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V6"/><path d="M10 11v6M14 11v6"/>',
        'flame' => '<path d="M12 2c1 3 4 4.5 4 8a4 4 0 0 1-8 0c0-1.2.4-2 1-3 .2 1 .8 1.6 1.5 1.8C10 7 11 4.5 12 2Z"/><path d="M12 22a6 6 0 0 0 6-6c0-3-2-5-3.5-7 .3 3-1.5 4.5-2.5 4.5S9.7 16 10 13c-1.3 1.3-2 3-2 4.5A4 4 0 0 0 12 22Z"/>',
        'calendar' => '<rect x="3" y="4" width="18" height="18" rx="3"/><path d="M3 10h18M8 2v4M16 2v4"/>',
        'today' => '<rect x="3" y="4" width="18" height="18" rx="3"/><path d="M3 10h18M8 2v4M16 2v4"/><circle cx="12" cy="15" r="2"/>',
        'checklist' => '<path d="M9 6h11M9 12h11M9 18h11"/><path d="m3 6 1.5 1.5L7 5M3 12l1.5 1.5L7 11M3 18l1.5 1.5L7 17"/>',
        'repeat' => '<path d="m17 2 4 4-4 4"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><path d="m7 22-4-4 4-4"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/>',
        'flag' => '<path d="M4 22V4M4 4h13l-2 4 2 4H4"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'chevron-right' => '<path d="m9 6 6 6-6 6"/>',
        'sparkles' => '<path d="M12 3l1.6 4.4L18 9l-4.4 1.6L12 15l-1.6-4.4L6 9l4.4-1.6L12 3Z"/><path d="M19 14l.8 2.2L22 17l-2.2.8L19 20l-.8-2.2L16 17l2.2-.8L19 14Z"/>',
        'water_drop' => '<path d="M12 3c3 4 6 7 6 10a6 6 0 0 1-12 0c0-3 3-6 6-10Z"/>',
        'fitness_center' => '<path d="M6.5 6.5 17.5 17.5"/><path d="M3 9l1.5-1.5M9 3 7.5 4.5M21 15l-1.5 1.5M15 21l1.5-1.5"/><rect x="4" y="9" width="4" height="6" rx="1" transform="rotate(45 6 12)"/><rect x="16" y="9" width="4" height="6" rx="1" transform="rotate(45 18 12)"/>',
        'menu_book' => '<path d="M12 6c-1.5-1-4-1.5-6-1.5S2 5 2 5v13s2-1 4-1 4.5.5 6 1.5"/><path d="M12 6c1.5-1 4-1.5 6-1.5S22 5 22 5v13s-2-1-4-1-4.5.5-6 1.5"/><path d="M12 6v13"/>',
        'self_improvement' => '<circle cx="12" cy="5" r="2"/><path d="M12 8v5M5 21c0-3 3-5 7-5s7 2 7 5"/><path d="M5 13l7 3 7-3"/>',
        'circle' => '<circle cx="12" cy="12" r="9"/>',
        'x' => '<path d="M18 6 6 18M6 6l12 12"/>',
        'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>',
        'linkedin' => '<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 10v7M8 7v.01M12 17v-4a2 2 0 0 1 4 0v4M12 17v-7"/>',
        'heart' => '<path d="M12 21s-7-4.5-9.5-9A5 5 0 0 1 12 6a5 5 0 0 1 9.5 6c-2.5 4.5-9.5 9-9.5 9Z"/>',
    ];
    $d = $paths[$name] ?? $paths['circle'];
@endphp

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none"
     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    {!! $d !!}
</svg>
