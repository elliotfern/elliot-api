<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\EventSubscriber;

use App\Application\Pais\Exception\PaisNoTrobatException;
use App\Application\Shared\Exception\ValidationException;
use App\Domain\Correu\Exception\MissatgeJaEnPapereraException;
use App\Domain\Shared\Exception\NotFoundException;
use App\Infrastructure\Http\Message\ApiMessages;
use App\Infrastructure\Http\Response\ApiResponseFactory;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;

use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

use Symfony\Component\Security\Core\Exception\AuthenticationException;

final class ApiExceptionSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private readonly ApiResponseFactory $responseFactory,
        private readonly LoggerInterface $logger,
    ) {}

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::EXCEPTION => 'onKernelException',
        ];
    }

    public function onKernelException(ExceptionEvent $event): void
    {
        $request = $event->getRequest();
        $path = $request->getPathInfo();

        // Aquest subscriber només tracta les peticions de l'API.
        if ('/api' !== $path && !str_starts_with($path, '/api/')) {
            return;
        }

        // No substituïm una resposta que ja hagi generat Symfony.
        if ($event->hasResponse()) {
            return;
        }

        $exception = $event->getThrowable();

        // Deixem que Symfony Security gestioni l'autenticació i els permisos.
        if (
            $exception instanceof AuthenticationException
            || $exception instanceof AccessDeniedException
        ) {
            return;
        }

        // Deixem que Symfony gestioni les excepcions HTTP (404, 405, etc.).
        if ($exception instanceof HttpExceptionInterface) {
            return;
        }

        if (
            $exception instanceof NotFoundException
            || $exception instanceof PaisNoTrobatException
        ) {
            $event->setResponse(
                $this->responseFactory->error(
                    ApiMessages::error('not_found'),
                    [],
                    404,
                )
            );

            return;
        }

        if ($exception instanceof MissatgeJaEnPapereraException) {
            $event->setResponse(
                $this->responseFactory->error(
                    ApiMessages::error('missatge_ja_paperera'),
                    [],
                    409,
                )
            );

            return;
        }

        if ($exception instanceof ValidationException) {
            $event->setResponse(
                $this->responseFactory->error(
                    $exception->getMessage(),
                    $exception->errors(),
                    422,
                )
            );

            return;
        }

        // Errors de validació del domini.
        if ($exception instanceof \InvalidArgumentException) {
            $event->setResponse(
                $this->responseFactory->error(
                    ApiMessages::error('validacio'),
                    [$exception->getMessage()],
                    400,
                )
            );

            return;
        }

        $this->logger->error(
            'Error inesperat durant una petició de l’API.',
            [
                'exception' => $exception,
                'path' => $path,
            ],
        );

        $event->setResponse(
            $this->responseFactory->error(
                ApiMessages::error('internal'),
                [],
                500,
            )
        );
    }
}
