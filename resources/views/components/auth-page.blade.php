@props(['title', 'logo' => 'ghostLogo.png'])
<x-html :title="$title">
    <x-theme-toggle class="corner" />
    <main class="auth">
        <img src="{{ asset("images/titles/$logo") }}" alt="Ghost" class="auth-logo logo-dark-ink">
        <h1 class="text-center">{{ $title }}</h1>
        {{ $slot }}
    </main>
</x-html>
