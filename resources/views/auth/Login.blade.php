<x-auth-page title="Welcome back.">
    <p class="text-center text-muted-ghost mb-4">Continue to your blog</p>
    <x-flash />
    <form method="post" action="{{ route('auth.Check') }}" class="panel panel-pad">
        @csrf
        <x-field name="username" label="Username" autocomplete="username" autocapitalize="none" required autofocus />
        <x-field name="password" label="Password" type="password" autocomplete="current-password" required />
        <button type="submit" class="btn btn-ink w-100">Log in</button>
    </form>
    <p class="text-center text-muted-ghost mt-4">Don't have a Ghost blog yet? <a href="{{ route('auth.Register') }}">Get started here</a></p>
</x-auth-page>
