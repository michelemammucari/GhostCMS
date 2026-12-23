<x-layout :title="$post->title">
    @can('update', $post)
        <x-slot:actions>
            <div class="d-flex gap-2">
                <a href="{{ route('posts.edit', $post->slug) }}" class="btn btn-quiet"><x-icon name="edit" /> Edit</a>
                <form method="post" action="{{ route('posts.destroy', $post->slug) }}" data-confirm="“{{ $post->title }}” will be deleted permanently.">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger"><x-icon name="trash" /> Delete</button>
                </form>
            </div>
        </x-slot:actions>
    @endcan

    <article class="panel panel-pad">
        <div class="article">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <x-status :status="$post->status" />
                <span class="row-meta">By <strong>{{ $post->user->name }} {{ $post->user->surname }}</strong> · <x-post-date :post="$post" /></span>
            </div>
            @if ($post->image_url)
                <img src="{{ $post->image_url }}" alt="" class="mb-4">
            @endif
            <div class="article-text">{{ $post->description }}</div>
            <p class="row-meta mt-4 mb-0">
                Tag: <a href="{{ route('tags.show', $post->tag) }}">{{ $post->tag }}</a> ·
                Category: <a href="{{ route('categories.show', $post->category->name) }}">{{ $post->category->name }}</a>
            </p>
        </div>
    </article>
</x-layout>
