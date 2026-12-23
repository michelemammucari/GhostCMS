<x-layout title="Your Profile">
    <form method="post" action="{{ route('profile.update', $user->username) }}" class="panel panel-pad" style="max-width: 36rem">
        @csrf
        <x-field name="name" label="Name" :value="$user->name" autocomplete="given-name" maxlength="255" required />
        <x-field name="surname" label="Last name" :value="$user->surname" autocomplete="family-name" maxlength="255" required />
        <x-field name="username" label="Username" :value="$user->username" autocomplete="username" autocapitalize="none" maxlength="255" required />
        <x-field name="email" label="Email" type="email" :value="$user->email" autocomplete="email" maxlength="255" required />
        <button type="submit" class="btn btn-ink">Save</button>
    </form>
</x-layout>
