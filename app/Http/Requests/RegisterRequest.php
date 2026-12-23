<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rules\Password;

class RegisterRequest extends ProfileRequest
{
    public function rules(): array
    {
        return parent::rules() + [
            // bcrypt considera solo i primi 72 byte.
            'password' => ['required', 'string', Password::min(10), 'max:72'],
        ];
    }
}
