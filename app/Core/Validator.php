<?php
/**
 * Validates common form rules and returns field-keyed error messages.
 */

declare(strict_types=1);

namespace App\Core;

final class Validator
{
    private array $errors = [];

    public function __construct(private array $data, private array $customMessages = [])
    {
    }

    public function validate(array $rules): array
    {
        $this->errors = [];
        foreach ($rules as $field => $fieldRules) {
            foreach ((array) $fieldRules as $rule) {
                [$name, $argument] = array_pad(explode(':', (string) $rule, 2), 2, null);
                $value = $this->data[$field] ?? null;
                $present = array_key_exists($field, $this->data);
                $valid = match ($name) {
                    'required' => $present && is_scalar($value) && trim((string) $value) !== '',
                    'email' => $this->isEmpty($value) || (is_string($value) && filter_var($value, FILTER_VALIDATE_EMAIL) !== false),
                    'min' => $this->isEmpty($value) || (is_string($value) && $this->length($value) >= (int) $argument),
                    'max' => $this->isEmpty($value) || (is_string($value) && $this->length($value) <= (int) $argument),
                    'confirmed' => is_scalar($value)
                        && array_key_exists($field . '_confirmation', $this->data)
                        && is_scalar($this->data[$field . '_confirmation'])
                        && (string) $value === (string) $this->data[$field . '_confirmation'],
                    'numeric' => $this->isEmpty($value) || (is_scalar($value) && is_numeric($value)),
                    'phone' => $this->isEmpty($value) || (is_string($value) && preg_match('/^\+?[0-9()\s.-]{7,20}$/', $value) === 1),
                    default => throw new \InvalidArgumentException('Unsupported validation rule: ' . $name),
                };

                if (!$valid) {
                    $this->errors[$field][] = $this->message((string) $field, $name, $argument);
                }
            }
        }

        return $this->errors;
    }

    public function fails(array $rules): bool
    {
        return $this->validate($rules) !== [];
    }

    public function errors(): array
    {
        return $this->errors;
    }

    private function isEmpty(mixed $value): bool
    {
        return $value === null || (is_string($value) && trim($value) === '');
    }

    private function length(string $value): int
    {
        return function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);
    }

    private function message(string $field, string $rule, ?string $argument): string
    {
        $key = $field . '.' . $rule;
        if (isset($this->customMessages[$key])) {
            return $this->customMessages[$key];
        }

        $label = ucfirst(str_replace('_', ' ', $field));
        return match ($rule) {
            'required' => $label . ' is required.',
            'email' => $label . ' must be a valid email address.',
            'min' => $label . ' must be at least ' . $argument . ' characters.',
            'max' => $label . ' may not be greater than ' . $argument . ' characters.',
            'confirmed' => $label . ' confirmation does not match.',
            'numeric' => $label . ' must be a number.',
            'phone' => $label . ' must be a valid phone number.',
            default => $label . ' is invalid.',
        };
    }
}
