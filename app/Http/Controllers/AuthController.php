<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function login(): View
    {
        return view('auth.Login');
    }

    public function register(): View
    {
        return view('auth.Register');
    }

    public function save(RegisterRequest $request): RedirectResponse
    {
        User::create($request->validated());

        return redirect('/')->with('Success', 'Your account has been created. You can log in now.');
    }

    public function check(LoginRequest $request): RedirectResponse
    {
        if ($error = $request->attemptLogin()) {
            return back()->withInput($request->only('username'))->with('Fail', $error);
        }

        $user = $request->user();

        return redirect()->intended('/dashboard')->with('Success', "Welcome {$user->name} {$user->surname}!");
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
