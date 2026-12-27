<?php
declare(strict_types=1);

namespace App\Modules\Backup;

use App\Core\Controller;
use App\Core\Response;

final class BackupController extends Controller
{
    private function service(): BackupService
    {
        return new BackupService($this->ctx->pdo, $this->ctx->settings, $this->ctx->corePath, $this->ctx->logger);
    }

    public function index(array $params): Response
    {
        $service = $this->service();
        return $this->view('admin/backups/index', [
            'backups' => $service->listBackups(),
            'hasPassphrase' => $service->hasPassphrase(),
            'backupEnabled' => $this->ctx->settings->bool('backup.enabled', false),
        ]);
    }

    public function create(array $params): Response
    {
        $encrypted = isset($this->ctx->request->body['encrypted']);
        $passphrase = (string)($this->ctx->request->body['passphrase'] ?? '');
        try {
            $record = $this->service()->create([
                'trigger' => 'manual',
                'encrypted' => $encrypted,
                'passphrase' => $passphrase,
                'include_files' => isset($this->ctx->request->body['include_files']),
            ], (int)$this->ctx->auth->id());
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/admin/backups');
        }
        return $this->withSuccess($this->redirect('/admin/backups'), 'پشتیبان تهیه شد: ' . $record['file_name']);
    }

    public function setPassphrase(array $params): Response
    {
        $passphrase = (string)($this->ctx->request->body['passphrase'] ?? '');
        $confirm = (string)($this->ctx->request->body['passphrase_confirmation'] ?? '');
        if ($passphrase !== $confirm) {
            return $this->backWithError('تکرار کلید بازیابی مطابقت ندارد.', '/admin/backups');
        }
        try {
            $this->service()->setPassphrase($passphrase);
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/admin/backups');
        }
        $this->ctx->logger?->log('backup', 'backup', 'backup.passphrase_set', 'تنظیم کلید بازیابی بکاپ', 'success', 'warning');
        return $this->withSuccess($this->redirect('/admin/backups'), 'کلید بازیابی تنظیم شد؛ آن را در جای امن نگه دارید.');
    }

    public function verify(array $params): Response
    {
        $service = $this->service();
        $record = $service->find((int)$params['id']);
        if ($record === null) {
            return $this->abort(404, 'پشتیبان یافت نشد.');
        }
        $passphrase = (string)($this->ctx->request->body['passphrase'] ?? '');
        try {
            $result = $service->verify($record, $passphrase !== '' ? $passphrase : null);
        } catch (\Throwable $e) {
            return $this->backWithError('راستی‌آزمایی ناموفق: ' . $e->getMessage(), '/admin/backups');
        }
        $this->ctx->logger?->log('backup', 'backup', 'backup.verified', 'راستی‌آزمایی پشتیبان: ' . ($result['ok'] ? 'موفق' : 'ناموفق') . ' — ' . $result['detail'], $result['ok'] ? 'success' : 'failed', 'info', [], 'backup_record', (int)$params['id']);
        if ($result['ok']) {
            return $this->withSuccess($this->redirect('/admin/backups'), 'راستی‌آزمایی موفق: ' . $result['detail']);
        }
        return $this->backWithError('راستی‌آزمایی ناموفق: ' . $result['detail'], '/admin/backups');
    }

    public function download(array $params): Response
    {
        $service = $this->service();
        $record = $service->find((int)$params['id']);
        if ($record === null) {
            return $this->abort(404, 'پشتیبان یافت نشد.');
        }
        $path = $service->absolutePath($record);
        if (!is_file($path)) {
            return $this->abort(404, 'فایل پشتیبان روی دیسک یافت نشد.');
        }
        $body = file_get_contents($path);
        if ($body === false) {
            return $this->abort(404, 'خواندن فایل ممکن نشد.');
        }
        return new Response(200, $body, [
            'Content-Type' => 'application/octet-stream',
            'Content-Length' => (string)strlen($body),
            'Content-Disposition' => 'attachment; filename="' . basename((string)$record['file_name']) . '"',
        ]);
    }

    public function delete(array $params): Response
    {
        try {
            $this->service()->delete((int)$params['id']);
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/admin/backups');
        }
        return $this->withSuccess($this->redirect('/admin/backups'), 'پشتیبان حذف شد.');
    }
}
