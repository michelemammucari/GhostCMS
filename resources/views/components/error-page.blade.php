@props(['code', 'title'])
<x-auth-page :title="$title">
    <div class="text-center">
        <p class="text-muted-ghost">{{ $slot }}</p>
        <p class="row-meta">Error {{ $code }}</p>
        <a href="{{ url('/') }}" class="btn btn-ink">Back to Ghost</a>
    </div>
</x-auth-page>
