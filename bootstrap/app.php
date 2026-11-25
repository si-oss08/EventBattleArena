<?php

use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

        $middleware->web(append: [
            HandleAppearance::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);

        $middleware->alias([
            'role' => EnsureUserHasRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (HttpExceptionInterface $exception, Request $request) {
            if ($request->expectsJson()) {
                return null;
            }

            $status = $exception->getStatusCode();

            if (! in_array($status, [403, 404, 419, 429], true)) {
                return null;
            }

            return Inertia::render('errors/Error', [
                'status' => $status,
                'message' => $status === 403
                    ? 'Anda tidak memiliki izin untuk membuka halaman ini.'
                    : ($status === 404
                        ? 'Halaman yang Anda cari tidak ditemukan.'
                        : 'Sesi atau permintaan Anda tidak valid. Silakan coba lagi.'),
            ])->toResponse($request)->setStatusCode($status);
        });

        $exceptions->render(function (Throwable $exception, Request $request) {
            if (config('app.debug') || $request->expectsJson()) {
                return null;
            }

            return Inertia::render('errors/Error', [
                'status' => 500,
                'message' => 'Terjadi kesalahan pada server. Silakan coba beberapa saat lagi.',
            ])->toResponse($request)->setStatusCode(500);
        });
    })->create();
