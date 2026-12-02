<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Firebase\JWT\JWT as FirebaseJWT;
use Firebase\JWT\Key;

class JWT
{
    private static function getSecret(): string
    {
        $envPath = dirname(__DIR__) . '/.env';

        $env = parse_ini_file($envPath);

        if ($env === false || empty($env['JWT_SECRET'])) {
            throw new RuntimeException('JWT secret is missing.');
        }

        return $env['JWT_SECRET'];
    }

    // Generate Access Token (1 day)
    public static function generateAccessToken(array $payload): string
    {
        return self::generate($payload, 'access', 60 * 60 * 24);
    }

    // Generate Refresh Token (3 days)
    public static function generateRefreshToken(array $payload): string
    {
        return self::generate($payload, 'refresh', 60 * 60 * 24 * 3);
    }

    // Common token generation method
    private static function generate(
        array $payload,
        string $type,
        int $expiry
    ): string {

        $secret = self::getSecret();

        $issuedAt = time();
        $expiresAt = $issuedAt + $expiry;

        $payload['type'] = $type;
        $payload['iat'] = $issuedAt;
        $payload['exp'] = $expiresAt;

        return FirebaseJWT::encode(
            $payload,
            $secret,
            'HS256'
        );
    }

    // Verify JWT Token
    public static function verify(string $token, string $expectedType): object
    {
        $secret = self::getSecret();

        $decoded = FirebaseJWT::decode(
            $token,
            new Key($secret, 'HS256')
        );

        // Check token type
        if (!isset($decoded->type) || $decoded->type !== $expectedType) {
            throw new UnexpectedValueException('Invalid token type.');
        }

        return $decoded;
    }
}