<?php

declare(strict_types=1);

namespace Tests\Integration\Presentation\Http\Controller\Pais;

final class LlistarPaisControllerTest extends PaisControllerTestBase
{
    public function testListarPaisSenseAutenticacio(): void
    {
        $this->client->request('GET', '/api/pais');

        self::assertResponseIsSuccessful();

        $response = $this->respostaJson();

        self::assertTrue($response['success']);
        self::assertIsArray($response['data']);
    }
}
