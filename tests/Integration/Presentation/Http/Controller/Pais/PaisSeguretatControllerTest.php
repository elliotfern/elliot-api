<?php

declare(strict_types=1);

namespace Tests\Integration\Presentation\Http\Controller\Pais;

use App\Infrastructure\Security\FirebaseTokenService;
use Ramsey\Uuid\Uuid;
use Symfony\Component\HttpFoundation\Response;

final class PaisSeguretatControllerTest extends PaisControllerTestBase
{
    public function testCrearPaisSenseJwtRetorna401(): void
    {
        $this->client->request(
            'POST',
            '/api/pais',
            server: ['CONTENT_TYPE' => 'application/json'],
            content: json_encode(
                ['pais' => 'País anónimo'],
                JSON_THROW_ON_ERROR
            )
        );

        self::assertResponseStatusCodeSame(
            Response::HTTP_UNAUTHORIZED
        );
    }

    public function testCrearPaisAmbUsuariNormalRetorna403(): void
    {
        $this->autenticar('user');

        $this->client->jsonRequest(
            'POST',
            '/api/pais',
            ['pais' => 'País usuario']
        );

        self::assertResponseStatusCodeSame(
            Response::HTTP_FORBIDDEN
        );
    }

    public function testCrearPaisAmbRolDesconegutRetorna403(): void
    {
        $this->autenticar('superadmin');

        $this->client->request(
            'POST',
            '/api/pais',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(
                ['nom' => 'País de prueba'],
                JSON_THROW_ON_ERROR
            )
        );

        self::assertResponseStatusCodeSame(
            Response::HTTP_FORBIDDEN
        );
    }

    public function testTokenCaducatRetorna401(): void
    {
        $tokenService = static::getContainer()->get(
            FirebaseTokenService::class
        );

        self::assertInstanceOf(
            FirebaseTokenService::class,
            $tokenService
        );

        $token = $tokenService->encode([
            'user_id' => Uuid::uuid7()->toString(),
            'role' => 'admin',
            'iat' => time() - 7200,
            'exp' => time() - 3600,
        ]);

        $this->assertTokenRetorna401($token);
    }

    public function testTokenManipulatRetorna401(): void
    {
        $this->assertTokenRetorna401('token-manipulado');
    }

    public function testMetodoPatchNoPermesRetorna405(): void
    {
        $this->client->request('PATCH', '/api/pais');

        self::assertResponseStatusCodeSame(
            Response::HTTP_METHOD_NOT_ALLOWED
        );
    }

    public function testMetodoPatchEnPaisIndividualRetorna405(): void
    {
        $id = Uuid::uuid7()->toString();

        $this->client->request(
            'PATCH',
            '/api/pais/' . $id
        );

        self::assertResponseStatusCodeSame(
            Response::HTTP_METHOD_NOT_ALLOWED
        );
    }
}
