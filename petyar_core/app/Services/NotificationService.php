<?php
namespace App\Services;

/**
 * Outbound notifications to Telegram / Bale bots.
 *
 * Design constraints (shared cPanel hosting):
 *  - Failures must NEVER break the booking flow: every public method
 *    swallows exceptions and only records results.
 *  - Bot tokens are secrets: they are used to build the endpoint URL but
 *    are stripped from every logged error message.
 *  - Transport is injectable so tests can run without network access.
 */
class NotificationService
{
    public const EVENTS = ['created', 'confirmed', 'cancelled', 'completed'];

    public const EVENT_LABELS = [
        'created'   => 'نوبت جدید',
        'confirmed' => 'نوبت تأیید شد',
        'cancelled' => 'نوبت لغو شد',
        'completed' => 'نوبت تکمیل شد',
        'test'      => 'پیام تست',
    ];

    private const CHANNELS = [
        'telegram' => [
            'label'    => 'تلگرام',
            'endpoint' => 'https://api.telegram.org/bot%s/sendMessage',
            'enabled'  => 'notify_telegram_enabled',
            'token'    => 'notify_telegram_bot_token',
            'chats'    => 'notify_telegram_chat_ids',
        ],
        'bale' => [
            'label'    => 'بله',
            'endpoint' => 'https://tapi.bale.ai/bot%s/sendMessage',
            'enabled'  => 'notify_bale_enabled',
            'token'    => 'notify_bale_bot_token',
            'chats'    => 'notify_bale_chat_ids',
        ],
    ];

    private \PDO $pdo;
    private array $settings;
    /** @var callable(string, array): array{ok: bool, status: int, body: string} */
    private $transport;

    public function __construct(\PDO $pdo, array $settings = [], ?callable $transport = null)
    {
        $this->pdo = $pdo;
        $this->settings = $settings;
        $this->transport = $transport ?? fn(string $url, array $payload): array => $this->httpPost($url, $payload);
    }

    /** Enabled, fully-configured channels keyed by channel name. */
    private function channelConfigs(): array
    {
        $out = [];
        foreach (self::CHANNELS as $name => $def) {
            if (($this->settings[$def['enabled']] ?? '0') !== '1') {
                continue;
            }
            $token = trim((string)($this->settings[$def['token']] ?? ''));
            $chats = array_values(array_filter(array_map('trim', explode(',', (string)($this->settings[$def['chats']] ?? '')))));
            if ($token === '' || $chats === []) {
                continue;
            }
            $out[$name] = [
                'label'    => $def['label'],
                'endpoint' => sprintf($def['endpoint'], $token),
                'token'    => $token,
                'chat_ids' => $chats,
            ];
        }
        return $out;
    }

    private function subscribed(string $event): bool
    {
        $raw = trim((string)($this->settings['notify_events'] ?? ''));
        if ($raw === '') {
            return in_array($event, self::EVENTS, true);
        }
        return in_array($event, array_map('trim', explode(',', $raw)), true);
    }

    /**
     * Send $message for $event to every configured chat of every enabled
     * channel. Returns a list of per-destination results; never throws.
     */
    public function notify(string $event, string $message, ?int $appointmentId = null): array
    {
        $results = [];
        try {
            if (!$this->subscribed($event)) {
                return $results;
            }
            foreach ($this->channelConfigs() as $channel => $cfg) {
                foreach ($cfg['chat_ids'] as $chatId) {
                    $results[] = $this->sendOne($channel, $cfg, (string)$chatId, $event, $message, $appointmentId);
                }
            }
        } catch (\Throwable $e) {
            // Notification failures must never break the caller (booking flow).
        }
        return $results;
    }

    /** Build and send the standard message for an appointment row (findDetailed shape). */
    public function notifyAppointment(string $event, array $appt): array
    {
        $message = $this->appointmentMessage($event, $appt);
        return $this->notify($event, $message, isset($appt['id']) ? (int)$appt['id'] : null);
    }

    public function appointmentMessage(string $event, array $appt): string
    {
        $clinic = trim((string)($this->settings['clinic_name'] ?? '')) ?: 'پتیار';
        $label = self::EVENT_LABELS[$event] ?? $event;
        $lines = ["«{$clinic}» — {$label}", ''];
        if (!empty($appt['customer_name'])) {
            $lines[] = 'مشتری: ' . $appt['customer_name'];
        }
        if (!empty($appt['pet_name'])) {
            $lines[] = 'حیوان: ' . $appt['pet_name'];
        }
        if (!empty($appt['doctor_name'])) {
            $lines[] = 'پزشک: ' . $appt['doctor_name'];
        }
        if (!empty($appt['service_title'])) {
            $lines[] = 'خدمت: ' . $appt['service_title'];
        }
        if (!empty($appt['starts_at'])) {
            $lines[] = 'زمان نوبت: ' . \fa_datetime((string)$appt['starts_at']);
        } elseif (!empty($appt['appointment_date'])) {
            $lines[] = 'تاریخ نوبت: ' . \fa_date((string)$appt['appointment_date']);
        }
        return implode("\n", $lines);
    }

