<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/YourSite', fn () => view('site.public'))->name('site.public');

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'login'])->name('login');
    Route::get('/auth/login', [AuthController::class, 'login'])->name('auth.Login');
    Route::get('/auth/register', [AuthController::class, 'register'])->name('auth.Register');

    Route::middleware('throttle:20,1')->group(function () {
        Route::post('/auth/save', [AuthController::class, 'save'])->name('auth.Save');
        Route::post('/auth/check', [AuthController::class, 'check'])->name('auth.Check');
    });
});

// no_store: dopo il logout il tasto Indietro non deve mostrare pagine riservate.
Route::middleware(['auth', 'cache.headers:no_store;private'])->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.Logout');

    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/dashboard/{user:username}', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/dashboard/{user:username}/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/site', fn () => view('site.preview'))->name('site.preview');

    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::get('/drafts', [PostController::class, 'drafts'])->name('posts.drafts');
    Route::get('/scheduled', [PostController::class, 'scheduled'])->name('posts.scheduled');
    Route::get('/published', [PostController::class, 'published'])->name('posts.published');

    Route::get('/blog/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/blog/store', [PostController::class, 'store'])->name('posts.store');
    Route::get('/blog/{post:slug}', [PostController::class, 'show'])->name('posts.show');
    Route::get('/blog/{post:slug}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::post('/blog/{post:slug}/update', [PostController::class, 'update'])->name('posts.update');
    Route::post('/blog/{post:slug}/delete', [PostController::class, 'destroy'])->name('posts.destroy');

    // Tag e categorie sono testo libero e possono contenere una barra.
    Route::get('/tags', [TagController::class, 'index'])->name('tags.index');
    Route::get('/tags/{tag}', [TagController::class, 'show'])->where('tag', '.+')->name('tags.show');
    Route::get('/posts/category', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/posts/category/add', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/posts/category/{name}', [CategoryController::class, 'show'])->where('name', '.+')->name('categories.show');

    Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
    Route::get('/gallery/add', [GalleryController::class, 'create'])->name('gallery.create');
    Route::post('/gallery/add/upload', [GalleryController::class, 'store'])->name('gallery.store');
    Route::post('/gallery/{image}/delete', [GalleryController::class, 'destroy'])->name('gallery.destroy');
});
