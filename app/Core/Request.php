<?php
/**
 * Provides a normalized, read-only view of the current HTTP request.
 */

declare(strict_types=1);

namespace App\Core;

final class Request
{
    private function __construct(
        private string $httpMethod,
        private string $requestPath,
        private array $queryValues,
        private array $bodyValues,
        private array $headerValues,
        private array $routeValues = []
    ) {
    }

    public static function capture(): self
    {
        $scriptDirectory = str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/')));
        $scriptDirectory = $scriptDirectory === '/' || $scriptDirectory === '.' ? '' : rtrim($scriptDirectory, '/');

        return new self(
            strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET')),
            (string) (parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/'),
            $_GET,
            $_POST,
            function_exists('getallheaders') ? getallheaders() : [],
            ['_base_path' => $scriptDirectory]
        );
    }

    public function method(): string
    {
        $method = $this->httpMethod;
        if ($method === 'POST' && isset($this->bodyValues['_method'])) {
            $override = strtoupper((string) $this->bodyValues['_method']);
            if (in_array($override, ['PUT', 'DELETE'], true)) {
                return $override;
            }
        }

        return $method;
    }

    public function path(): string
    {
        $basePath = (string) ($this->routeValues['_base_path'] ?? '');
        $path = $this->requestPath;
        if ($basePath !== '' && ($path === $basePath || str_starts_with($path, rtrim($basePath, '/') . '/'))) {
            $path = substr($path, strlen($basePath));
        }

        $path = '/' . trim($path, '/');
        return $path === '//' ? '/' : $path;
    }

    public function query(?string $key = null, mixed $default = null): mixed
    {
        return $key === null ? $this->queryValues : ($this->queryValues[$key] ?? $default);
    }

    public function input(?string $key = null, mixed $default = null): mixed
    {
        return $key === null ? $this->bodyValues : ($this->bodyValues[$key] ?? $default);
    }

    public function header(string $name, mixed $default = null): mixed
    {
        foreach ($this->headerValues as $key => $value) {
            if (strcasecmp((string) $key, $name) === 0) {
                return $value;
            }
        }

        return $default;
    }

    public function route(string $key, mixed $default = null): mixed
    {
        return $this->routeValues[$key] ?? $default;
    }

    public function withRouteParameters(array $parameters): self
    {
        return new self(
            $this->httpMethod,
            $this->requestPath,
            $this->queryValues,
            $this->bodyValues,
            $this->headerValues,
            [...$this->routeValues, ...$parameters]
        );
    }
}
