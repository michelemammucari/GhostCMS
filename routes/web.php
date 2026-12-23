<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\GalleryController;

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

Route::get('/YourSite', fn () => view('viewSite'))->name('site.public');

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
    Route::get('/site', fn () => view('site'))->name('site.preview');

    Route::get('/blog/create', [BlogController::class, 'create']);
    Route::post('/blog/store', [BlogController::class, 'store'])->name('blog.Store');
    Route::get('/posts', [BlogController::class, 'postsView'])->name('blog.Post');
    Route::get('/drafts', [BlogController::class, 'draftsView'])->name('blog.Drafts');
    Route::get('/scheduled', [BlogController::class, 'scheduledView'])->name('blog.Scheduled');
    Route::get('/published', [BlogController::class, 'publishedView'])->name('blog.Published');
    Route::get('/tags', [BlogController::class, 'tagView'])->name('blog.Tag');
    Route::get('/tags/{tag}', [BlogController::class, 'showTags'])->name('blog.ShowTags');
    Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.Show');
    Route::get('/blog/{slug}/edit', [BlogController::class, 'edit'])->name('blog.Edit');
    Route::post('/blog/{slug}/update', [BlogController::class, 'update'])->name('blog.Update');
    Route::post('/blog/{slug}/delete', [BlogController::class, 'delete'])->name('blog.Delete');
    Route::get('/gallery', [GalleryController::class, 'gallery']);
    Route::get('/gallery/add', [GalleryController::class, 'addImageviews']);
    Route::post('/gallery/{title}/delete', [GalleryController::class, 'delete']);
    Route::post('/gallery/add/upload', [GalleryController::class, 'upload'])->name('gallery.Upload');
    Route::get('/posts/category', [BlogController::class, 'categoryView'])->name('blog.Category');
    Route::post('/posts/category/add', [BlogController::class, 'addCategory'])->name('blog.AddCategory');
    Route::get('/posts/category/{name}', [BlogController::class, 'showCategory'])->name('blog.showCategory');
});
