<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileRequest extends FormRequest
{
    /**
     * Ognuno può modificare solo il proprio profilo. In registrazione non c'è un utente nell'indirizzo.
     */
    public function authorize(): bool
    {
        $target = $this->route('user');

        return $target === null || $target->is($this->user());
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
            // Lo username compare nell'indirizzo del profilo: niente barre.
            'username' => ['required', 'string', 'max:255', 'not_regex:#[/\\\\]#', Rule::unique(User::class)->ignore($this->user())],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)->ignore($this->user())],
        ];
    }
}
