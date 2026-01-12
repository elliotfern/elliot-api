<?php

namespace Infrastructure\Http\EventListener;

use Application\Exception\NotFoundException;
use Infrastructure\Http\ApiResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

final class ApiExceptionListener
{
    public function onKernelException(ExceptionEvent $event): void
    {
        $request = $event->getRequest();

        // Solo para rutas /api
        if (strpos($request->getPathInfo(), '/api') !== 0) {
            return;
        }

        $exception = $event->getThrowable();

        // 1) Excepcions d'Application -> 404
        if ($exception instanceof NotFoundException) {
            $event->setResponse(
                ApiResponse::error($exception->getMessage(), [], 404)
            );
            return;
        }

        // 2) Excepcions HTTP de Symfony (si les uses en algun lloc)
        if ($exception instanceof HttpExceptionInterface) {
            $event->setResponse(
                ApiResponse::error($exception->getMessage(), [], $exception->getStatusCode())
            );
            return;
        }

        // 3) Default: 500
        $event->setResponse(
            ApiResponse::error('Error intern del servidor.', [$exception->getMessage()], 500)
        );
    }
}
