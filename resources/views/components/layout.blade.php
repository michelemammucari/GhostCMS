@props(['title'])
@php($user = auth()->user())
<x-html :title="$title">
    <a href="#main" class="skip-link">Skip to content</a>

    <header class="topbar d-lg-none">
        <button type="button" class="btn btn-quiet btn-icon" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar" aria-label="Open menu"><x-icon name="menu" /></button>
        <a href="{{ route('dashboard') }}" class="brand"><img src="{{ asset('images/sideNav/ghost.png') }}" alt="" class="logo-dark-ink"> Ghost</a>
        <a href="{{ route('posts.create') }}" class="btn btn-ink btn-icon" aria-label="New post"><x-icon name="plus" /></a>
    </header>

    <aside class="sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar" aria-label="Menu">
        <div class="sidebar-body">
            <div class="d-flex align-items-center justify-content-between">
                <a href="{{ route('dashboard') }}" class="brand"><img src="{{ asset('images/sideNav/ghost.png') }}" alt="" class="logo-dark-ink"> Ghost</a>
                <button type="button" class="btn-close d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Close menu"></button>
            </div>

            <nav aria-label="Main" class="d-grid gap-4">
                <ul class="nav-group">
                    <li><x-nav-link :href="route('dashboard')" icon="home" :active="request()->routeIs('dashboard')">Dashboard</x-nav-link></li>
                    <li>
                        <x-nav-link :href="route('site.preview')" icon="window" :active="request()->routeIs('site.preview')">View site</x-nav-link>
                        <a href="{{ route('site.public') }}" class="nav-extra" aria-label="Open the public site" title="Open the public site"><x-icon name="open" /></a>
                    </li>
                </ul>
                <ul class="nav-group">
                    <li>
                        <x-nav-link :href="route('posts.index')" icon="edit" :active="request()->routeIs('posts.index', 'posts.show')">Posts</x-nav-link>
                        <a href="{{ route('posts.create') }}" class="nav-extra" aria-label="New post" title="New post"><x-icon name="plus" /></a>
                    </li>
                    <li><x-nav-link :href="route('posts.drafts')" :active="request()->routeIs('posts.drafts')">Drafts</x-nav-link></li>
                    <li><x-nav-link :href="route('posts.scheduled')" :active="request()->routeIs('posts.scheduled')">Scheduled</x-nav-link></li>
                    <li><x-nav-link :href="route('posts.published')" :active="request()->routeIs('posts.published')">Published</x-nav-link></li>
                    <li><x-nav-link :href="route('categories.index')" :active="request()->routeIs('categories.*')">Categories</x-nav-link></li>
                </ul>
                <ul class="nav-group">
                    <li><x-nav-link :href="route('tags.index')" icon="tag" :active="request()->routeIs('tags.*')">Tags</x-nav-link></li>
                    <li><x-nav-link :href="route('gallery.index')" icon="image" :active="request()->routeIs('gallery.*')">Gallery</x-nav-link></li>
                </ul>
            </nav>

            <div class="account">
                <x-nav-link :href="route('profile.edit', $user->username)" icon="user" :active="request()->routeIs('profile.*')"><span class="text-truncate">{{ $user->name }}</span></x-nav-link>
                <x-theme-toggle />
                <form method="post" action="{{ route('auth.Logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-quiet btn-icon" aria-label="Log out" title="Log out"><x-icon name="logout" /></button>
                </form>
            </div>
        </div>
    </aside>

    <div class="shell">
        <main id="main" class="content" tabindex="-1">
            <div class="page-head">
                <h1>{{ $title }}</h1>
                {{ $actions ?? '' }}
            </div>
            <x-flash />
            {{ $slot }}
        </main>
    </div>

    <x-confirm-dialog />
</x-html>
