@props(['posts'])
<ul class="rows panel">
    @foreach ($posts as $post)
        <li class="row-item">
            <div>
                <a href="{{ route('posts.show', $post->slug) }}" class="row-title">{{ $post->title }}</a>
                <div class="row-meta">By {{ $post->user->name }} {{ $post->user->surname }} · <x-post-date :post="$post" /></div>
            </div>
            <x-status :status="$post->status" />
        </li>
    @endforeach
</ul>
