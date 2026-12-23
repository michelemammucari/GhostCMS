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

    public function test_profile_of_another_user_cannot_be_changed(): void
    {
        $bruno = $this->createUser('bruno');
        $data = ['name' => 'X', 'surname' => 'Y', 'username' => 'bruno', 'email' => 'x@example.test'];

        $this->logIn($this->createUser())->post('/dashboard/bruno/update', $data)->assertForbidden();
        $this->get('/dashboard/bruno')->assertForbidden();

        $this->assertSame('bruno@example.test', $bruno->fresh()->email);
    }

    public function test_profile_cannot_take_a_used_username_or_email(): void
    {
        $this->createUser('bruno');

        $this->logIn($this->createUser())->post('/dashboard/anna/update', [
            'name' => 'Anna', 'surname' => 'Rossi', 'username' => 'bruno', 'email' => 'bruno@example.test',
        ])->assertSessionHasErrors(['username', 'email']);
    }

    public function test_repeated_wrong_passwords_are_blocked(): void
    {
        $user = $this->createUser();
        foreach (range(1, 5) as $i) {
            $this->post('/auth/check', ['username' => 'anna', 'password' => "wrong-$i"]);
        }

        $this->post('/auth/check', ['username' => 'anna', 'password' => self::PASSWORD]);

        $this->assertGuest();
        $this->assertStringContainsString('Too many attempts', session('Fail'));
    }

    public function test_session_id_changes_at_login(): void
    {
        $user = $this->createUser();
        $this->get('/');
        $before = session()->getId();

        $this->logIn($user);

        $this->assertNotSame($before, session()->getId());
    }

    public function test_short_passwords_are_refused_and_long_ones_accepted(): void
    {
        $this->post('/auth/save', $this->registration(['password' => 'short']))->assertSessionHasErrors('password');
        $this->post('/auth/save', $this->registration(['password' => str_repeat('lunga ', 8)]))->assertSessionHasNoErrors();
    }

    public function test_logout_needs_a_post_and_ends_the_session(): void
    {
        $this->logIn($this->createUser());

        $this->get('/auth/logout')->assertStatus(405);
        $this->post('/auth/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_private_pages_are_not_cached(): void
    {
        $this->logIn($this->createUser());

        $this->assertStringContainsString('no-store', $this->get('/dashboard')->headers->get('Cache-Control'));
    }

    public function test_session_of_a_deleted_user_goes_back_to_login(): void
    {
        $user = $this->createUser();
        $this->logIn($user);
        $user->delete();
        auth()->forgetGuards();

        $this->get('/dashboard')->assertRedirect('/');
    }
}
