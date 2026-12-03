{{--
    Small outline icon set (24x24, stroke = currentColor). Usage: <x-icon name="bus" class="h-6 w-6" />
    Quiz options can reference these names in their "icon" field (editable in admin); anything else is shown as text/emoji.
--}}
@props(['name'])
@php
    $paths = [
        'pin' => '<path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
        'route' => '<circle cx="6" cy="18" r="2"/><circle cx="18" cy="6" r="2"/><path d="M8 18h7a3 3 0 0 0 0-6H9a3 3 0 0 1 0-6h7"/>',
        'users' => '<circle cx="9" cy="8" r="3"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><circle cx="17" cy="9" r="2.5"/><path d="M17 14c2.5 0 4.5 2 4.5 4.5"/>',
        'flower' => '<circle cx="12" cy="9" r="2"/><path d="M12 7c-1-3 0-5 0-5s1 2 0 5zM14 9c3-1 5 0 5 0s-2 1-5 0zM10 9c-3-1-5 0-5 0s2 1 5 0zM12 11v10M12 16c-3 0-4-2-4-3.5M12 18c3 0 4-2 4-3.5"/>',
        'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M19 5l-2 2M7 17l-2 2"/>',
        'leaf' => '<path d="M5 19c0-9 5-14 15-14 0 10-5 15-14 15"/><path d="M5 19c3-5 6-8 11-10"/>',
        'snowflake' => '<path d="M12 2v20M3.5 7l17 10M20.5 7l-17 10M9 3.5l3 2.5 3-2.5M9 20.5l3-2.5 3 2.5"/>',
        'bus' => '<rect x="4" y="3" width="16" height="15" rx="3"/><path d="M4 11h16M8 21v-3M16 21v-3"/><circle cx="8" cy="15" r=".6"/><circle cx="16" cy="15" r=".6"/>',
        'car' => '<path d="M5 16l1.5-6A2 2 0 0 1 8.4 8.5h7.2a2 2 0 0 1 1.9 1.5L19 16"/><rect x="3" y="16" width="18" height="4" rx="1.5"/><circle cx="7.5" cy="18" r=".6"/><circle cx="16.5" cy="18" r=".6"/>',
        'steering' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="2.5"/><path d="M3 12h6.5M14.5 12H21M12 14.5V21"/>',
        'guide' => '<circle cx="12" cy="7" r="3.5"/><path d="M5 21c0-4.4 3.1-7 7-7s7 2.6 7 7"/><path d="M9 4.5h6"/>',
        'help' => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.6 2.3c-.7.4-1.1 1-1.1 1.7M12 17h.01"/>',
        'shield' => '<path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6l8-3z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>',
        'badge' => '<rect x="4" y="3" width="13" height="18" rx="2"/><path d="M8 8h5M8 12h3"/><circle cx="17" cy="16" r="3.5"/><path d="M15.5 19l-.5 3 2-1 2 1-.5-3"/>',
        'coin' => '<circle cx="12" cy="12" r="9"/><path d="M14.5 8.5c-.5-1-1.5-1.5-2.7-1.5-1.7 0-2.8 1-2.8 2.6 0 3.4 0 4-1.5 5.4h8M8.5 13h6"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
        'star' => '<path d="M12 3l2.7 5.8 6.3.7-4.7 4.3 1.3 6.2L12 17l-5.6 3 1.3-6.2L3 9.5l6.3-.7L12 3z" fill="currentColor" stroke="none"/>',
        'check' => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'arrow-right' => '<path d="M4 12h16M14 6l6 6-6 6"/>',
        'arrow-left' => '<path d="M20 12H4M10 6l-6 6 6 6"/>',
        'diamond' => '<path d="M6 3h12l4 6-10 12L2 9l4-6zM2 9h20M8 9l4 12 4-12M8 9l4-6 4 6"/>',
        'x-circle' => '<circle cx="12" cy="12" r="9"/><path d="M9 9l6 6M15 9l-6 6"/>',
        'check-circle' => '<circle cx="12" cy="12" r="9"/><path d="M8 12.5l2.7 2.7L16 9.8"/>',
        'map-pin-area' => '<path d="M12 14s4-3.6 4-7a4 4 0 0 0-8 0c0 3.400 4 7 4 7z"/><circle cx="12" cy="7" r="1.5"/><path d="M7 14l-4 6h18l-4-6"/>',
        'tag' => '<path d="M3 12V4h8l10 10-8 8L3 12z"/><circle cx="7.5" cy="8.5" r="1.3"/>',
        'compass' => '<circle cx="12" cy="12" r="9"/><path d="M15.5 8.5l-2 5-5 2 2-5 5-2z"/>',
        'plane' => '<path d="M3 21h18M4 12l3 3 13-5a2 2 0 0 0-1.5-3.700L14 8 8 4 6 5l3.5 5L6 11 4 10v2z"/>',
        'trophy' => '<path d="M8 4h8v5a4 4 0 0 1-8 0V4zM8 6H5a3 3 0 0 0 3 4M16 6h3a3 3 0 0 1-3 4M12 13v4M8 20h8M10 17h4"/>',
        'briefcase' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 12h18"/>',
        'chevron-down' => '<path d="M6 9l6 6 6-6"/>',
        'percent' => '<path d="M12 2l2.4 1.6 2.9-.2 1.2 2.6 2.6 1.2-.2 2.9L22 12l-1.6 2.4.2 2.9-2.6 1.2-1.2 2.6-2.9-.2L12 22l-2.4-1.6-2.9.2-1.2-2.6-2.6-1.2.2-2.9L2 12l1.6-2.4-.2-2.9 2.6-1.2 1.2-2.6 2.9.2L12 2z"/><path d="M9 15l6-6M9.5 9.5h.01M14.5 14.5h.01"/>',
        'headset' => '<path d="M4 14v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="14" width="4" height="6" rx="1.5"/><rect x="17" y="14" width="4" height="6" rx="1.5"/><path d="M19 20c0 1.5-2 2-4 2"/>',
        'map' => '<path d="M3 6l6-2 6 2 6-2v14l-6 2-6-2-6 2V6zM9 4v14M15 6v14"/>',
        'card' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h4"/>',
        'bolt' => '<path d="M13 2L5 14h6l-1 8 8-12h-6l1-8z"/>',
        'lock' => '<rect x="5" y="10" width="14" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
        'phone' => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
        'phone-solid' => '<path d="M6.6 2.5l2.9-.7c.6-.1 1.200.2 1.4.8l1.4 3.3c.2.5.1 1.100-.4 1.5L10.200 9a12 12 0 0 0 4.8 4.8l1.600-1.700c.4-.4 1-.6 1.5-.4l3.3 1.4c.6.2.9.8.8 1.4l-.7 2.9c-.1.6-.7 1.100-1.3 1.100C10.800 18.500 5.500 13.200 5.500 3.800c0-.6.5-1.200 1.100-1.300z" fill="currentColor" stroke="none"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
        'group' => '<circle cx="8" cy="9" r="2.5"/><circle cx="16" cy="9" r="2.5"/><path d="M3 19c0-2.8 2.2-5 5-5s5 2.2 5 5M13 15.5c.8-.9 1.8-1.5 3-1.5 2.8 0 5 2.2 5 5"/>',
    ];
    $svg = $paths[$name] ?? null;
    // 24px unless the caller sizes it: a default class alongside the caller's would win in the stylesheet.
    $size = preg_match('/(^|\s)!?h-/', (string) $attributes->get('class')) ? '' : 'h-6 w-6';
@endphp
@if ($svg)
<svg {{ $attributes->merge(['class' => $size]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">{!! $svg !!}</svg>
@endif
