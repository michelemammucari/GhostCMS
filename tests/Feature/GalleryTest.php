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
}
