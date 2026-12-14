<?php
/**
 * Restricts a route to authenticated users and stores a safe local return path.
 */

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;

final class AuthMiddleware
{
    public function handle(Request $request, callable $next): Response
    {
        if (!Auth::check()) {
            Session::remember('intended_url', $request->path());
            return Response::redirect(url('/login'));
        }

        return $next($request);
    }
}
