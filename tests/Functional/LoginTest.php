<?php

namespace Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

class LoginTest extends WebTestCase
{
    public function testLoginWithValidCredentials(): void
    {
        $client = static::createClient();

        $client->request('POST', '/api/login', [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ORIGIN' => 'https://elliot.cat'
        ], json_encode([
            'email' => 'admin@example.com',
            'password' => 'admin123',
        ]));

        $response = $client->getResponse();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode(), 'Login should succeed');

        $data = json_decode($response->getContent(), true);
        $this->assertArrayHasKey('token', $data, 'Response should contain token');

        if ($response->getStatusCode() !== 200) {
            fwrite(STDERR, "\nResponse content:\n" . $response->getContent() . "\n");
        }

        $this->assertEquals(200, $response->getStatusCode());

        // Opcional: verificar cookie si usas cookie para el token
        $cookie = $client->getCookieJar()->get('token');
        $this->assertNotNull($cookie, 'JWT token should be set as cookie');
    }

    public function testLoginWithInvalidCredentials(): void
    {
        $client = static::createClient();

        $client->request('POST', '/api/login', [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ORIGIN' => 'https://elliot.cat'
        ], json_encode([
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ]));

        $response = $client->getResponse();

        $this->assertEquals(Response::HTTP_UNAUTHORIZED, $response->getStatusCode(), 'Login should fail with invalid credentials');

        if ($response->getStatusCode() !== 200) {
            fwrite(STDERR, "\nResponse content:\n" . $response->getContent() . "\n");
        }

        $this->assertEquals(200, $response->getStatusCode());
    }
}
