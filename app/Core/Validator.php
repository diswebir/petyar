<?php
declare(strict_types=1);

namespace App\Core;

/** Tiny validation helper producing Persian error messages. */
final class Validator
{
    /** @var array<string,list<string>> */
    private array $errors = [];

    /** @param array<string,mixed> $data */
    public function __construct(private array $data) {}

    public function required(string $field, string $label): self
    {
        $v = $this->data[$field] ?? null;
        if ($v === null || (is_string($v) && trim($v) === '')) {
            $this->errors[$field][] = "فیلد «{$label}» الزامی است.";
        }
        return $this;
    }

    public function minLength(string $field, int $min, string $label): self
    {
        $v = trim((string)($this->data[$field] ?? ''));
        if ($v !== '' && mb_strlen($v) < $min) {
            $this->errors[$field][] = "«{$label}» باید حداقل {$min} نویسه باشد.";
        }
        return $this;
    }

    public function maxLength(string $field, int $max, string $label): self
    {
        $v = (string)($this->data[$field] ?? '');
        if (mb_strlen($v) > $max) {
            $this->errors[$field][] = "«{$label}» نباید بیش از {$max} نویسه باشد.";
        }
        return $this;
    }

    public function mobile(string $field, string $label = 'شماره موبایل'): self
    {
        $v = (string)($this->data[$field] ?? '');
        if ($v !== '' && normalize_mobile($v) === null) {
            $this->errors[$field][] = "«{$label}» معتبر نیست. (مانند ۰۹۱۲۳۴۵۶۷۸۹)";
        }
        return $this;
    }

    public function integerIn(string $field, int $min, int $max, string $label): self
    {
        $v = $this->data[$field] ?? null;
        if ($v !== null && $v !== '' && (!ctype_digit(ltrim((string)$v, '-')) || (int)$v < $min || (int)$v > $max)) {
            $this->errors[$field][] = "«{$label}» باید عددی بین {$min} تا {$max} باشد.";
        }
        return $this;
    }

    public function inList(string $field, array $allowed, string $label): self
    {
        $v = (string)($this->data[$field] ?? '');
        if ($v !== '' && !in_array($v, $allowed, true)) {
            $this->errors[$field][] = "«{$label}» معتبر نیست.";
        }
        return $this;
    }

    public function timeValue(string $field, string $label): self
    {
        $v = trim((string)($this->data[$field] ?? ''));
        if ($v !== '' && preg_match('/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', $v) !== 1) {
            $this->errors[$field][] = "«{$label}» باید به صورت ساعت:دقیقه باشد.";
        }
        return $this;
    }

    public function email(string $field, string $label = 'ایمیل'): self
    {
        $v = trim((string)($this->data[$field] ?? ''));
        if ($v !== '' && filter_var($v, FILTER_VALIDATE_EMAIL) === false) {
            $this->errors[$field][] = "«{$label}» معتبر نیست.";
        }
        return $this;
    }

    public function fail(string $field, string $message): self
    {
        $this->errors[$field][] = $message;
        return $this;
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    /** @return array<string,list<string>> */
    public function errors(): array
    {
        return $this->errors;
    }

    /** First error message or null. */
    public function first(): ?string
    {
        foreach ($this->errors as $msgs) {
            return $msgs[0] ?? null;
        }
        return null;
    }
}
