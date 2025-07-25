<?php

namespace Tests\Interface\Http\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

class LoginControllerTest extends WebTestCase
{
    public function testLoginWithValidCredentials(): void
    {
        $client = static::createClient();

        $client->request(
            'POST',
            '/api/login',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_ORIGIN' => 'https://elliot.cat'],
            json_encode([
                'email' => 'admin@example.com',
                'password' => 'admin123',
            ])
        );

        $response = $client->getResponse();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode(), 'Login should succeed');

        $data = json_decode($response->getContent(), true);
        $this->assertIsArray($data, 'Response should be valid JSON');
        $this->assertArrayHasKey('success', $data, 'Response should contain success field');
        $this->assertTrue($data['success'], 'Login should return success = true');

        $cookie = $client->getCookieJar()->get('token');
        $this->assertNotNull($cookie, 'JWT token should be set as cookie');
        $this->assertNotEmpty($cookie->getValue(), 'JWT token cookie value should not be empty');

        // Opcional: Validar formato básico JWT
        $this->assertMatchesRegularExpression('/^[\w-]+\.[\w-]+\.[\w-]+$/', $cookie->getValue());
    }

    public function testLoginWithInvalidCredentials(): void
    {
        $client = static::createClient();

        $client->request(
            'POST',
            '/api/login',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_ORIGIN' => 'https://elliot.cat'],
            json_encode([
                'email' => 'admin@example.com',
                'password' => 'wrong-password',
            ])
        );

        $response = $client->getResponse();

        $this->assertEquals(Response::HTTP_UNAUTHORIZED, $response->getStatusCode(), 'Login should fail with invalid credentials');

        $data = json_decode($response->getContent(), true);
        $this->assertIsArray($data, 'Response should be valid JSON');
        $this->assertArrayHasKey('error', $data, 'Response should contain error message');
        $this->assertEquals('Contrasenya incorrecta', $data['error'] ?? '', 'Error message should match expected');
    }
}
