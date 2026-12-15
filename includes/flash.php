<?php

declare(strict_types=1);

use App\Core\Session;

if (!function_exists('set_flash')) {
    function set_flash(string $type, string $message): void
    {
        if (!in_array($type, ['success', 'error', 'warning', 'info'], true)) {
            throw new \InvalidArgumentException('Unsupported flash message type.');
        }

        Session::flashAppend('messages', ['type' => $type, 'text' => $message]);
    }
}

if (!function_exists('get_flash')) {
    function get_flash(): array
    {
        $messages = Session::pullFlashed('messages', []);
        if (!is_array($messages)) {
            return [];
        }
        if (isset($messages['type'], $messages['text'])) {
            $messages = [$messages];
        }

        $normalized = [];
        $pending = $messages;
        while ($pending !== []) {
            $message = array_shift($pending);
            if (!is_array($message) || !isset($message['type'], $message['text'])) {
                continue;
            }

            $type = match ($message['type']) {
                'success' => 'success',
                'error', 'danger' => 'error',
                'warning' => 'warning',
                'info' => 'info',
                default => null,
            };
            if ($type === null || !is_string($message['text'])) {
                continue;
            }

            $normalized[] = ['type' => $type, 'text' => $message['text']];
        }

        return $normalized;
    }
}
