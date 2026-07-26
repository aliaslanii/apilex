<?php

namespace AliAslani\Scramble\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showLoginForm(): View|RedirectResponse
    {
        if (session()->get('api_docs_authenticated') === true) {
            return redirect()->to(config('api-docs.ui_route', '/docs/api'));
        }

        return view('api-docs::login');
    }

    public function login(Request $request): RedirectResponse
    {
        $username = config('api-docs.auth.username', 'admin');
        $password = config('api-docs.auth.password', 'secret');

        $inputUsername = $request->input('username');
        $inputPassword = $request->input('password');

        if ($inputUsername === $username && $inputPassword === $password) {
            $request->session()->put('api_docs_authenticated', true);

            return redirect()->intended(config('api-docs.ui_route', '/docs/api'));
        }

        return redirect()->back()->with('error', 'Invalid username or password.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('api_docs_authenticated');

        return redirect()->to(route('api-docs.login'));
    }
}
