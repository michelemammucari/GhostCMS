<?php

namespace App\Http\Requests;

use App\Models\Category;
use App\Models\Post;
use App\Support\ImageStore;
use Illuminate\Foundation\Http\FormRequest;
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
            'category' => ['required', Rule::exists(Category::class, 'id')],
            'image' => ['nullable', ...ImageStore::RULES],
            'imageGallery' => ['nullable', Rule::exists('gallery', 'image_path')->where('user_id', $this->user()->id)],
            'remove_image' => ['boolean'],
        ];
    }

    public function postAttributes(): array
    {
        return $this->safe()->only(['title', 'tag', 'description', 'type'])
            + ['category_id' => $this->validated('category')];
    }
}
