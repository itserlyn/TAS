<?php
/**
 * Represents an HTTP response and sends its status, headers, and body.
 */

declare(strict_types=1);

namespace App\Core;

final class Response
{
    private function __construct(
        private string $body,
        private int $statusCode = 200,
        private array $headers = []
    ) {
    }

    public static function html(string $body, int $status = 200): self
    {
        return new self($body, $status, ['Content-Type' => 'text/html; charset=UTF-8']);
    }

    public static function redirect(string $location, int $status = 303): self
    {
        return new self('', $status, ['Location' => $location]);
    }

    public static function download(string $body, string $filename, string $contentType = 'application/octet-stream'): self
    {
        $safeFilename = str_replace(["\r", "\n", '"'], '', $filename);
        return new self($body, 200, [
            'Content-Type' => $contentType,
            'Content-Disposition' => 'attachment; filename="' . $safeFilename . '"',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    public function send(): void
    {
        http_response_code($this->statusCode);
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
        foreach ($this->headers as $name => $value) {
            header($name . ': ' . $value);
        }

        echo $this->body;
    }
}
