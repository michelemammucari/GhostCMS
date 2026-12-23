<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use Tests\TestCase;

class PostTest extends TestCase
{
    private function form(array $overrides = []): array
    {
        return $overrides + [
            'title' => 'Primo viaggio',
            'tag' => 'moto',
            'description' => 'Duecento chilometri.',
            'type' => 'Published',
            'category' => Category::firstOrCreate(['name' => 'Motori'])->id,
            'imageGallery' => 'null',
        ];
    }

    public function test_every_page_loads(): void
    {
        $user = $this->createUser();
        $this->createPost($user);
        $this->logIn($user);

        foreach (['/dashboard', '/dashboard/anna', '/site', '/blog/create', '/posts', '/drafts', '/scheduled',
            '/published', '/tags', '/tags/moto', '/posts/category', '/posts/category/Motori', '/gallery',
            '/gallery/add', '/blog/primo-viaggio', '/blog/primo-viaggio/edit'] as $url) {
            $this->assertSame(200, $this->get($url)->getStatusCode(), $url);
        }
    }

    public function test_user_can_create_a_post(): void
    {
        $user = $this->createUser();

        $this->logIn($user)->post('/blog/store', $this->form(['user_id' => $user->id]))->assertRedirect('/posts');

        $this->assertDatabaseHas('posts', ['slug' => 'primo-viaggio', 'user_id' => $user->id, 'type' => 'Published']);
        $this->get('/posts')->assertSee('Primo viaggio')->assertSee('Your post has been added!');
    }

    public function test_required_fields_are_validated(): void
    {
        $this->logIn($this->createUser())->post('/blog/store', [])
            ->assertSessionHasErrors(['title', 'description', 'type', 'tag', 'category']);
    }

    public function test_user_can_update_and_delete_a_post(): void
    {
        $user = $this->createUser();
        $post = $this->createPost($user);

        $this->logIn($user)->post('/blog/primo-viaggio/update', $this->form(['title' => 'Nuovo titolo', 'user_id' => $user->id]))
            ->assertRedirect('/posts');
        $this->assertSame('nuovo-titolo', $post->fresh()->slug);

        $this->post('/blog/nuovo-titolo/delete')->assertRedirect('/posts');
        $this->assertSame(0, Post::count());
    }

    public function test_lists_show_the_right_posts(): void
    {
        $anna = $this->createUser();
        $bruno = $this->createUser('bruno');
        foreach (['Draft', 'Scheduled', 'Published'] as $type) {
            $this->createPost($anna, ['title' => "Anna $type", 'type' => $type]);
            $this->createPost($bruno, ['title' => "Bruno $type", 'type' => $type]);
        }
        $this->logIn($anna);

        $this->get('/posts')->assertSee('Anna Draft')->assertSee('Anna Scheduled')->assertSee('Bruno Published')
            ->assertDontSee('Bruno Draft')->assertDontSee('Bruno Scheduled');
        $this->get('/drafts')->assertSee('Anna Draft')->assertDontSee('Bruno Draft')->assertDontSee('Anna Published');
        $this->get('/scheduled')->assertSee('Anna Scheduled')->assertDontSee('Bruno Scheduled');
        $this->get('/published')->assertSee('Anna Published')->assertSee('Bruno Published')->assertDontSee('Anna Draft');
        $this->get('/tags/moto')->assertSee('Bruno Published')->assertDontSee('Bruno Draft');
        $this->get('/posts/category/Motori')->assertSee('Anna Published')->assertDontSee('Anna Draft');
    }

    public function test_user_can_add_a_category(): void
    {
        $user = $this->createUser();

        $this->logIn($user)->post('/posts/category/add', ['name' => 'Viaggi', 'user_id' => $user->id])
            ->assertRedirect('/posts/category');

        $category = Category::where('name', 'Viaggi')->first();
        $this->assertDatabaseHas('gestione', ['user_id' => $user->id, 'category_id' => $category->id]);
    }
}
