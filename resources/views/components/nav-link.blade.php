@props(['href', 'icon' => null, 'active' => false])
<a href="{{ $href }}" @class(['nav-item-link', 'is-sub' => ! $icon]) @if ($active) aria-current="page" @endif>
    @if ($icon) <x-icon :name="$icon" /> @endif
    {{ $slot }}
</a>
