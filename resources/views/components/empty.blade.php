@props(['icon' => 'edit', 'title'])
<div class="panel empty">
    <x-icon :name="$icon" />
    <h2>{{ $title }}</h2>
    {{ $slot }}
</div>
