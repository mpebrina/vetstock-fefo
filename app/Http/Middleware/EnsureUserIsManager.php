<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsManager
{
    /**
     * Pastikan user yang terautentikasi memiliki role manager.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || ! $user->isManager()) {
            abort(403, 'Akses ditolak. Fitur ini hanya dapat diakses oleh Manager.');
        }

        return $next($request);
    }
}
