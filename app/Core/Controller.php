<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Base controller with view/validation/redirect helpers.
 */
abstract class Controller
{
    public function __construct(protected App $app)
    {
    }

    /** @param array<string,mixed> $data */
    protected function view(string $view, array $data = [], ?string $layout = 'layouts/app'): Response
    {
        return Response::html($this->app->view()->render($view, $data, $layout));
    }

    protected function redirect(string $path, int $status = 302): Response
    {
        return Response::redirect($this->app->url($path), $status);
    }

    protected function back(Request $request, string $fallback = '/'): Response
    {
        $referer = $request->header('Referer');
        $host = (string) ($request->server['HTTP_HOST'] ?? '');

        if (is_string($referer) && $referer !== '') {
            $refererHost = parse_url($referer, PHP_URL_HOST);
            if ($host === '' || $refererHost === null || $refererHost === $host) {
                return Response::redirect($referer);
            }
        }

        return $this->redirect($fallback);
    }

    /**
     * @param array<string,mixed> $data
     * @param array<string,string|array<int,string>> $rules
     * @return array<string,mixed>|Response
     */
    protected function validate(Request $request, array $rules, string $failurePath): array|Response
    {
        $validator = Validator::make($request->post + $request->query, $rules, $this->app->tryDb());

        if ($validator->fails()) {
            $this->app->session()->flashErrors($validator->errors());
            $this->app->session()->setOld($request->only(array_keys($rules)) + ['password_confirmation' => $request->string('password_confirmation')]);
            $this->app->session()->flash('error', 'لطفاً خطاهای فرم را برطرف کنید.');

            return $this->redirect($failurePath);
        }

        return $validator->validated();
    }

    /** @param array<string,string> $errors */
    protected function redirectWithErrors(string $path, array $errors, string $message = 'عملیات انجام نشد.'): Response
    {
        $this->app->session()->flashErrors($errors);
        $this->app->session()->flash('error', $message);

        return $this->redirect($path);
    }

    protected function redirectWithSuccess(string $path, string $message): Response
    {
        $this->app->session()->flash('success', $message);

        return $this->redirect($path);
    }

    protected function requirePermission(string $permission): void
    {
        if (!$this->app->auth()->can($permission)) {
            throw HttpException::forbidden();
        }
    }

    protected function abort(int $status, string $message = ''): never
    {
        throw new HttpException($status, $message);
    }

    protected function notFound(string $message = 'مورد درخواستی یافت نشد.'): never
    {
        throw HttpException::notFound($message);
    }
}
