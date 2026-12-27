<?php

declare(strict_types=1);

namespace App\Core;

use App\Support\Jalali;

/**
 * Small validation engine with Persian messages.
 */
final class Validator
{
    /** @var array<string,string> */
    private array $errors = [];
    /** @var array<string,mixed> */
    private array $validated = [];

    /**
     * @param array<string,mixed> $data
     * @param array<string,string|array<int,string>> $rules
     */
    public function __construct(
        private array $data,
        private array $rules,
        private ?Database $db = null
    ) {
        $this->run();
    }

    /**
     * @param array<string,mixed> $data
     * @param array<string,string|array<int,string>> $rules
     */
    public static function make(array $data, array $rules, ?Database $db = null): self
    {
        return new self($data, $rules, $db);
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    public function passes(): bool
    {
        return $this->errors === [];
    }

    /** @return array<string,string> */
    public function errors(): array
    {
        return $this->errors;
    }

    /** @return array<string,mixed> */
    public function validated(): array
    {
        return $this->validated;
    }

    public function validateOrFail(): array
    {
        if ($this->fails()) {
            throw new ValidationException($this->errors, $this->data);
        }

        return $this->validated;
    }

    private function run(): void
    {
        foreach ($this->rules as $field => $rules) {
            $ruleList = is_array($rules) ? $rules : explode('|', $rules);
            $value = $this->data[$field] ?? null;
            $isNullable = in_array('nullable', $ruleList, true);
            $isEmpty = $value === null || (is_string($value) && trim($value) === '');

            if ($isEmpty) {
                if (in_array('required', $ruleList, true)) {
                    $this->errors[$field] = $this->message('required', $field);
                } elseif (!$isNullable) {
                    // Keep null values out of validated data when not required.
                    continue;
                } else {
                    $this->validated[$field] = null;
                }

                continue;
            }

            $failed = false;

            foreach ($ruleList as $rule) {
                if ($rule === 'required' || $rule === 'nullable' || $failed) {
                    continue;
                }

                [$name, $parameter] = array_pad(explode(':', $rule, 2), 2, null);
                $error = $this->checkRule($name, $parameter, $value, $field);

                if ($error !== null) {
                    $this->errors[$field] = $error;
                    $failed = true;
                }
            }

            if (!$failed) {
                $this->validated[$field] = is_string($value) ? trim($value) : $value;
            }
        }
    }

    private function checkRule(string $name, ?string $parameter, mixed $value, string $field): ?string
    {
        switch ($name) {
            case 'string':
                if (!is_string($value)) {
                    return $this->message('string', $field);
                }
                break;

            case 'integer':
                if (filter_var($value, FILTER_VALIDATE_INT) === false) {
                    return $this->message('integer', $field);
                }
                break;

            case 'numeric':
                if (!is_numeric($value)) {
                    return $this->message('numeric', $field);
                }
                break;

            case 'boolean':
                if (!in_array((string) $value, ['0', '1', 'true', 'false', 'on'], true)) {
                    return $this->message('boolean', $field);
                }
                break;

            case 'min':
                $min = (float) $parameter;
                $length = is_string($value) ? mb_strlen(trim($value)) : (float) $value;
                if ($length < $min) {
                    return $this->message('min', $field, $parameter);
                }
                break;

            case 'max':
                $max = (float) $parameter;
                $length = is_string($value) ? mb_strlen(trim($value)) : (float) $value;
                if ($length > $max) {
                    return $this->message('max', $field, $parameter);
                }
                break;

            case 'in':
                $allowed = explode(',', (string) $parameter);
                if (!in_array((string) $value, $allowed, true)) {
                    return $this->message('in', $field);
                }
                break;

            case 'email':
                if (filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
                    return $this->message('email', $field);
                }
                break;

            case 'mobile':
                if (Auth::normalizeMobile((string) $value) === null) {
                    return $this->message('mobile', $field);
                }
                break;

            case 'date':
                if (!is_string($value) || preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) !== 1) {
                    return $this->message('date', $field);
                }
                break;

            case 'jalali_date':
                if (!is_string($value) || Jalali::parseJalali($value) === null) {
                    return $this->message('jalali_date', $field);
                }
                break;

            case 'time':
                if (!is_string($value) || preg_match('/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', $value) !== 1) {
                    return $this->message('time', $field);
                }
                break;

            case 'confirmed':
                if ((string) $value !== (string) ($this->data[$field . '_confirmation'] ?? '')) {
                    return $this->message('confirmed', $field);
                }
                break;

            case 'password':
                $min = max(8, (int) ($parameter ?? 8));
                if (mb_strlen((string) $value) < $min) {
                    return $this->message('password', $field, (string) $min);
                }
                break;

            case 'unique':
                [$table, $column, $ignoreId] = array_pad(explode(',', (string) $parameter), 3, null);
                if ($this->db === null || $table === null || $column === null) {
                    break;
                }
                $sql = 'SELECT COUNT(*) FROM ' . $table . ' WHERE ' . $column . ' = ?';
                $bindings = [$value];
                if ($ignoreId !== null && $ignoreId !== '') {
                    $sql .= ' AND id <> ?';
                    $bindings[] = (int) $ignoreId;
                }
                if ((int) $this->db->scalar($sql, $bindings) > 0) {
                    return $this->message('unique', $field);
                }
                break;

            case 'exists':
                [$table, $column] = array_pad(explode(',', (string) $parameter), 2, 'id');
                if ($this->db === null) {
                    break;
                }
                if ((int) $this->db->scalar('SELECT COUNT(*) FROM ' . $table . ' WHERE ' . $column . ' = ?', [$value]) === 0) {
                    return $this->message('exists', $field);
                }
                break;
        }

        return null;
    }

