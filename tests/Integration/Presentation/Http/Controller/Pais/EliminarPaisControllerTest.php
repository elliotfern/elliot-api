<?php

declare(strict_types=1);

namespace Tests\Integration\Presentation\Http\Controller\Pais;

use Ramsey\Uuid\Uuid;
use Symfony\Component\HttpFoundation\Response;

final class EliminarPaisControllerTest extends PaisControllerTestBase
{
    public function testEliminarPaisAmbAdministrador(): void
    {
        $id = $this->crearPais();

        $this->autenticar('admin');

        $this->client->request(
            'DELETE',
            '/api/pais/' . $id
        );

        self::assertResponseIsSuccessful();

        $response = $this->respostaJson();

        self::assertTrue($response['success']);
    }

    public function testEliminarPaisInexistentRetorna404(): void
    {
        $id = Uuid::uuid7()->toString();

        $this->autenticar('admin');

        $this->client->request(
            'DELETE',
            '/api/pais/' . $id
        );

        self::assertResponseStatusCodeSame(
            Response::HTTP_NOT_FOUND
        );
    }
}
