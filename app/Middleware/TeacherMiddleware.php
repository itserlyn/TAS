<?php
/**
 * Restricts a route to authenticated teacher accounts.
 */

declare(strict_types=1);

namespace App\Middleware;

final class TeacherMiddleware extends RoleMiddleware
{
    public function __construct()
    {
        parent::__construct(['teacher']);
    }
}
