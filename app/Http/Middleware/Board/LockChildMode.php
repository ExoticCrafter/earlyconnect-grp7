<?php

namespace App\Http\Middleware\Board;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * While Child Mode is on, send every request back to the child board.
 * Prototype: applied to the board's parent pages only. Real build: the PM registers it
 * for all parent pages, so the child cannot leave the board without the parent's password.
 */
class LockChildMode
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('board.childMode') === true) {
            return redirect()->route('board.child')
                ->with('notice', 'Child Mode is on. Ask a parent to unlock it.');
        }

        return $next($request);
    }
}
