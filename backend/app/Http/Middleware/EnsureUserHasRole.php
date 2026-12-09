<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Batasi akses route hanya untuk peran yang disebutkan.
     */
    public function handle(Request $request, Closure $next, string ...$peran): Response
    {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless(in_array($user->peran->value, $peran, true), 403);

        return $next($request);
    }
}
