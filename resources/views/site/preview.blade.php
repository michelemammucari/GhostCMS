<x-layout title="View site">
    <x-slot:actions><a href="{{ route('site.public') }}" class="btn btn-quiet"><x-icon name="open" /> Open the public site</a></x-slot:actions>
    <div class="panel overflow-hidden"><x-site heading="h2" /></div>
</x-layout>
