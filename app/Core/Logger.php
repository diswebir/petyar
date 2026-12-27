<?php

declare(strict_types=1);

namespace App\Core;

use Throwable;

/**
 * Minimal file logger. Never logs credentials or medical content.
 */
final class Logger
{
    public function __construct(
        private string $logDirectory,
        private bool $enabled = true
    ) {
    }

    /** @param array<string,mixed> $context */
    public function error(Throwable|string $error, array $context = []): void
    {
        if (!$this->enabled) {
            return;
        }

        if ($error instanceof Throwable) {
            $message = sprintf(
                '%s: %s in %s:%d',
                $error::class,
                $error->getMessage(),
                $error->getFile(),
                $error->getLine()
            );
            $trace = $error->getTraceAsString();
        } else {
            $message = $error;
            $trace = '';
        }

        if ($context !== []) {
            $message .= ' ' . json_encode($context, JSON_UNESCAPED_UNICODE);
        }

        $this->write('ERROR', $message, $trace);
    }

    /** @param array<string,mixed> $context */
    public function warning(string $message, array $context = []): void
    {
        if (!$this->enabled) {
            return;
        }

        if ($context !== []) {
            $message .= ' ' . json_encode($context, JSON_UNESCAPED_UNICODE);
        }

        $this->write('WARNING', $message, '');
    }

    public function info(string $message, array $context = []): void
    {
        if (!$this->enabled) {
            return;
        }

        if ($context !== []) {
            $message .= ' ' . json_encode($context, JSON_UNESCAPED_UNICODE);
        }

        $this->write('INFO', $message, '');
    }

    private function write(string $level, string $message, string $trace): void
    {
        try {
            if (!is_dir($this->logDirectory)) {
                @mkdir($this->logDirectory, 0750, true);
            }

            $line = sprintf("[%s] %s: %s\n", gmdate('Y-m-d H:i:s'), $level, $message);
            if ($trace !== '') {
                $line .= $trace . "\n";
            }

            @file_put_contents($this->logDirectory . '/app.log', $line, FILE_APPEND | LOCK_EX);
        } catch (Throwable) {
            // Logging must never break the request.
        }
    }
}
