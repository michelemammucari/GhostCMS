<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    private function registration(array $overrides = []): array
    {
        return $overrides + [
            'name' => 'Anna',
            'surname' => 'Rossi',
            'username' => 'anna',
            'email' => 'anna@example.test',
            'password' => self::PASSWORD,
        ];
    }

    public function test_public_pages_are_reachable(): void
    {
        foreach (['/', '/auth/login', '/auth/register', '/YourSite'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_user_can_register(): void
    {
        $this->post('/auth/save', $this->registration())->assertRedirect('/');

        $user = User::where('username', 'anna')->first();
        $this->assertTrue(Hash::check(self::PASSWORD, $user->password));
    }

    public function test_username_and_email_must_be_free(): void
    {
        $this->createUser();

        $this->post('/auth/save', $this->registration())->assertSessionHasErrors(['username', 'email']);
    }

    public function test_user_can_log_in_and_sees_a_welcome(): void
    {
        $this->logIn($this->createUser());

        $this->get('/dashboard')->assertOk()->assertSee('Welcome Anna Rossi!');
    }

    public function test_wrong_password_is_rejected(): void
    {
        $this->createUser();

        $this->from('/')->post('/auth/check', ['username' => 'anna', 'password' => 'wrong-password'])
            ->assertRedirect('/');
        $this->get('/dashboard')->assertRedirect('/');
    }

    public function test_guests_are_sent_to_login(): void
    {
        foreach (['/dashboard', '/posts', '/gallery', '/blog/create', '/site'] as $url) {
            $this->get($url)->assertRedirect('/');
        }
    }

    public function test_user_can_update_profile(): void
    {
        $user = $this->createUser();

        $this->logIn($user)->post('/dashboard/anna/update', [
            'name' => 'Annalisa', 'surname' => 'Rossi', 'username' => 'annalisa', 'email' => 'nuova@example.test',
        ]);

        $this->assertSame('annalisa', $user->fresh()->username);
        $this->assertSame('nuova@example.test', $user->fresh()->email);
    }
}
