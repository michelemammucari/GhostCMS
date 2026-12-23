<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('welcome', ['utenti' => User::oldest('id')->take(5)->get()]);
    }
}
