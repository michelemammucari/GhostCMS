<x-layout title="Tags">
    @if ($tags->isEmpty())
        <x-empty icon="tag" title="No tags yet"><p class="text-muted-ghost mb-0">Tags appear here once a post that uses them is published.</p></x-empty>
    @else
        <ul class="rows panel">
            @foreach ($tags as $tag)
                <li class="row-item">
                    <div>
                        <a href="{{ route('tags.show', $tag->tag) }}" class="row-title">{{ $tag->tag }}</a>
                        <div class="row-meta">{{ Str::slug($tag->tag) }}</div>
                    </div>
                    <span class="row-meta">{{ $tag->total }} {{ Str::plural('post', (int) $tag->total) }}</span>
                </li>
            @endforeach
        </ul>
    @endif
</x-layout>
