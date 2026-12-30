<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Services\DocumentService;
use RuntimeException;

final class PetDocumentController extends Controller
{
    public function store(Request $request, string $petId): Response
    {
        $pet = $this->app->db()->first(
            'SELECT id, customer_id, name FROM pets WHERE id = ? AND deleted_at IS NULL',
            [(int) $petId]
        );

        if ($pet === null) {
            $this->notFound('حیوان یافت نشد.');
        }

        $returnTo = $request->string('return_to');
        $fallback = home_path();
        $redirect = $this->safeReturnPath($returnTo) ?? $fallback;

        try {
            (new DocumentService($this->app))->store(
                (int) $pet['id'],
                $request->file('document'),
                $request->string('title'),
                $request->string('category', 'other'),
                $request->int('visit_id', 0) ?: null,
                $this->app->auth()->id() === null ? null : (int) $this->app->auth()->id()
            );
        } catch (RuntimeException $e) {
            $this->app->session()->flash('error', $e->getMessage());

            return $this->redirect($redirect);
        }

        return $this->redirectWithSuccess($redirect, 'مدرک «' . $pet['name'] . '» با موفقیت بارگذاری شد.');
    }

    public function destroy(Request $request, string $id): Response
    {
        $service = new DocumentService($this->app);
        $document = $service->find((int) $id);

        if ($document === null) {
            $this->notFound('مدرک یافت نشد.');
        }

        $redirect = $this->safeReturnPath($request->string('return_to')) ?? home_path();
        $service->delete($document, $this->app->auth()->id() === null ? null : (int) $this->app->auth()->id());

        return $this->redirectWithSuccess($redirect, 'مدرک حذف شد.');
    }

    public function download(Request $request, string $id): Response
    {
        $service = new DocumentService($this->app);
        $document = $service->find((int) $id);

        if ($document === null) {
            $this->notFound('مدرک یافت نشد.');
        }

        $roles = $this->app->auth()->roles();
        $isStaff = in_array('admin', $roles, true) || in_array('doctor', $roles, true);

        if (!$isStaff) {
            $customer = current_customer();
            if ($customer === null || (int) $document['customer_id'] !== (int) $customer['id']) {
                $this->notFound('مدرک یافت نشد.');
            }
        }

        $path = $service->path($document);
        if (!is_file($path)) {
            $this->notFound('فایل مدرک روی سرور موجود نیست.');
        }

        $content = (string) file_get_contents($path);
        $disposition = 'attachment; filename="' . basename((string) $document['stored_name']) . '"; '
            . "filename*=UTF-8''" . rawurlencode((string) $document['original_name']);

        return (new Response($content, 200, [
            'Content-Type' => (string) $document['mime'],
            'Content-Disposition' => $disposition,
            'Content-Length' => (string) strlen($content),
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]));
    }

    private function safeReturnPath(string $path): ?string
    {
        if (preg_match('#^/(admin|doctor|customer)(/[A-Za-z0-9/_-]*)?$#', $path) !== 1) {
            return null;
        }

        return $path;
    }
}
