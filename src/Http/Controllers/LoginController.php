<?php

namespace AliAslani\Apilex\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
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
        $credentials = $this->configuredCredentials();

        if ($credentials === null) {
            return redirect()->back()->with('error', 'Login is not configured. Set API_DOCS_USERNAME and API_DOCS_PASSWORD.');
        }

        [$username, $password] = $credentials;

        $usernameMatches = hash_equals($username, $request->string('username')->toString());
        $passwordMatches = $this->passwordMatches($password, $request->string('password')->toString());

        if ($usernameMatches && $passwordMatches) {
            $request->session()->regenerate();
            $request->session()->put('api_docs_authenticated', true);

            return redirect()->intended(config('api-docs.ui_route', '/docs/api'));
        }

        return redirect()->back()->with('error', 'Invalid username or password.');
    }

    /**
     * @return array{string, string}|null
     */
    private function configuredCredentials(): ?array
    {
        $username = config('api-docs.auth.username');
        $password = config('api-docs.auth.password');

        if (is_string($username) && $username !== '' && is_string($password) && $password !== '') {
            return [$username, $password];
        }

        // Default credentials are only allowed for local development.
        return app()->environment('local') ? ['admin', 'secret'] : null;
    }

    private function passwordMatches(string $configured, string $input): bool
    {
        if (Hash::info($configured)['algoName'] !== 'unknown') {
            return Hash::check($input, $configured);
        }

        return hash_equals($configured, $input);
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('api_docs_authenticated');

        return redirect()->to(route('api-docs.login'));
    }
}
