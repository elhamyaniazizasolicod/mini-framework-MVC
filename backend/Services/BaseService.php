<?php
declare(strict_types=1);

abstract class BaseService
{
    public function __construct(protected readonly DAO $dao)
    {
    }

    /** @param array<string, mixed> $input
     *  @param list<string> $allowed
     */
    protected function rejectUnknownFields(array $input, array $allowed): void
    {
        $unknown = array_diff(array_keys($input), $allowed);
        if ($unknown !== []) {
            throw new InvalidArgumentException(
                'Unknown field(s): ' . implode(', ', $unknown) . '.'
            );
        }
    }

    protected function requiredText(mixed $value, string $field, int $maxLength): string
    {
        if (!is_string($value)) {
            throw new InvalidArgumentException("{$field} must be a string.");
        }

        $value = trim($value);
        if ($value === '') {
            throw new InvalidArgumentException("{$field} is required.");
        }
        if (mb_strlen($value) > $maxLength) {
            throw new InvalidArgumentException(
                "{$field} must not exceed {$maxLength} characters."
            );
        }

        return $value;
    }

    protected function optionalText(
        mixed $value,
        string $field,
        int $maxLength,
        string $default = ''
    ): string {
        if ($value === null) {
            return $default;
        }
        if (!is_string($value)) {
            throw new InvalidArgumentException("{$field} must be a string or null.");
        }
        if (mb_strlen($value) > $maxLength) {
            throw new InvalidArgumentException(
                "{$field} must not exceed {$maxLength} characters."
            );
        }

        return trim($value);
    }

    protected function optionalId(mixed $value, string $field): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        $id = filter_var($value, FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            throw new InvalidArgumentException("{$field} must be a positive integer or null.");
        }

        return $id;
    }
}
