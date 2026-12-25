<?php

namespace App\Support\Assistant;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Http\Middleware\TrimStrings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Routing\Route;
use Illuminate\Session\ArraySessionHandler;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request as RequestFacade;
use Illuminate\Validation\ValidationException;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

/**
 * Cửa duy nhất để trợ lý chạm vào dữ liệu: gọi một route quản trị có sẵn ngay trong tiến trình, bằng tài khoản đang đăng nhập.
 * Quyền và kiểm tra dữ liệu là của chính route đó.
 */
final class AdminApi
{
    /** Địa chỉ như khai báo trong routes/web.php. Không có tài khoản, mật khẩu, đăng nhập và route của chính trợ lý. */
    private const ROUTES = [
        'GET' => ['admin/{type}', 'admin/{type}/create', 'admin/{type}/{id}/edit', 'admin/inquiries', 'admin/pages', 'admin/pages/{page}', 'admin/settings'],
        'POST' => ['admin/{type}'],
        'PUT' => ['admin/{type}/{id}', 'admin/{type}/{id}/published', 'admin/{type}/order', 'admin/inquiries/{inquiry}', 'admin/pages/{page}', 'admin/settings'],
        'DELETE' => ['admin/{type}/{id}', 'admin/inquiries/{inquiry}'],
    ];

    /** Request ngoài đã lo cookie, session và CSRF; chạy lại sẽ ghi đè session của người dùng. */
    private const SKIPPED_MIDDLEWARE = [
        EncryptCookies::class, AddQueuedCookiesToResponse::class, StartSession::class, ShareErrorsFromSession::class, PreventRequestForgery::class,
    ];

    /**
     * @param  array  $files  ảnh tải lên, theo tên ô của form
     * @return array dữ liệu của view với GET, ['status' => ..., 'view_url' => ...] với các lệnh ghi
     */
    public function call(string $method, string $path, array $input = [], array $files = []): array
    {
        $outer = request();
        $session = new Store('assistant', new ArraySessionHandler(1));

        try {
            $request = Request::create('/'.ltrim($path, '/'), $method, $input, [], $files);
            $route = $this->route($request);
            $request->setRouteResolver(fn () => $route);
            $request->setLaravelSession($session);
            $this->swap($request, $session);
            // Lượt trò chuyện có thể kéo dài: tài khoản vừa bị khóa hoặc đổi vai trò phải có hiệu lực ngay.
            Auth::user()?->refresh();

            return $this->result($this->run($request, $route), $session);
        } catch (ToolException $e) {
            throw $e;
        } catch (Throwable $e) {
            throw new ToolException($this->message($e), previous: $e);
        } finally {
            $this->swap($outer, app('session.store'));
        }
    }

    /** So với địa chỉ của route mà router thật tìm được, không so với chuỗi được truyền vào. */
    private function route(Request $request): Route
    {
        try {
            $route = app('router')->getRoutes()->match($request);
        } catch (HttpException) {
            $route = null;
        }
        if (! $route || ! in_array($route->uri(), self::ROUTES[$request->getMethod()] ?? [], true)) {
            throw new ToolException('Trợ lý không được phép làm việc này.');
        }

        return $route;
    }

    private function run(Request $request, Route $route): mixed
    {
        $result = null;
        $middleware = array_filter(app('router')->gatherRouteMiddleware($route), fn (mixed $name) => ! in_array($name, self::SKIPPED_MIDDLEWARE, true));
        $response = (new Pipeline(app()))->send($request)
            // Hai middleware chung của mọi request, form quản trị dựa vào chúng (ô trống thành null).
            ->through([TrimStrings::class, ConvertEmptyStringsToNull::class, ...$middleware])
            ->then(function () use ($route, &$result) {
                $result = $route->run();

                return new Response;
            });

        // Chưa tới controller: một middleware đã chặn và trả lời thay.
        return $result ?? $response;
    }

    private function result(mixed $result, Store $session): array
    {
        if ($result instanceof View) {
            return $result->getData();
        }
        if ($errors = $session->get('errors')?->all()) {
            throw new ToolException(implode(' ', $errors));
        }
        if (! $result instanceof RedirectResponse || ! $session->has('status')) {
            throw new ToolException('Chưa làm được việc này. Hãy tải lại trang rồi thử lại.');
        }

        return ['status' => $session->get('status'), 'view_url' => $session->get('view_url')];
    }

    /** request(), back(), per_request()… đọc request trong container; thông báo của redirect đi vào session tạm. */
    private function swap(Request $request, Store $session): void
    {
        app()->instance('request', $request);
        RequestFacade::clearResolvedInstance('request');
        app('redirect')->setSession($session);
    }

    private function message(Throwable $e): string
    {
        $status = $e instanceof HttpException ? $e->getStatusCode() : null;

        return match (true) {
            $e instanceof ValidationException => implode(' ', $e->validator->errors()->all()),
            $e instanceof AuthenticationException => 'Phiên đăng nhập đã hết. Hãy đăng nhập lại.',
            $e instanceof AuthorizationException, $status === 403 => 'Tài khoản này không có quyền làm việc đó.',
            $e instanceof ModelNotFoundException, $e instanceof NotFoundHttpException => 'Không tìm thấy mục này. Có thể mục đã bị xóa.',
            $e instanceof BadRequestException => 'Trợ lý không được phép làm việc này.',
            default => $this->unexpected($e),
        };
    }

    /** Chỉ ghi loại lỗi và vị trí: nội dung lỗi của database chứa cả dữ liệu của khách. */
    private function unexpected(Throwable $e): string
    {
        Log::error('Trợ lý gọi trang quản trị bị lỗi.', ['exception' => $e::class, 'at' => "{$e->getFile()}:{$e->getLine()}"]);

        return 'Có lỗi khi thực hiện. Hãy xem lại mục này rồi thử lại sau ít phút.';
    }
}
