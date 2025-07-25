<?php

namespace Tests\Interface\Http\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;
use Domain\Repository\UserRepositoryInterface;
use Domain\Entity\User;

class CreateUserControllerTest extends WebTestCase
{
    public function testCreateUserSuccess(): void
    {
        $client = static::createClient();

        // Simulamos un JSON válido para crear usuario
        $payload = [
            'firstName' => 'Elliot',
            'lastName' => 'Fernandez',
            'email' => 'elliot+' . uniqid() . '@example.com',
            'password' => 'secret123',
            'userType' => 1, // ADMIN
            'avatar' => 2
        ];

        $client->request(
            'POST',
            '/api/users',
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_ORIGIN' => 'https://elliot.cat'
            ],
            json_encode($payload)
        );

        $response = $client->getResponse();

        // Validamos status HTTP 200 OK
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());

        // Validamos JSON de respuesta
        $responseData = json_decode($response->getContent(), true);

        $this->assertEquals('success', $responseData['status']);
        $this->assertEquals('Usuari creat correctament', $responseData['message']);
        $this->assertArrayHasKey('id', $responseData['data']);
        $this->assertArrayHasKey('email', $responseData['data']);
        $this->assertEquals('elliot@example.com', $responseData['data']['email']);
    }

    public function testCreateUserValidationError(): void
    {
        $client = static::createClient();

        // Payload con email inválido y sin password
        $payload = [
            'firstName' => 'Elliot',
            'lastName' => 'Fernandez',
            'email' => 'invalid-email',
            'password' => '',
            'userType' => 99, // inválido
            'avatar' => 2
        ];

        $client->request(
            'POST',
            '/api/users',
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_ORIGIN' => 'https://elliot.cat'
            ],
            json_encode($payload)
        );

        $response = $client->getResponse();

        // Validamos status HTTP 400 Bad Request
        $this->assertEquals(Response::HTTP_BAD_REQUEST, $response->getStatusCode());

        $responseData = json_decode($response->getContent(), true);

        $this->assertEquals('error', $responseData['status']);
        $this->assertEquals('Dades no vàlides', $responseData['message']);
        $this->assertArrayHasKey('email', $responseData['errors']);
        $this->assertArrayHasKey('password', $responseData['errors']);
        $this->assertArrayHasKey('userType', $responseData['errors']);
    }
}
