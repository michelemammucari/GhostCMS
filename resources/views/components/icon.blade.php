@props(['name'])
@php($paths = [
    'home' => '<path d="M3 11 12 3l9 8"/><path d="M5 9.5V21h5v-6h4v6h5V9.5"/>',
    'window' => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18"/>',
    'open' => '<path d="M21 3 10 14"/><path d="m21 3-7 18-4-7-7-4z"/>',
    'edit' => '<path d="M12 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-6"/><path d="M18.5 3.5a2.1 2.1 0 0 1 3 3L13 15l-4 1 1-4z"/>',
    'plus' => '<path d="M12 5v14M5 12h14"/>',
    'tag' => '<path d="M3 4v7l10 10 8-8L11 3H4a1 1 0 0 0-1 1z"/><circle cx="7.5" cy="7.5" r="1"/>',
    'image' => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="m4 18 5-5 3 3 4-5 4 5"/>',
    'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
    'users' => '<circle cx="9" cy="8" r="4"/><path d="M2 21a7 7 0 0 1 14 0M16 4.5a4 4 0 0 1 0 7M18.5 15a7 7 0 0 1 3.5 6"/>',
    'logout' => '<path d="M14 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8M10 12h11m-4-4 4 4-4 4"/>',
    'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
    'theme' => '<circle cx="12" cy="12" r="9"/><path d="M12 3a9 9 0 0 1 0 18z" fill="currentColor"/>',
    'trash' => '<path d="M4 7h16M9 7V4h6v3M6 7l1 14h10l1-14M10 11v6M14 11v6"/>',
])
<svg {{ $attributes->class('icon') }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $paths[$name] !!}</svg>
