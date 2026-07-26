<?php

namespace AliAslani\Scramble\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class RestrictedDocsAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $authEnabled = config('api-docs.auth.enabled', false);

        if (! $authEnabled) {
            return $next($request);
        }

        // 1. Check Token Auth
        $configuredToken = config('api-docs.auth.token');
        if (! empty($configuredToken) && is_string($configuredToken)) {
            $providedToken = $request->query('token')
                ?? $request->header('X-Api-Docs-Token')
                ?? $request->bearerToken();

            if ($providedToken === $configuredToken) {
                return $next($request);
            }
        }

        // 2. Check Session Auth
        if ($request->hasSession() && $request->session()->get('api_docs_authenticated') === true) {
            return $next($request);
        }

        // 3. Check Gate Fallback
        if (Gate::has('viewApiDocs') && Gate::allows('viewApiDocs')) {
            return $next($request);
        }

        // 4. Handle Unauthenticated Response
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        return redirect()->guest(route('api-docs.login'));
    }
}
