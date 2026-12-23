<?php

namespace Tests;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication, RefreshDatabase;

    protected const PASSWORD = 'password1234';

    private string $publicPath;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        // Gli upload dei test finiscono in una cartella temporanea, non in public/.
        $this->publicPath = sys_get_temp_dir().'/ghostcms-'.uniqid();
        File::makeDirectory($this->publicPath);
        $this->app->usePublicPath($this->publicPath);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->publicPath);

        parent::tearDown();
    }

    protected function createUser(string $username = 'anna'): User
    {
        return User::create([
            'name' => ucfirst($username),
            'surname' => 'Rossi',
            'username' => $username,
            'email' => "$username@example.test",
            'password' => Hash::make(self::PASSWORD),
        ]);
    }

    protected function logIn(User $user): self
    {
        $this->post('/auth/check', ['username' => $user->username, 'password' => self::PASSWORD])
            ->assertRedirect('/dashboard');

        return $this;
    }

    protected function createPost(User $user, array $attributes = []): Post
    {
        $category = Category::firstOrCreate(['name' => 'Motori']);

        return Post::create($attributes + [
            'title' => 'Primo viaggio',
            'tag' => 'moto',
            'description' => 'Duecento chilometri.',
            'type' => 'Published',
            'image_path' => 'null',
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);
    }
}
