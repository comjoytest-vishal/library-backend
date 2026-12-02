<?php

require_once __DIR__ . '/../helpers/JWT.php';

class AuthMiddleware
{
    public static function authenticate(): ?object
    {
        // Get access token from HttpOnly cookie
        $token = $_COOKIE['access_token'] ?? null;

        // Check whether access token exists
        if (!$token) {
            return null;
        }

        try {

            // Verify JWT signature, expiry and token type
            $payload = JWT::verify($token, 'access');

            // Check user ID exists in token
            if (empty($payload->user_id)) {
                return null;
            }

            // Return authenticated user information
            return $payload;

        } catch (Throwable $e) {

            // Invalid, expired or incorrectly signed token
            return null;
        }
    }
}