<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Services\ActivityLogger;
use App\Services\BackupService;
use Throwable;

final class BackupController extends Controller
{
    public function index(Request $request): Response
    {
        return $this->view('admin/backups', [
            'backups' => (new BackupService($this->app))->list(),
            'directory' => 'storage/backups',
        ]);
    }

    public function create(Request $request): Response
    {
        try {
            $record = (new BackupService($this->app))->create('manual', (int) $this->app->auth()->id());
            (new ActivityLogger($this->app->db()))->log(
                (int) $this->app->auth()->id(),
                'backup',
                'backup.created',
                'backup',
                (int) $record['id'],
                'ایجاد پشتیبان ' . $record['filename'],
                $request->ip()
            );
        } catch (Throwable $e) {
            $this->app->logger()->error($e);

            return $this->redirectWithErrors('/admin/backups', [], $e->getMessage());
        }

        return $this->redirectWithSuccess('/admin/backups', 'پشتیبان با موفقیت ایجاد شد: ' . $record['filename']);
    }

    public function download(Request $request, string $id): Response
    {
        $service = new BackupService($this->app);
        $record = $service->find((int) $id);

        if ($record === null) {
            $this->notFound('پشتیبان یافت نشد.');
        }

        $path = $service->filePath($record);

        if (!is_file($path)) {
            $this->notFound('فایل پشتیبان روی سرور موجود نیست.');
        }

        return Response::download((string) file_get_contents($path), (string) $record['filename'], 'application/gzip');
    }
}
