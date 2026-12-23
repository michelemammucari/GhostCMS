<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginRequest extends FormRequest
{
    private const MAX_ATTEMPTS = 5;

    public function rules(): array
    {
        return [
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Prova ad autenticare l'utente e restituisce l'eventuale messaggio di errore.
     */
    public function attemptLogin(): ?string
    {
        $key = 'login:'.Str::lower($this->string('username')).'|'.$this->ip();

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            return 'Too many attempts. Try again in '.RateLimiter::availableIn($key).' seconds.';
        }

        if (! Auth::attempt($this->only('username', 'password'))) {
            RateLimiter::hit($key);

            return 'Incorrect username or password';
        }

        RateLimiter::clear($key);
        $this->session()->regenerate();

        return null;
    }
}
