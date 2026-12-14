<?php
/**
 * Runs route middleware in order before handing a request to its destination.
 */

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class Middleware
{
    public function run(array $middleware, Request $request, callable $destination): Response
    {
        $next = array_reduce(
            array_reverse($middleware),
            function (callable $nextHandler, string|callable $item): callable {
                return function (Request $currentRequest) use ($item, $nextHandler): Response {
                    $instance = is_string($item) ? new $item() : $item;
                    if (is_callable($instance)) {
                        $response = $instance($currentRequest, $nextHandler);
                    } elseif (method_exists($instance, 'handle')) {
                        $response = $instance->handle($currentRequest, $nextHandler);
                    } else {
                        throw new RuntimeException('Middleware must be callable or provide a handle method.');
                    }

                    if (!$response instanceof Response) {
                        throw new RuntimeException('Middleware must return a Response instance.');
                    }

                    return $response;
                };
            },
            $destination
        );

        return $next($request);
    }
}
