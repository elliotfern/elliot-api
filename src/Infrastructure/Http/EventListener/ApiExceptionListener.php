<?php
// src/EventListener/ApiExceptionListener.php
namespace Infrastructure\Http\EventListener;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class ApiExceptionListener
{
    public function onKernelException(ExceptionEvent $event)
    {
        $request = $event->getRequest();

        // Solo para rutas que empiecen con /api o si el cliente espera JSON
        if (strpos($request->getPathInfo(), '/api') !== 0) {
            return;
        }

        $exception = $event->getThrowable();

        $statusCode = $exception instanceof HttpExceptionInterface
            ? $exception->getStatusCode()
            : JsonResponse::HTTP_INTERNAL_SERVER_ERROR;

        $data = [
            'error' => true,
            'message' => $exception->getMessage(),
        ];

        $response = new JsonResponse($data, $statusCode);
        $event->setResponse($response);
    }
}
