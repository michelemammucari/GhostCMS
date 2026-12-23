<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Support\ImageStore;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PostController extends Controller
{
    public function __construct(private readonly ImageStore $images) {}

    public function index(Request $request): View
    {
        return $this->list('blog.post', Post::visibleTo($request->user()));
    }

    public function drafts(Request $request): View
    {
        return $this->list('blog.drafts', $request->user()->posts()->where('type', 'Draft'));
    }

    public function scheduled(Request $request): View
    {
        return $this->list('blog.scheduled', $request->user()->posts()->where('type', 'Scheduled'));
    }

    public function published(): View
    {
        return $this->list('blog.published', Post::live());
    }

    private function list(string $view, $query): View
    {
        return view($view, ['posts' => $query->with('user')->latest('updated_at')->get()]);
    }

    public function create(Request $request): View
    {
        return view('blog.createPost', [
            'gallery' => $request->user()->images,
            'categories' => $request->user()->categories()->orderBy('name')->get(),
        ]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $request->user()->posts()->create($request->postAttributes() + [
            'image_path' => $this->chosenImage($request) ?? Post::NO_IMAGE,
        ]);

        return redirect('/posts')->with('message', 'Your post has been added!');
    }

    public function show(Post $post): View
    {
        Gate::authorize('view', $post);

        return view('blog.show', ['post' => $post->load('user', 'category')]);
    }

    public function edit(Request $request, Post $post): View
    {
        Gate::authorize('update', $post);

        return view('blog.edit', [
            'post' => $post,
            'gallery' => $request->user()->images,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $previousImage = $post->image_path;
        $post->fill($request->postAttributes());

        // L'indirizzo cambia solo insieme al titolo.
        if ($post->isDirty('title')) {
            $post->slug = SlugService::createSlug(Post::class, 'slug', $post->title);
        }

        if ($image = $this->chosenImage($request)) {
            $post->image_path = $image;
        } elseif ($request->boolean('remove_image')) {
            $post->image_path = Post::NO_IMAGE;
        }

        $post->save();
        $this->images->deleteIfUnused($previousImage);

        return redirect('/posts')->with('message', 'Your post has been updated!');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);

        $post->delete();
        $this->images->deleteIfUnused($post->image_path);

        return redirect('/posts')->with('message', 'Your post has been deleted.');
    }

    /** Immagine scelta dalla galleria o, in alternativa, appena caricata. */
    private function chosenImage(PostRequest $request): ?string
    {
        return $request->validated('imageGallery')
            ?? ($request->hasFile('image') ? $this->images->store($request->file('image')) : null);
    }
}
