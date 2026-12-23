<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Support\ImageStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function __construct(private readonly ImageStore $images) {}

    public function index(Request $request): View
    {
        return view('blog.galleryView', ['images' => $request->user()->images()->latest('id')->get()]);
    }

    public function create(): View
    {
        return view('blog.addImage');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'image' => ['required', ...ImageStore::RULES],
        ]);

        $request->user()->images()->create([
            'title' => $request->input('title'),
            'image_path' => $this->images->store($request->file('image')),
        ]);

        return redirect('/gallery')->with('message', 'Your image has been added!');
    }

    public function destroy(Gallery $image): RedirectResponse
    {
        Gate::authorize('delete', $image);

        $image->delete();
        $this->images->deleteIfUnused($image->image_path);

        return redirect('/gallery')->with('message', 'Your image has been deleted.');
    }
}
