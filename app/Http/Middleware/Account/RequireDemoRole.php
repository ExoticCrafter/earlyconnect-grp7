<?php

namespace App\Http\Middleware\Account;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Prototype stand-in for the real "auth:parent" / "auth:admin" guards.
 * Usage: RequireDemoRole::class.':parent'
 */
class RequireDemoRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if ($request->session()->get('role') !== $role) {
            return redirect()->route('account.login')
                ->with('error', 'Please log in first.');
        }

        return $next($request);
    }
}
