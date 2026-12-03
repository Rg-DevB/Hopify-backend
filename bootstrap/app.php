<?php

use App\Shared\Exceptions\AppointmentConflictException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // A scheduling conflict is a client error (422) attached
        // to the requested start_time, in Laravel's validation
        // error format so API consumers can display it as-is.
        $exceptions->render(function (AppointmentConflictException $e, Request $request) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => ['start_time' => [$e->getMessage()]],
            ], 422);
        });

        // A tenant route hit on the central (or an unknown) domain is
        // a client error, not a server error: answer 404 JSON instead
        // of stancl's default 500.
        $exceptions->render(function (\Stancl\Tenancy\Exceptions\TenantCouldNotBeIdentifiedOnDomainException $e, Request $request) {
            return response()->json([
                'message' => 'Clinic not found for this domain.',
            ], 404);
        });
    })->create();
