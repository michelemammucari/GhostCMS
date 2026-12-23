<x-layout title="Categories">
    <form method="post" action="{{ route('categories.store') }}" class="panel panel-pad mb-4" style="max-width: 36rem">
        @csrf
        <x-field name="name" label="New category" placeholder="Your category" maxlength="255" required />
        <button type="submit" class="btn btn-ink"><x-icon name="plus" /> Add category</button>
    </form>

    @if ($categories->isEmpty())
        <x-empty title="No categories yet"><p class="text-muted-ghost mb-0">Every post needs one: add your first category above.</p></x-empty>
    @else
        <ul class="rows panel">
            @foreach ($categories as $name => $total)
                <li class="row-item">
                    <div><a href="{{ route('categories.show', $name) }}" class="row-title">{{ $name }}</a></div>
                    <span class="row-meta">{{ $total }} {{ Str::plural('post', $total) }}</span>
                </li>
            @endforeach
        </ul>
    @endif
</x-layout>
