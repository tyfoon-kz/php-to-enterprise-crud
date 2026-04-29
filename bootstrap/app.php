<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
return Application::configure(basePath: dirname(__DIR__))->withRouting(web: __DIR__.'/../routes/web.php')->withMiddleware(function (Middleware $middleware): void {})->withExceptions(function (Exceptions $exceptions): void { $exceptions->render(function (NotFoundHttpException $e, Request $request) { return $request->expectsJson() ? response()->json(['message' => 'Resource not found.'], 404) : null; }); })->create();
