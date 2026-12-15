<?php
/**
 * Boots the application, loads its routes, and converts uncaught failures to a safe response.
 */

declare(strict_types=1);

namespace App\Core;

use Throwable;

final class App
{
    private Router $router;

    public function __construct(private string $basePath)
    {
        require_once $this->basePath . '/config/constants.php';
        require_once $this->basePath . '/app/Helpers/functions.php';

        spl_autoload_register(function (string $class): void {
            $prefix = 'App\\';
            if (!str_starts_with($class, $prefix)) {
                return;
            }

            $relativeClass = substr($class, strlen($prefix));
            $file = $this->basePath . '/app/' . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';
            if (is_file($file)) {
                require $file;
            }
        });
        require_once $this->basePath . '/includes/flash.php';

        $this->router = new Router();
        $routes = require $this->basePath . '/routes/web.php';
        $routes($this->router);
    }

    public function run(): void
    {
        try {
            Session::start();
            $response = $this->router->dispatch(Request::capture());
        } catch (Throwable $exception) {
            error_log((string) $exception);
            $response = Response::html(
                View::render('errors/500', ['pageTitle' => 'Server error'], 'layouts/main'),
                500
            );
        }

        $response->send();
    }
}
