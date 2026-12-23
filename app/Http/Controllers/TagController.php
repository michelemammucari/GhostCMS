<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TagController extends Controller
{
    public function index(): View
    {
        return view('tags.index', [
            'tags' => Post::live()->selectRaw('tag, count(*) as total')->groupBy('tag')->orderBy('tag')->get(),
        ]);
    }

    public function show(Request $request, string $tag): View
    {
        return view('tags.show', [
            'tag' => $tag,
            'posts' => Post::visibleTo($request->user())->where('tag', $tag)->with('user')->latest('updated_at')->get(),
        ]);
    }
}
