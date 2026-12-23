<x-auth-page title="First, create an account." logo="GhostPro_logo.png">
    <p class="text-center text-muted-ghost mb-4">Then you can start writing your first post.</p>
    <x-flash />
    <form method="post" action="{{ route('auth.Save') }}" class="panel panel-pad">
        @csrf
        <x-field name="name" label="Name" autocomplete="given-name" maxlength="255" required autofocus />
        <x-field name="surname" label="Surname" autocomplete="family-name" maxlength="255" required />
        <x-field name="username" label="Username" autocomplete="username" autocapitalize="none" maxlength="255" required />
        <x-field name="email" label="Email" type="email" autocomplete="email" placeholder="jamie@example.com" maxlength="255" required />
        <x-field name="password" label="Password" type="password" autocomplete="new-password" minlength="10" maxlength="72" hint="At least 10 characters, but more is fine too" required />
        <button type="submit" class="btn btn-ink w-100">Continue</button>
    </form>
    <p class="text-center text-muted-ghost mt-4">Already have an account? <a href="{{ route('login') }}">Log in to Ghost</a></p>
</x-auth-page>
