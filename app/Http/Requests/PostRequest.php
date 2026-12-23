<?php

namespace App\Http\Requests;

use App\Models\Category;
use App\Models\Post;
use App\Support\ImageStore;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        $post = $this->route('post');

        return $post === null || $this->user()->can('update', $post);
    }

    protected function prepareForValidation(): void
    {
        // Valore storico dell'opzione "nessuna immagine" nel menu della galleria.
        if ($this->input('imageGallery') === 'null') {
            $this->merge(['imageGallery' => null]);
        }
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'tag' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'type' => ['required', Rule::in(Post::TYPES)],
            'published_at' => ['exclude_unless:type,Scheduled', 'required', 'date', 'after:now'],
            'category' => ['required', Rule::exists(Category::class, 'id')],
            'image' => ['nullable', ...ImageStore::RULES],
            'imageGallery' => ['nullable', Rule::exists('gallery', 'image_path')->where('user_id', $this->user()->id)],
            'remove_image' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'published_at.required' => 'Choose when the post should be published.',
            'published_at.after' => 'The publication date must be in the future.',
        ];
    }

    public function postAttributes(): array
    {
        return $this->safe()->only(['title', 'tag', 'description', 'type']) + [
            'category_id' => $this->validated('category'),
            'published_at' => match ($this->validated('type')) {
                'Scheduled' => $this->validated('published_at'),
                'Published' => $this->publishedSince(),
                default => null,
            },
        ];
    }

    /** Un post già pubblico conserva la sua data di pubblicazione. */
    private function publishedSince(): ?Carbon
    {
        $post = $this->route('post');

        return $post?->isLive() ? $post->published_at : now();
    }
}
