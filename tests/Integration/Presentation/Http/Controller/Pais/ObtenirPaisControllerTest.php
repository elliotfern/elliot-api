<?php

declare(strict_types=1);

namespace Tests\Integration\Presentation\Http\Controller\Pais;

use Ramsey\Uuid\Uuid;
use Symfony\Component\HttpFoundation\Response;

final class ObtenirPaisControllerTest extends PaisControllerTestBase
{
    public function testObtenirPaisSenseAutenticacio(): void
    {
        $id = $this->crearPais();

        $this->client->getCookieJar()->clear();

        $this->client->request('GET', '/api/pais/' . $id);

        self::assertResponseIsSuccessful();

        $response = $this->respostaJson();

        self::assertTrue($response['success']);
        self::assertSame($id, $response['data']['id']);
    }

    public function testObtenirPaisAmbIdInvalidRetorna400(): void
    {
        $this->client->request('GET', '/api/pais/id-invalid');

        self::assertResponseStatusCodeSame(
            Response::HTTP_BAD_REQUEST
        );
    }

    public function testObtenirPaisInexistentRetorna404(): void
    {
        $id = Uuid::uuid7()->toString();

        $this->client->request('GET', '/api/pais/' . $id);

        self::assertResponseStatusCodeSame(
            Response::HTTP_NOT_FOUND
        );
    }
}
