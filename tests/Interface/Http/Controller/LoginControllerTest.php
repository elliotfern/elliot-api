<?php

namespace Tests\Interface\Http\Controller;

use Doctrine\DBAL\Connection;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

class LoginControllerTest extends WebTestCase
{
    private const ADMIN_EMAIL = 'admin@example.com';
    private const ADMIN_PASS  = 'admin123';

    private function ensureAdminUserExists(): void
    {
        /** @var Connection $db */
        $db = static::getContainer()->get(Connection::class);

        $exists = (int) $db->fetchOne(
            'SELECT COUNT(*) FROM db_users WHERE email = ?',
            [self::ADMIN_EMAIL]
        );

        if ($exists > 0) {
            // Asegura que el password sea el esperado (por si había otro)
            $db->executeStatement(
                'UPDATE db_users SET password = ? WHERE email = ?',
                [password_hash(self::ADMIN_PASS, PASSWORD_DEFAULT), self::ADMIN_EMAIL]
            );
            return;
        }

        // Genera 16 bytes para BINARY(16)
        $idBytes = random_bytes(16);

        $db->insert('db_users', [
            'id'         => $idBytes, // BINARY(16)
            'email'      => self::ADMIN_EMAIL,
            'password'   => password_hash(self::ADMIN_PASS, PASSWORD_DEFAULT),
            'nom'        => 'Admin',
            'cognom'     => 'Test',
            'userType'   => 1,   // ajusta si tu sistema usa otro valor para admin
            'avatar'     => 0,   // NOT NULL en tu schema
            'dateCreated' => (new \DateTimeImmutable())->format('Y-m-d H:i:s'),
        ]);
    }

    public function testLoginWithValidCredentials(): void
    {
        $client = static::createClient();
        $client->catchExceptions(false);

        $this->ensureAdminUserExists();

        $client->request(
            'POST',
            '/api/login',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_ORIGIN' => 'https://elliot.cat'],
            json_encode(['email' => self::ADMIN_EMAIL, 'password' => self::ADMIN_PASS], JSON_THROW_ON_ERROR)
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

        $this->assertMatchesRegularExpression('/^[\w-]+\.[\w-]+\.[\w-]+$/', $cookie->getValue());
    }

    public function testLoginWithInvalidCredentials(): void
    {
        $client = static::createClient();
        $client->catchExceptions(false);

        $this->ensureAdminUserExists();

        $client->request(
            'POST',
            '/api/login',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_ORIGIN' => 'https://elliot.cat'],
            json_encode(['email' => self::ADMIN_EMAIL, 'password' => 'wrong-password'], JSON_THROW_ON_ERROR)
        );

        $response = $client->getResponse();
        $this->assertEquals(Response::HTTP_UNAUTHORIZED, $response->getStatusCode(), 'Login should fail with invalid credentials');

        $data = json_decode($response->getContent(), true);
        $this->assertIsArray($data, 'Response should be valid JSON');
        $this->assertArrayHasKey('error', $data, 'Response should contain error message');
        $this->assertEquals('Contrasenya incorrecta', $data['error'] ?? '', 'Error message should match expected');
    }
}
