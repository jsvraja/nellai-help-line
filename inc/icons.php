<?php
// Inline SVG icons (stroke style, 24x24). Use icon('temple').
declare(strict_types=1);

function icon(string $name, string $class = 'ic'): string
{
    static $paths = [
        'temple' => '<path d="M12 2v2M9 6h6l1 3H8l1-3zM7 9h10l1 4H6l1-4zM5 13h14v8H5zM10 21v-4a2 2 0 0 1 4 0v4"/>',
        'waterfall' => '<path d="M3 4h18M6 4c0 6 0 10-2 16M10 4v16M14 4v16M18 4c0 6 0 10 2 16"/><path d="M2 20c2 1.3 4 1.3 6 0s4-1.3 6 0 4 1.3 6 0"/>',
        'food' => '<path d="M4 14h16a8 8 0 0 1-16 0z"/><path d="M8 10c0-2 2-2 2-4M12 10c0-2 2-2 2-4M16 10c0-2 2-2 2-4"/>',
        'river' => '<path d="M2 7c2-1.5 4-1.5 6 0s4 1.5 6 0 4-1.5 6 0M2 12c2-1.5 4-1.5 6 0s4 1.5 6 0 4-1.5 6 0M2 17c2-1.5 4-1.5 6 0s4 1.5 6 0 4-1.5 6 0"/>',
        'dam' => '<path d="M3 20h18M5 20V8l4-2v14M9 10h10v10"/><path d="M12 13c1-.8 2-.8 3 0s2 .8 3 0M12 16c1-.8 2-.8 3 0s2 .8 3 0"/>',
        'wildlife' => '<path d="M12 21c-4 0-7-2.5-7-6 0-2.5 1.5-4 3-5l-1-5 4 2.5h2L17 5l-1 5c1.5 1 3 2.5 3 5 0 3.5-3 6-7 6z"/><path d="M9.5 13h.01M14.5 13h.01M11 17h2"/>',
        'scenic' => '<path d="M2 20l6-9 4 5 3-4 7 8z"/><circle cx="17" cy="6" r="2.5"/>',
        'heritage' => '<path d="M3 21h18M5 21V10M19 21V10M9 21V10M15 21V10M2 10l10-6 10 6z"/>',
        'hospitals' => '<rect x="3" y="3" width="18" height="18" rx="4"/><path d="M12 8v8M8 12h8"/>',
        'government-offices' => '<path d="M3 21h18M4 10h16M12 3l8 5H4z"/><path d="M6 10v8M10 10v8M14 10v8M18 10v8"/>',
        'police-stations' => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/>',
        'transport' => '<rect x="4" y="3" width="16" height="14" rx="3"/><path d="M4 11h16M8 21l1-4M16 21l-1-4M8 14h.01M16 14h.01"/>',
        'utilities' => '<path d="M13 2 4 14h7l-1 8 9-12h-7z"/>',
        'phone' => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/>',
        'whatsapp' => '<path d="M3 21l1.7-5A8.5 8.5 0 1 1 8 19.4z"/><path d="M9 9.5c0 3 2.5 5.5 5.5 5.5l1-1.5-2-1-1 1c-1-.5-2-1.5-2.5-2.5l1-1-1-2L9 9.5z"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>',
        'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
        'moon' => '<path d="M21 12.8A9 9 0 1 1 11.2 3 7 7 0 0 0 21 12.8z"/>',
        'share' => '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.6 13.5 6.8 4M15.4 6.5l-6.8 4"/>',
        'copy' => '<rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/>',
        'map' => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
        'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
        'sparkle' => '<path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9z"/><path d="M19 15l.8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8z"/>',
        'route' => '<circle cx="6" cy="19" r="3"/><circle cx="18" cy="5" r="3"/><path d="M9 19h8.5a3.5 3.5 0 0 0 0-7h-11a3.5 3.5 0 0 1 0-7H15"/>',
        'alert' => '<path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/>',
        'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'shuffle' => '<path d="M16 3h5v5M4 20 21 3M21 16v5h-5M15 15l6 6M4 4l5 5"/>',
        'check' => '<path d="M20 6 9 17l-5-5"/>',
        'tea' => '<path d="M6 4h12l-1.6 15.2A2 2 0 0 1 14.4 21H9.6a2 2 0 0 1-2-1.8z"/><path d="M6.6 9h10.8"/><path d="M10 2c-.6.6-.6 1.4 0 2M14 2c-.6.6-.6 1.4 0 2"/>',
        'halwa' => '<rect x="4" y="9" width="16" height="10" rx="2"/><path d="M4 13h16M9 9V6a3 3 0 0 1 6 0v3"/>',
        'meals' => '<path d="M3 12c0 5 4 9 9 9s9-4 9-9z"/><path d="M3 12c3-6 15-6 18 0"/><circle cx="9" cy="15" r="1.2"/><circle cx="14" cy="16" r="1.2"/>',
        'tiffin' => '<ellipse cx="12" cy="15" rx="9" ry="4"/><path d="M7 13c0-2 2.2-3.5 5-3.5s5 1.5 5 3.5"/><path d="M12 3v3M9 4l.8 2.5M15 4l-.8 2.5"/>',
        'parotta' => '<circle cx="12" cy="12" r="9"/><path d="M12 12c0-2 2-3 3.5-2s1 4-2 4.5-5.5-1.5-5-5S13 4.5 16 6"/>',
        'biryani' => '<path d="M4 13h16l-1.5 6a2 2 0 0 1-2 1.5h-9a2 2 0 0 1-2-1.5z"/><path d="M6 13c0-3 2.7-5 6-5s6 2 6 5"/><path d="M10 8l1-3h2l1 3"/>',
        'sweets' => '<circle cx="8" cy="15" r="4"/><circle cx="16" cy="15" r="4"/><circle cx="12" cy="8" r="4"/>',
        'star' => '<path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'chat' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
    ];
    $p = $paths[$name] ?? $paths['sparkle'];
    return '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p . '</svg>';
}
