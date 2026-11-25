<?php

declare(strict_types=1);

namespace Tests\Integration\Presentation\Http\Controller\Pais;

use Symfony\Component\HttpFoundation\Response;

final class CrearPaisControllerTest extends PaisControllerTestBase
{
    public function testCrearPaisAmbAdministrador(): void
    {
        $this->autenticar('admin');

        $this->client->jsonRequest(
            'POST',
            '/api/pais',
            ['pais' => 'País creado por test']
        );

        self::assertResponseStatusCodeSame(Response::HTTP_CREATED);

        $response = $this->respostaJson();

        self::assertTrue($response['success']);
        self::assertSame(
            'País creado por test',
            $response['data']['pais']
        );
    }

    public function testCrearPaisAmbNomBuitRetorna400(): void
    {
        $this->autenticar('admin');

        $this->client->jsonRequest(
            'POST',
            '/api/pais',
            ['pais' => '']
        );

        self::assertResponseStatusCodeSame(
            Response::HTTP_BAD_REQUEST
        );
    }
}
