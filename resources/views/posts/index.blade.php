<x-layout :title="$title">
    <x-slot:actions>
        <a href="{{ route('posts.create') }}" class="btn btn-ink"><x-icon name="plus" /> New post</a>
    </x-slot:actions>

    <nav class="tabs" aria-label="Post status">
        @foreach (['posts.index' => 'All posts', 'posts.drafts' => 'Drafts', 'posts.scheduled' => 'Scheduled', 'posts.published' => 'Published'] as $route => $label)
            <a href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>

    @if ($hasPosts)
        <form method="get" class="filters" data-auto-submit aria-label="Filter posts">
            <div>
                <label for="author" class="form-label">Author</label>
                <select name="author" id="author" class="form-select">
                    <option value="">All authors</option>
                    @foreach ($options['authors'] as $id => $name)
                        <option value="{{ $id }}" @selected(($filters['author'] ?? null) == $id)>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            @foreach (['tag' => 'tags', 'category' => 'categories'] as $filter => $plural)
                <div>
                    <label for="{{ $filter }}" class="form-label">{{ ucfirst($filter) }}</label>
                    <select name="{{ $filter }}" id="{{ $filter }}" class="form-select">
                        <option value="">All {{ $plural }}</option>
                        @foreach ($options[$plural] as $option)
                            <option @selected(($filters[$filter] ?? null) === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </div>
            @endforeach
            <div>
                <label for="access" class="form-label">Access</label>
                <select id="access" class="form-select" disabled title="Access levels are not available yet"><option>All access</option></select>
            </div>
            <button type="submit" class="btn btn-quiet no-js">Apply</button>
        </form>
    @endif

    @if ($posts->isNotEmpty())
        <x-post-list :posts="$posts" />
    @elseif ($hasPosts)
        <x-empty title="No posts match these filters"><a href="{{ url()->current() }}">Clear filters</a></x-empty>
    @else
        <x-empty title="Nothing here yet"><p class="text-muted-ghost">{{ $emptyText }}</p><a href="{{ route('posts.create') }}" class="btn btn-ink">Create a post</a></x-empty>
    @endif
</x-layout>