    /** Send a test message through one channel (used by the admin settings page). */
    public function sendTest(string $channel): array
    {
        $results = [];
        try {
            $cfg = $this->channelConfigs()[$channel] ?? null;
            if (!$cfg) {
                return $results;
            }
            $clinic = trim((string)($this->settings['clinic_name'] ?? '')) ?: 'پتیار';
            $msg = "پیام تست اعلان سامانه «{$clinic}»\nاگر این پیام را می‌بینید، تنظیمات اعلان {$cfg['label']} درست است.";
            foreach ($cfg['chat_ids'] as $chatId) {
                $results[] = $this->sendOne($channel, $cfg, (string)$chatId, 'test', $msg, null);
            }
        } catch (\Throwable $e) {
            // see notify()
        }
        return $results;
    }

    private function sendOne(string $channel, array $cfg, string $chatId, string $event, string $message, ?int $appointmentId): array
    {
        $ok = false;
        $error = null;
        try {
            $resp = ($this->transport)($cfg['endpoint'], ['chat_id' => $chatId, 'text' => $message]);
            $ok = !empty($resp['ok']);
            if (!$ok) {
                $error = 'HTTP ' . (int)($resp['status'] ?? 0);
                $desc = $this->extractError((string)($resp['body'] ?? ''));
                if ($desc !== '') {
                    $error .= ': ' . $desc;
                }
            }
        } catch (\Throwable $e) {
            $error = $e->getMessage();
        }
        if (!$ok) {
            $error = $this->sanitize((string)($error ?? 'unknown error'), $cfg['token']);
        }
        $this->log($channel, $event, $chatId, $appointmentId, $message, $ok ? 'sent' : 'failed', $ok ? null : $error);
        return ['channel' => $channel, 'chat_id' => $chatId, 'ok' => $ok, 'error' => $ok ? null : $error];
    }

    private function extractError(string $body): string
    {
        $data = json_decode($body, true);
        if (is_array($data)) {
            foreach (['description', 'error_message', 'message'] as $k) {
                if (!empty($data[$k]) && is_string($data[$k])) {
                    return mb_substr($data[$k], 0, 200);
                }
            }
        }
        return '';
    }

    /** Remove the bot token (and any bot<token> URL fragment) from a string. */
    private function sanitize(string $text, string $token): string
    {
        if ($token !== '') {
            $text = str_replace($token, '***', $text);
        }
        $text = preg_replace('#bot[^/\s"\']+#', 'bot***', $text) ?? $text;
        return mb_substr($text, 0, 500);
    }

    private function log(string $channel, string $event, string $chatId, ?int $appointmentId, string $message, string $status, ?string $error): void
    {
        try {
            $now = \Database::isMysql($this->pdo) ? 'NOW()' : "datetime('now')";
            $s = $this->pdo->prepare(
                "INSERT INTO notification_logs (channel, event_type, chat_id, appointment_id, message_text, status, error_message, created_at)
                 VALUES (?,?,?,?,?,?,?,$now)"
            );
            $s->execute([
                $channel, $event, $chatId, $appointmentId,
                mb_substr($message, 0, 2000), $status,
                $error !== null ? mb_substr($error, 0, 500) : null,
            ]);
        } catch (\Throwable $e) {
            // A missing log table (unmigrated install) must not break sending either.
        }
    }

    public function recentLogs(int $limit = 100): array
    {
        $limit = max(1, min($limit, 500));
        try {
            return $this->pdo->query("SELECT * FROM notification_logs ORDER BY id DESC LIMIT $limit")->fetchAll();
        } catch (\Throwable $e) {
            return [];
        }
    }

    /** Default HTTP transport: cURL when available, stream fallback otherwise. */
    private function httpPost(string $url, array $payload): array
    {
        $body = json_encode($payload, JSON_UNESCAPED_UNICODE);
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => $body,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 8,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            ]);
            $resp = curl_exec($ch);
            if ($resp === false) {
                $err = curl_error($ch);
                curl_close($ch);
                return ['ok' => false, 'status' => 0, 'body' => $err];
            }
            $status = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
            curl_close($ch);
            $resp = (string)$resp;
            return ['ok' => $this->isHttpOk($status, $resp), 'status' => $status, 'body' => $resp];
        }
        $ctx = stream_context_create(['http' => [
            'method'        => 'POST',
            'header'        => "Content-Type: application/json\r\n",
            'content'       => $body,
            'timeout'       => 8,
            'ignore_errors' => true,
        ]]);
        $resp = @file_get_contents($url, false, $ctx);
        $status = 0;
        if (isset($http_response_header[0]) && preg_match('#\s(\d{3})\s#', $http_response_header[0], $m)) {
            $status = (int)$m[1];
        }
        return ['ok' => $resp !== false && $this->isHttpOk($status, (string)$resp), 'status' => $status, 'body' => (string)($resp ?: '')];
    }

    private function isHttpOk(int $status, string $body): bool
    {
        if ($status < 200 || $status >= 300) {
            return false;
        }
        return !str_contains($body, '"ok":false');
    }
}