    private function message(string $rule, string $field, ?string $parameter = null): string
    {
        $labels = [
            'full_name' => 'نام و نام خانوادگی',
            'mobile' => 'شماره موبایل',
            'username' => 'نام کاربری',
            'password' => 'رمز عبور',
            'password_confirmation' => 'تکرار رمز عبور',
            'clinic_name' => 'نام کلینیک',
            'address' => 'نشانی',
            'phone' => 'تلفن',
            'national_code' => 'کد ملی',
            'notes' => 'یادداشت',
            'pet_name' => 'نام حیوان',
            'pet_type_id' => 'نوع حیوان',
            'breed_id' => 'نژاد',
            'birth_date' => 'تاریخ تولد',
            'gender' => 'جنسیت',
            'weight' => 'وزن',
            'doctor_id' => 'پزشک',
            'customer_id' => 'مشتری',
            'visit_type_id' => 'نوع مراجعه',
            'appointment_date' => 'تاریخ نوبت',
            'start_time' => 'ساعت نوبت',
            'date' => 'تاریخ',
            'identifier' => 'شناسه ورود',
            'token' => 'توکن نصب',
            'db_host' => 'هاست دیتابیس',
            'db_name' => 'نام دیتابیس',
            'db_user' => 'کاربر دیتابیس',
            'db_pass' => 'رمز دیتابیس',
            'reason' => 'دلیل',
        ];

        $label = $labels[$field] ?? $field;

        return match ($rule) {
            'required' => sprintf('وارد کردن %s الزامی است.', $label),
            'string' => sprintf('%s باید متن باشد.', $label),
            'integer' => sprintf('%s باید عدد صحیح باشد.', $label),
            'numeric' => sprintf('%s باید عدد باشد.', $label),
            'boolean' => sprintf('مقدار %s نامعتبر است.', $label),
            'min' => sprintf('%s نباید کمتر از %s باشد.', $label, $parameter),
            'max' => sprintf('%s نباید بیشتر از %s باشد.', $label, $parameter),
            'in' => sprintf('مقدار %s نامعتبر است.', $label),
            'email' => 'نشانی ایمیل معتبر نیست.',
            'mobile' => 'شماره موبایل باید با ۰۹ شروع شده و ۱۱ رقم باشد.',
            'date' => sprintf('%s معتبر نیست.', $label),
            'jalali_date' => sprintf('%s باید تاریخ شمسی معتبر باشد (مثال: ۱۴۰۵/۰۹/۲۴).', $label),
            'time' => sprintf('%s باید ساعت معتبر باشد (مثال: ۰۹:۳۰).', $label),
            'confirmed' => 'تکرار رمز عبور مطابقت ندارد.',
            'password' => sprintf('رمز عبور باید حداقل %s کاراکتر باشد.', $parameter),
            'unique' => sprintf('این %s قبلاً ثبت شده است.', $label),
            'exists' => sprintf('%s انتخاب‌شده معتبر نیست.', $label),
            default => sprintf('مقدار %s نامعتبر است.', $label),
        };
    }
}
