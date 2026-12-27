<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Inicia sesión sin contraseña, solo para practicar. Con /login?user=2 entra el usuario 2. */
class SignInController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        Auth::loginUsingId($request->integer('user', 1));
        $request->session()->regenerate();

        return redirect()->intended(route('events.index'));
    }
}
