<?php
/**
 * Renders escaped PHP templates, layouts, partials, and reusable view components.
 */

declare(strict_types=1);

namespace App\Core;

use RuntimeException;
use Throwable;

final class View
{
    public static function render(string $name, array $data = [], ?string $layout = 'layouts/main'): string
    {
        $content = self::template($name, $data);
        if ($layout === null) {
            return $content;
        }

        return self::template($layout, array_merge($data, ['content' => $content]));
    }

    public static function partial(string $name, array $data = []): string
    {
        return self::template($name, $data);
    }

    public static function component(string $name, array $data = []): string
    {
        return self::template('components/' . $name, $data);
    }

    private static function template(string $name, array $data): string
    {
        if (!preg_match('/^[a-zA-Z0-9_\/-]+$/', $name)) {
            throw new RuntimeException('Invalid view name.');
        }

        $root = dirname(__DIR__, 2) . '/resources/views';
        $file = realpath($root . '/' . $name . '.php');
        if ($file === false || !str_starts_with($file, realpath($root) . DIRECTORY_SEPARATOR)) {
            throw new RuntimeException('View not found: ' . $name);
        }

        extract($data, EXTR_SKIP);
        ob_start();
        try {
            require $file;
            return (string) ob_get_clean();
        } catch (Throwable $exception) {
            ob_end_clean();
            throw $exception;
        }
    }
}
