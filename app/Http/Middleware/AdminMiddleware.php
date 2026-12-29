<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login')
                ->with('info', 'Silakan masuk sebagai Pengurus PKK terlebih dahulu.');
        }

        if (! $user->isAdmin()) {
            abort(403, 'Halaman ini khusus Pengurus PKK.');
        }

        return $next($request);
    }
}
