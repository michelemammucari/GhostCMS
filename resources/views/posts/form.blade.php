@php($editing = $post->exists)
<x-editor-page :title="$editing ? 'Edit your post' : 'Create a post'" :back="$editing ? route('posts.show', $post->slug) : route('posts.index')">
    <form method="post" action="{{ $editing ? route('posts.update', $post->slug) : route('posts.store') }}" enctype="multipart/form-data">
        @csrf
        <x-field name="title" label="Title" :value="$post->title" maxlength="255" required />

        <div class="row">
            <div class="col-sm-6"><x-field name="tag" label="Tag" :value="$post->tag" maxlength="255" required /></div>
            <div class="col-sm-6">
                <x-select name="category" label="Category" required>
                    <option value="">Select a category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category', $post->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </x-select>
            </div>
        </div>
        @if ($categories->isEmpty())
            <div class="alert alert-warning">Every post needs a category. <a href="{{ route('categories.index') }}">Create your first one</a>.</div>
        @endif

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" rows="8" required @class(['form-control', 'is-invalid' => $errors->has('description')])>{{ old('description', $post->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-sm-6">
                <x-select name="type" label="Status" required>
                    @foreach (App\Models\Post::TYPES as $type)
                        <option @selected(old('type', $post->status ?? 'Draft') === $type)>{{ $type }}</option>
                    @endforeach
                </x-select>
            </div>
            <div class="col-sm-6" id="schedule">
                <x-field name="published_at" label="Publish on" type="datetime-local" :value="$post->published_at?->isFuture() ? $post->published_at->format('Y-m-d\TH:i') : null" hint="Time zone: {{ config('app.timezone') }}" />
            </div>
        </div>

        <fieldset class="mb-3">
            <legend class="form-label fs-6">Image (optional)</legend>
            @if ($post->image_url)
                <img src="{{ $post->image_url }}" alt="Current image" class="preview mb-2">
                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" id="remove_image" name="remove_image" value="1" @checked(old('remove_image'))>
                    <label for="remove_image" class="form-check-label">Remove the current image</label>
                </div>
            @endif
            <x-select name="imageGallery" label="From your gallery">
                <option value="">{{ $gallery->isEmpty() ? 'Your gallery is empty' : 'No image selected' }}</option>
                @foreach ($gallery as $image)
                    <option value="{{ $image->image_path }}" @selected(old('imageGallery') === $image->image_path)>{{ $image->title }}</option>
                @endforeach
            </x-select>
            <x-field name="image" label="Or upload a new one" type="file" accept="image/jpeg,image/png,image/webp" data-preview="image-preview" hint="JPG, PNG or WebP, up to 5 MB. A gallery image takes priority." />
            <img id="image-preview" class="preview" alt="Preview of the selected file" hidden>
        </fieldset>

        <button type="submit" class="btn btn-ink">{{ $editing ? 'Save changes' : 'Submit post' }}</button>
    </form>
</x-editor-page>
