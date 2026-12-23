<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\UploadedFile;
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

    public function test_posts_of_others_cannot_be_read_as_draft_nor_changed(): void
    {
        $anna = $this->createUser();
        $draft = $this->createPost($anna, ['title' => 'Bozza segreta', 'type' => 'Draft']);
        $live = $this->createPost($anna, ['title' => 'Pubblico']);
        $this->logIn($this->createUser('bruno'));

        $this->get('/blog/pubblico')->assertOk();
        $this->get('/blog/bozza-segreta')->assertNotFound();
        foreach ([$draft, $live] as $post) {
            $this->get("/blog/$post->slug/edit")->assertForbidden();
            $this->post("/blog/$post->slug/update", $this->form(['title' => 'Rubato']))->assertForbidden();
            $this->post("/blog/$post->slug/delete")->assertForbidden();
        }

        $this->assertSame(['Bozza segreta', 'Pubblico'], $anna->posts()->orderBy('id')->pluck('title')->all());
    }

    public function test_author_is_always_the_logged_user(): void
    {
        $bruno = $this->createUser('bruno');
        $anna = $this->createUser();

        $this->logIn($anna)->post('/blog/store', $this->form(['user_id' => $bruno->id]));

        $this->assertSame($anna->id, Post::first()->user_id);
    }

    public function test_form_offers_the_users_categories_with_their_own_id(): void
    {
        $user = $this->createUser();
        Category::create(['name' => 'Altrui']);
        $this->logIn($user)->post('/posts/category/add', ['name' => 'Viaggi']);
        $id = Category::where('name', 'Viaggi')->value('id');

        $this->assertNotSame($user->id, $id);
        $this->get('/blog/create')->assertSee('<option value="'.$id.'"', false)->assertDontSee('Altrui');
    }

    public function test_new_category_is_listed_before_having_posts(): void
    {
        $this->logIn($this->createUser())->post('/posts/category/add', ['name' => 'Viaggi']);

        $this->get('/posts/category')->assertSee('Viaggi');
    }

    public function test_categories_added_in_a_row_are_all_linked_to_the_user(): void
    {
        $user = $this->createUser();
        $this->logIn($user);
        foreach (['Tech', 'Viaggi', 'Cucina', 'Cucina'] as $name) {
            $this->post('/posts/category/add', ['name' => $name]);
        }

        $this->assertSame(['Tech', 'Viaggi', 'Cucina'], $user->categories()->orderBy('category.id')->pluck('name')->all());
    }

    public function test_editing_keeps_slug_and_image_when_they_are_not_changed(): void
    {
        $user = $this->createUser();
        $this->logIn($user)->post('/blog/store', $this->form(['image' => UploadedFile::fake()->image('a.jpg')]));
        $post = Post::first();
        $path = public_path('images/uploadImages/'.$post->image_path);
        $this->assertFileExists($path);

        $this->post("/blog/$post->slug/update", $this->form(['description' => 'Nuovo testo']));

        $this->assertSame($post->slug, $post->fresh()->slug);
        $this->assertSame($post->image_path, $post->fresh()->image_path);
        $this->assertSame('Nuovo testo', $post->fresh()->description);

        $this->post("/blog/$post->slug/update", $this->form(['remove_image' => '1']));
        $this->assertNull($post->fresh()->image_url);
        $this->assertFileDoesNotExist($path);
    }

    public function test_post_images_must_be_images(): void
    {
        $this->logIn($this->createUser());
        foreach (['pagina.html' => '<script>alert(1)</script>', 'shell.php' => '<?php echo 1;', 'x.svg' => '<svg xmlns="http://www.w3.org/2000/svg"/>'] as $name => $content) {
            $this->post('/blog/store', $this->form(['image' => UploadedFile::fake()->createWithContent($name, $content)]))
                ->assertSessionHasErrors('image');
        }

        $this->assertSame(0, Post::count());
    }

    public function test_only_own_gallery_images_can_be_used(): void
    {
        $bruno = $this->createUser('bruno');
        $bruno->images()->create(['title' => 'Foto', 'image_path' => 'bruno.jpg']);

        $this->logIn($this->createUser())->post('/blog/store', $this->form(['imageGallery' => 'bruno.jpg']))
            ->assertSessionHasErrors('imageGallery');
    }

    public function test_missing_post_is_a_404(): void
    {
        $this->logIn($this->createUser());

        $this->get('/blog/non-esiste')->assertNotFound();
        $this->get('/blog/non-esiste/edit')->assertNotFound();
        $this->get('/posts/category/non-esiste')->assertNotFound();
    }

    public function test_difficult_titles_and_tags_still_get_a_working_address(): void
    {
        $user = $this->createUser();
        $this->logIn($user);
        foreach (['Create', '!!!', 'C#/slash'] as $title) {
            $this->post('/blog/store', $this->form(['title' => $title, 'tag' => 'a/b']));
            $this->get('/blog/'.Post::latest('id')->value('slug'))->assertOk()->assertSee($title);
        }

        $this->get(route('tags.show', 'a/b'))->assertOk()->assertSee('C#/slash');
    }

    public function test_scheduled_post_goes_public_at_its_date(): void
    {
        $anna = $this->createUser();
        $bruno = $this->createUser('bruno');
        $this->actingAs($anna)->post('/blog/store', $this->form([
            'title' => 'Programmato', 'type' => 'Scheduled', 'published_at' => now()->addDay()->format('Y-m-d\TH:i'),
        ]))->assertRedirect('/posts');

        $this->get('/scheduled')->assertSee('Programmato');
        $this->actingAs($bruno)->get('/published')->assertDontSee('Programmato');
        $this->get('/blog/programmato')->assertNotFound();

        $this->travel(2)->days();

        $this->get('/published')->assertSee('Programmato');
        $this->get('/blog/programmato')->assertOk();
        $this->get('/tags')->assertSee('moto');
        $this->actingAs($anna)->get('/scheduled')->assertDontSee('Programmato');
    }

    public function test_scheduling_needs_a_future_date(): void
    {
        $this->logIn($this->createUser());

        foreach ([null, now()->subHour()->format('Y-m-d\TH:i')] as $date) {
            $this->post('/blog/store', $this->form(['type' => 'Scheduled', 'published_at' => $date]))
                ->assertSessionHasErrors('published_at');
        }
    }

    public function test_old_scheduled_posts_without_a_date_stay_scheduled(): void
    {
        $user = $this->createUser();
        $this->createPost($user, ['title' => 'Vecchio', 'type' => 'Scheduled']);
        $this->logIn($user);

        $this->get('/scheduled')->assertSee('Vecchio');
        $this->get('/published')->assertDontSee('Vecchio');
    }

    public function test_editing_a_public_post_keeps_its_publication_date(): void
    {
        $user = $this->createUser();
        $post = $this->createPost($user, ['type' => 'Scheduled', 'published_at' => now()->subWeek()->startOfSecond()]);

        $this->logIn($user)->post("/blog/$post->slug/update", $this->form(['type' => 'Published']));

        $this->assertSame('Published', $post->fresh()->type);
        $this->assertTrue($post->published_at->equalTo($post->fresh()->published_at));
    }

    public function test_list_can_be_filtered(): void
    {
        $anna = $this->createUser();
        $bruno = $this->createUser('bruno');
        $travel = Category::create(['name' => 'Viaggi']);
        $this->createPost($anna, ['title' => 'Post di Anna']);
        $this->createPost($bruno, ['title' => 'Post di Bruno', 'tag' => 'mare', 'category_id' => $travel->id]);
        $this->logIn($anna);

        foreach (["author=$bruno->id", 'tag=mare', 'category=Viaggi'] as $filter) {
            $this->get("/posts?$filter")->assertSee('Post di Bruno')->assertDontSee('Post di Anna');
        }
        $this->get('/posts?tag=mare&category=Motori')->assertSee('No posts match these filters');
        $this->get('/drafts')->assertSee('Nothing here yet');
    }

    public function test_filters_do_not_reveal_drafts_of_others(): void
    {
        $this->createPost($this->createUser('bruno'), ['tag' => 'segreto', 'type' => 'Draft']);

        $this->logIn($this->createUser())->get('/posts')->assertDontSee('segreto');
    }
}
