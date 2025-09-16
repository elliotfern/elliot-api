<?php

namespace Infrastructure\Symfony\Controller;

use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

use Application\UseCase\Pais\CreatePais;
use Application\UseCase\Pais\UpdatePais;
use Application\UseCase\Pais\DeletePais;
use Application\UseCase\Pais\GetPaisById;
use Application\UseCase\Pais\ListPaisos;
use Application\DTO\Pais\CreatePaisInput;
use Application\DTO\Pais\UpdatePaisInput;
use Application\DTO\Pais\ListPaisosQuery;

#[Route('/api/paisos')]
final class PaisController
{
    public function __construct(
        private CreatePais $createPais,
        private UpdatePais $updatePais,
        private DeletePais $deletePais,
        private GetPaisById $getPaisById,
        private ListPaisos $listPaisos
    ) {}

    #[Route('', methods: ['GET'])]
    public function index(Request $req): JsonResponse
    {
        $q = $req->query->get('q');
        $page = (int)($req->query->get('page', 1));
        $perPage = (int)($req->query->get('perPage', 20));

        $result = $this->listPaisos->execute(new ListPaisosQuery($q, $page, $perPage));

        $items = array_map(function ($p) {
            return [
                'id' => $p->getId()->toString(),
                'pais_ca' => $p->getNomCa(),
                'pais_en' => $p->getNomEn(),
            ];
        }, $result['items']);

        return new JsonResponse([
            'status' => 'success',
            'data' => [
                'items' => $items,
                'total' => $result['total'],
                'page' => $result['page'],
                'perPage' => $result['perPage'],
                'pages' => $result['pages'],
            ],
        ]);
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $req): JsonResponse
    {
        $payload = json_decode($req->getContent() ?: '[]', true);
        $paisCa = trim((string)($payload['pais_ca'] ?? ''));
        $paisEn = trim((string)($payload['pais_en'] ?? ''));

        if ($paisCa === '' || $paisEn === '') {
            return new JsonResponse(['status' => 'error', 'message' => 'pais_ca i pais_en són obligatoris'], 422);
        }

        $pais = $this->createPais->execute(new CreatePaisInput($paisCa, $paisEn));

        return new JsonResponse([
            'status' => 'success',
            'data' => [
                'id' => $pais->getId()->toString(),
                'pais_ca' => $pais->getNomCa(),
                'pais_en' => $pais->getNomEn(),
            ],
        ], 201);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(string $id): JsonResponse
    {
        $pais = $this->getPaisById->execute($id);
        if (!$pais) {
            return new JsonResponse(['status' => 'error', 'message' => 'Not found'], 404);
        }

        return new JsonResponse([
            'status' => 'success',
            'data' => [
                'id' => $pais->getId()->toString(),
                'pais_ca' => $pais->getNomCa(),
                'pais_en' => $pais->getNomEn(),
            ],
        ]);
    }

    #[Route('/{id}', methods: ['PUT', 'PATCH'])]
    public function update(string $id, Request $req): JsonResponse
    {
        $payload = json_decode($req->getContent() ?: '[]', true);
        $nomCa = array_key_exists('pais_ca', $payload) ? (string)$payload['pais_ca'] : null;
        $nomEn = array_key_exists('pais_en', $payload) ? (string)$payload['pais_en'] : null;

        if ($nomCa === null && $nomEn === null) {
            return new JsonResponse(['status' => 'error', 'message' => 'Nada que actualizar'], 400);
        }

        $pais = $this->updatePais->execute(new UpdatePaisInput($id, $nomCa, $nomEn));
        if (!$pais) {
            return new JsonResponse(['status' => 'error', 'message' => 'Not found'], 404);
        }

        return new JsonResponse([
            'status' => 'success',
            'data' => [
                'id' => $pais->getId()->toString(),
                'pais_ca' => $pais->getNomCa(),
                'pais_en' => $pais->getNomEn(),
            ],
        ]);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(string $id): JsonResponse
    {
        $ok = $this->deletePais->execute($id);
        if (!$ok) {
            return new JsonResponse(['status' => 'error', 'message' => 'Not found'], 404);
        }
        return new JsonResponse(['status' => 'success', 'message' => 'Deleted']);
    }
}
