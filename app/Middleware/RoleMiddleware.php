<?php
/**
 * Restricts a route to one or more explicitly permitted account roles.
 */

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;

class RoleMiddleware
{
    public function __construct(private array $roles = [])
    {
    }

    public function handle(Request $request, callable $next): Response
    {
        if (!Auth::check()) {
            return Response::redirect(url('/login'));
        }

        foreach ($this->roles as $role) {
            if (Auth::hasRole($role)) {
                return $next($request);
            }
        }

        return Response::html(View::render('errors/403', ['pageTitle' => 'Access denied']), 403);
    }
}
