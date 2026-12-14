<?php
/**
 * Restricts a route to visitors who are not already authenticated.
 */

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;

final class GuestMiddleware
{
    public function handle(Request $request, callable $next): Response
    {
        if (!Auth::check()) {
            return $next($request);
        }

        return Response::redirect(url(Auth::hasRole('admin') ? '/admin/dashboard' : '/teacher/dashboard'));
    }
}
