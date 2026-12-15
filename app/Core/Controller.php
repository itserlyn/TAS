<?php
/**
 * Base controller helpers for rendering pages, redirecting, and returning form feedback.
 */

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function render(string $view, array $data = [], string $layout = 'layouts/main'): Response
    {
        return Response::html(View::render($view, $data, $layout));
    }

    protected function redirect(string $path, int $status = 303): Response
    {
        return Response::redirect(url($path), $status);
    }

    protected function redirectBack(Request $request, int $status = 303): Response
    {
        $referer = (string) $request->header('referer', url('/'));
        $refererParts = parse_url($referer);
        $requestHost = (string) ($_SERVER['HTTP_HOST'] ?? '');
        $refererHost = (string) ($refererParts['host'] ?? '');
        $localPath = (string) ($refererParts['path'] ?? '');
        $basePath = (string) (parse_url(url('/'), PHP_URL_PATH) ?: '');
        $sameHost = $refererHost === '' || ($requestHost !== '' && strcasecmp($refererHost, explode(':', $requestHost)[0]) === 0);
        $safeScheme = !isset($refererParts['scheme']) || in_array(strtolower($refererParts['scheme']), ['http', 'https'], true);
        $insideApplication = $basePath === '' || $localPath === $basePath || str_starts_with($localPath, rtrim($basePath, '/') . '/');

        if ($refererParts === false || !$sameHost || !$safeScheme || !$insideApplication) {
            $referer = url('/');
        } else {
            $referer = $localPath;
            if (isset($refererParts['query'])) {
                $referer .= '?' . $refererParts['query'];
            }
        }

        return Response::redirect($referer, $status);
    }

    protected function flash(string $key, mixed $value): void
    {
        if ($key === 'messages' && is_array($value)) {
            foreach ($value as $message) {
                if (!is_array($message) || !isset($message['type'], $message['text'])) {
                    continue;
                }

                $type = match ($message['type']) {
                    'danger' => 'error',
                    'success', 'error', 'warning', 'info' => $message['type'],
                    default => null,
                };
                if ($type !== null && is_string($message['text'])) {
                    \set_flash($type, $message['text']);
                }
            }
            return;
        }

        Session::flash($key, $value);
    }

    protected function validationErrors(array $errors, array $oldInput = []): void
    {
        Session::flash('errors', $errors);
        Session::flash('old', $oldInput);
    }
}
