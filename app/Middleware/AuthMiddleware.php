<?php
/**
 * Restricts a route to authenticated users and stores a safe local return path.
 */

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\UserRepository;

final class AuthMiddleware
{
    public function handle(Request $request, callable $next): Response
    {
        $sessionUser = Auth::user();
        if ($sessionUser === null) {
            Session::remember('intended_url', $request->path());
            return Response::redirect(url('/login'));
        }

        $account = (new UserRepository(Database::getConnection()))->findById((int) $sessionUser['id']);
        if (
            $account === null
            || $account['status'] !== 'active'
            || $account['role'] !== $sessionUser['role']
        ) {
            Session::logout();
            return Response::redirect(url('/login'));
        }

        return $next($request);
    }
}
