<?php

namespace Tests\Feature;

use App\Models\Gallery;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class GalleryTest extends TestCase
{
    public function test_user_can_upload_an_image(): void
    {
        $user = $this->createUser();

        $this->logIn($user)->post('/gallery/add/upload', [
            'title' => 'Harley', 'user_id' => $user->id, 'image' => UploadedFile::fake()->image('moto.jpg'),
        ])->assertRedirect('/gallery');

        $image = Gallery::first();
        $this->assertFileExists(public_path('images/uploadImages/'.$image->image_path));
        $this->get('/gallery')->assertSee('Harley');
    }

    public function test_only_images_are_accepted(): void
    {
        $user = $this->createUser();

        $this->logIn($user)->post('/gallery/add/upload', [
            'title' => 'File', 'user_id' => $user->id, 'image' => UploadedFile::fake()->create('file.pdf', 10, 'application/pdf'),
        ])->assertSessionHasErrors('image');

        $this->assertSame(0, Gallery::count());
    }

    public function test_deleting_an_image_leaves_the_others_alone(): void
    {
        $bruno = $this->createUser('bruno');
        $other = $bruno->images()->create(['title' => 'Harley', 'image_path' => 'bruno.jpg']);
        $user = $this->createUser();
        $this->logIn($user);
        foreach (['a.jpg', 'b.jpg'] as $name) {
            $this->post('/gallery/add/upload', ['title' => 'Harley', 'image' => UploadedFile::fake()->image($name)]);
        }
        [$first, $second] = $user->images()->orderBy('id')->get();

        $this->post("/gallery/$first->id/delete")->assertRedirect('/gallery');
        $this->post("/gallery/$other->id/delete")->assertForbidden();

        $this->assertSame([$other->id, $second->id], Gallery::orderBy('id')->pluck('id')->all());
        $this->assertFileDoesNotExist(public_path('images/uploadImages/'.$first->image_path));
        $this->assertFileExists(public_path('images/uploadImages/'.$second->image_path));
    }

    public function test_file_used_by_a_post_survives_gallery_deletion(): void
    {
        $user = $this->createUser();
        $this->logIn($user)->post('/gallery/add/upload', ['title' => 'Harley', 'image' => UploadedFile::fake()->image('a.jpg')]);
        $image = Gallery::first();
        $this->createPost($user, ['image_path' => $image->image_path]);

        $this->post("/gallery/$image->id/delete");

        $this->assertFileExists(public_path('images/uploadImages/'.$image->image_path));
    }
}
