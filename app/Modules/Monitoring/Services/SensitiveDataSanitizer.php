<?php
namespace App\Modules\Monitoring\Services;
/**
 * Recursive redaction for log/audit contexts (BR-039):
 * - credential-ish keys (password/token/secret/...) => [REDACTED]
 * - clinical free-text keys (diagnosis/treatment/...) => [REDACTED]
 * - Iranian national codes (10 digits) masked, mobile numbers masked
 * Nothing sensitive ever reaches activity_logs.context / audit_logs values.
 */
class SensitiveDataSanitizer
{
    private const SECRET_PATTERN = '/pass(word|wd)?|token|secret|authorization|api[_-]?key|recovery[_-]?key|otp|pin_code|current_password/i';
    private const CLINICAL_KEYS = ['diagnosis', 'chief_complaint', 'treatment', 'clinical_notes', 'medical_notes', 'doctor_notes', 'visit_notes', 'prescription'];

    public function sanitize(mixed $value, ?string $key = null): mixed
    {
        if ($key !== null && $this->isSensitiveKey($key)) {
            return '[REDACTED]';
        }
        if (is_array($value)) {
            $out = [];
            foreach ($value as $k => $v) {
                $out[$k] = $this->sanitize($v, is_string($k) ? $k : null);
            }
            return $out;
        }
        if (is_string($value)) {
            return $this->maskString($value, $key);
        }
        return $value;
    }

    public function isSensitiveKey(string $key): bool
    {
        $k = mb_strtolower($key);
        if (in_array($k, self::CLINICAL_KEYS, true)) return true;
        if (in_array($k, ['national_code', 'national_id', 'کد ملی'], true)) return true;
        // key parts: dotted settings keys like integration.telegram_bot_token, backup.recovery_key
        foreach (preg_split('/[._\- ]+/', $k) ?: [] as $part) {
            if (in_array($part, ['password', 'passwd', 'token', 'secret', 'otp'], true)) return true;
        }
        return (bool) preg_match(self::SECRET_PATTERN, $k);
    }

    private function maskString(string $value, ?string $key): string
    {
        // Iranian national code: exactly 10 digits (standalone token).
        $value = preg_replace('/(?<![0-9])[0-9]{10}(?![0-9])/', '***MASKED***', $value) ?? $value;
        // Mobile numbers: 09xxxxxxxxx (also +98 forms normalized by caller usually).
        $value = preg_replace('/(?<![0-9])09[0-9]{9}(?![0-9])/', '09***MASKED***', $value) ?? $value;
        return $value;
    }

    /** Guarantee a plain-text-safe short message (no credentials, max 500 chars). */
    public function sanitizeMessage(?string $message): string
    {
        $message = $this->maskString((string) ($message ?? ''), null);
        $message = preg_replace('/(password|token|secret)\s*[:=]\s*\S+/i', '$1=[REDACTED]', $message) ?? $message;
        return mb_substr(trim($message), 0, 500);
    }
}
