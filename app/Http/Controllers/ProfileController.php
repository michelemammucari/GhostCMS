<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request, User $user): View
    {
        abort_unless($user->is($request->user()), 403);

        return view('auth.editProfile', ['user' => $user]);
    }

    public function update(ProfileRequest $request, User $user): RedirectResponse
    {
        $user->update($request->validated());

        return redirect()->route('profile.edit', $user->username)->with('Success', 'Your profile has been updated.');
    }
}
