@props(['post'])
@if ($post->status === 'Scheduled' && $post->published_at)
    Scheduled for <time datetime="{{ $post->published_at->toIso8601String() }}">{{ $post->published_at->format('j M Y, H:i') }}</time>
@elseif ($post->status === 'Scheduled')
    No publication date yet
@elseif ($post->status === 'Published' && $post->published_at)
    Published on <time datetime="{{ $post->published_at->toIso8601String() }}">{{ $post->published_at->format('j M Y') }}</time>
@else
    Updated on <time datetime="{{ $post->updated_at?->toIso8601String() }}">{{ $post->updated_at?->format('j M Y') }}</time>
@endif
