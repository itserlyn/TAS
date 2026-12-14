<?php
/**
 * Checks state-changing requests against a session-bound CSRF token.
 */

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;

final class CsrfMiddleware
{
    public function handle(Request $request, callable $next): Response
    {
        if (in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'], true)) {
            return $next($request);
        }

        $expected = (string) Session::remembered('_csrf_token', '');
        $submitted = (string) $request->input('_token', '');
        if ($expected === '' || !hash_equals($expected, $submitted)) {
            return Response::html(View::render('errors/403', ['pageTitle' => 'Invalid request']), 403);
        }

        return $next($request);
    }
}
