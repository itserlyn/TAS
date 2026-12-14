<?php
/**
 * Restricts a route to authenticated administrator accounts.
 */

declare(strict_types=1);

namespace App\Middleware;

final class AdminMiddleware extends RoleMiddleware
{
    public function __construct()
    {
        parent::__construct(['admin']);
    }
}
