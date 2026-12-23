<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use App\Support\ImageStore;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PostController extends Controller
{
    public function __construct(private readonly ImageStore $images) {}

    public function index(Request $request): View
    {
        return $this->list($request, Post::visibleTo($request->user()), 'Posts', 'Write something and it will show up here.');
    }

    public function drafts(Request $request): View
    {
        return $this->list($request, $request->user()->posts()->where('type', 'Draft')->getQuery(), 'Drafts', 'Posts you save as drafts stay here until you publish them.');
    }

    public function scheduled(Request $request): View
    {
        return $this->list($request, $request->user()->posts()->pending()->getQuery(), 'Scheduled', 'Posts waiting for their publication date.');
    }

    public function published(Request $request): View
    {
        return $this->list($request, Post::live(), 'Published', 'No one has published anything yet.');
    }

    private function list(Request $request, Builder $query, string $title, string $emptyText): View
    {
        $filters = $request->validate([
            'author' => ['nullable', 'integer'],
            'tag' => ['nullable', 'string'],
            'category' => ['nullable', 'string'],
        ]);
        $all = $query->with('user', 'category')->latest('updated_at')->latest('id')->get();

        return view('posts.index', [
            'title' => $title,
            'emptyText' => $emptyText,
            'filters' => $filters,
            'hasPosts' => $all->isNotEmpty(),
            'options' => [
                'authors' => $all->pluck('user')->unique('id')->mapWithKeys(fn (User $user) => [$user->id => "$user->name $user->surname"])->sort(),
                'tags' => $all->pluck('tag')->unique()->sort(),
                'categories' => $all->pluck('category.name')->unique()->sort(),
            ],
            'posts' => $all
                ->when($filters['author'] ?? null, fn ($posts, $author) => $posts->where('user_id', (int) $author))
                ->when($filters['tag'] ?? null, fn ($posts, $tag) => $posts->where('tag', $tag))
                ->when($filters['category'] ?? null, fn ($posts, $category) => $posts->where('category.name', $category)),
        ]);
    }

    public function create(Request $request): View
    {
        return view('posts.form', [
            'post' => new Post,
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

        return view('posts.show', ['post' => $post->load('user', 'category')]);
    }

    public function edit(Request $request, Post $post): View
    {
        Gate::authorize('update', $post);

        return view('posts.form', [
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
