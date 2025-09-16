<?php

// src/Infrastructure/Http/EventListener/DomainRestrictionListener.php
namespace Infrastructure\Http\EventListener;

use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class DomainRestrictionListener
{
    public function __construct(private string $allowedDomains) {}

    public function onKernelRequest(RequestEvent $event): void
    {
        $request = $event->getRequest();
        $path = $request->getPathInfo();

        // Solo aplicar la lógica a rutas que empiezan con /api
        if (!str_starts_with($request->getPathInfo(), '/api')) {
            return;
        }

        // ⚠️ Excluir la doc OpenAPI (/api/doc, /api/doc.json, /api/doc.yaml)
        if (preg_match('#^/api/doc#', $path)) {
            return;
        }

        $origin = $request->headers->get('Origin') ?? $request->headers->get('Referer');

        if (!$origin) {
            throw new AccessDeniedHttpException('Missing Origin/Referer header.');
        }

        $host = parse_url($origin, PHP_URL_HOST);
        $scheme = parse_url($origin, PHP_URL_SCHEME);
        $base = $scheme . '://' . $host;

        $allowed = array_map('trim', explode(',', $this->allowedDomains));

        if (!in_array($base, $allowed, true)) {
            throw new AccessDeniedHttpException("Access denied: domain '$base' not allowed.");
        }
    }
}
