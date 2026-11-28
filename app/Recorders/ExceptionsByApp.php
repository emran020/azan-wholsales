<?php

namespace App\Recorders;

use Carbon\CarbonImmutable;
use Illuminate\Contracts\Config\Repository;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Contracts\Foundation\Application;
use Laravel\Pulse\Events\ExceptionReported;
use Laravel\Pulse\Pulse;
use Throwable;

class ExceptionsByApp
{
    public function __construct(
        protected Pulse $pulse,
        protected Repository $config,
    ) {}

    public function register(callable $record, Application $app): void
    {
        $app->afterResolving(ExceptionHandler::class, fn (ExceptionHandler $handler) => $handler->reportable(fn (Throwable $e) => $record($e)));

        if ($app->resolved(ExceptionHandler::class)) {
            $app->make(ExceptionHandler::class)->reportable(fn (Throwable $e) => $record($e));
        }

        $app->afterResolving(Dispatcher::class, fn (Dispatcher $events) => $events->listen(fn (ExceptionReported $event) => $record($event->exception)));

        if ($app->resolved(Dispatcher::class)) {
            $app->make(Dispatcher::class)->listen(fn (ExceptionReported $event) => $record($event->exception));
        }
    }

    public function record(Throwable $e): void
    {
        $this->pulse->lazy(function () {
            $appName = $this->config->get('pulse.recorders.' . static::class . '.app_name', config('app.name'));
            $timestamp = CarbonImmutable::now()->getTimestamp();

            $this->pulse->record(
                type: 'exception_by_app',
                key: $appName,
                timestamp: $timestamp,
                value: $timestamp,
            )->count()->max();
        });
    }
}
