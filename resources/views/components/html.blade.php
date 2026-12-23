@props(['title' => null, 'bodyClass' => ''])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Michele Mammucari">
    <meta name="color-scheme" content="light dark">
    <title>{{ $title ? "$title · " : '' }}{{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('images/sideNav/ghost.png') }}" type="image/png">
    <script>
        // Prima del CSS, per non mostrare per un attimo il tema sbagliato.
        document.documentElement.dataset.bsTheme = localStorage.getItem('theme')
            ?? (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="{{ $bodyClass }}">
    {{ $slot }}
</body>
</html>
