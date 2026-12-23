@props(['title', 'back'])
<x-html :title="$title" body-class="storm">
    <main class="panel panel-pad">
        <div class="page-head">
            <h1 class="d-flex align-items-center gap-2"><img src="{{ asset('images/sideNav/ghost.png') }}" alt="" width="40" height="40" class="logo-dark-ink"> {{ $title }}</h1>
            <a href="{{ $back }}" class="btn btn-quiet">Cancel</a>
        </div>
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">Please check the highlighted fields.</div>
        @endif
        {{ $slot }}
    </main>
</x-html>
