<x-layout title="Gallery">
    <x-slot:actions><a href="{{ route('gallery.create') }}" class="btn btn-ink"><x-icon name="plus" /> Add image</a></x-slot:actions>
    <p class="text-muted-ghost">Owner: <strong>{{ auth()->user()->name }} {{ auth()->user()->surname }}</strong></p>

    @if ($images->isEmpty())
        <x-empty icon="image" title="Your gallery is empty"><p class="text-muted-ghost mb-0">Images you add here can be reused in your posts.</p></x-empty>
    @else
        <ul class="gallery">
            @foreach ($images as $image)
                <li class="panel">
                    <img src="{{ $image->image_url }}" alt="{{ $image->title }}" loading="lazy">
                    <div class="gallery-caption">
                        {{ $image->title }}
                        <form method="post" action="{{ route('gallery.destroy', $image) }}" data-confirm="“{{ $image->title }}” will be removed from your gallery.">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-icon" aria-label="Delete {{ $image->title }}" title="Delete"><x-icon name="trash" /></button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</x-layout>
