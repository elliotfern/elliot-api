<?php

declare(strict_types=1);

namespace Tests\Integration\Presentation\Http\Controller\Pais;

use Ramsey\Uuid\Uuid;
use Symfony\Component\HttpFoundation\Response;

final class ActualitzarPaisControllerTest extends PaisControllerTestBase
{
    public function testActualitzarPaisAmbAdministrador(): void
    {
        $id = $this->crearPais();

        $this->autenticar('admin');

        $this->client->jsonRequest(
            'PUT',
            '/api/pais/' . $id,
            ['pais' => 'País actualizado']
        );

        self::assertResponseIsSuccessful();

        $response = $this->respostaJson();

        self::assertTrue($response['success']);
        self::assertSame(
            'País actualizado',
            $response['data']['pais']
        );
    }

    public function testActualitzarPaisInexistentRetorna404(): void
    {
        $id = Uuid::uuid7()->toString();

        $this->autenticar('admin');

        $this->client->jsonRequest(
            'PUT',
            '/api/pais/' . $id,
            ['pais' => 'País inexistente']
        );

        self::assertResponseStatusCodeSame(
            Response::HTTP_NOT_FOUND
        );
    }
}
