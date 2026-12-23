<x-editor-page title="Add an image" :back="route('gallery.index')">
    <form method="post" action="{{ route('gallery.store') }}" enctype="multipart/form-data">
        @csrf
        <x-field name="title" label="Title" maxlength="255" required />
        <x-field name="image" label="File" type="file" accept="image/jpeg,image/png,image/webp" data-preview="image-preview" hint="JPG, PNG or WebP, up to 5 MB" required />
        <img id="image-preview" class="preview mb-3" alt="Preview of the selected file" hidden>
        <button type="submit" class="btn btn-ink">Add</button>
    </form>
</x-editor-page>
