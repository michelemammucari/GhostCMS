<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $own = $request->user()->categories()->pluck('category.id');

        // Nei dati esistenti possono esserci categorie diverse con lo stesso nome: si contano insieme.
        $categories = Category::query()
            ->withCount(['posts as total' => fn ($query) => $query->live()])
            ->orderBy('name')
            ->get()
            ->filter(fn (Category $category) => $category->total > 0 || $own->contains($category->id))
            ->groupBy('name')
            ->map->sum('total');

        return view('categories.index', ['categories' => $categories]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(['name' => ['required', 'string', 'max:255']]);

        $category = Category::firstOrCreate($validated);
        $request->user()->categories()->syncWithoutDetaching($category);

        return redirect('/posts/category')->with('message', 'Your category has been added!');
    }

    public function show(string $name): View
    {
        $ids = Category::where('name', $name)->pluck('id');
        abort_if($ids->isEmpty(), 404);

        return view('categories.show', [
            'name' => $name,
            'posts' => Post::live()->whereIn('category_id', $ids)->with('user')->latest('updated_at')->get(),
        ]);
    }
}
