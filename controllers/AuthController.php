<?php

require_once __DIR__ . '/../models/Auth.php';
require_once __DIR__ . '/../helpers/JWT.php';

class AuthController
{
    private Auth $auth;

    public function __construct()
    {
        $this->auth = new Auth();
    }

    public function login(array $data): array
    {
        // Validate required fields
        if (
            empty($data['username']) ||
            empty($data['password'])
        ) {
            http_response_code(400);

            return [
                'status' => false,
                'message' => 'Username and password are required.'
            ];
        }

        $username = trim($data['username']);
        $password = $data['password'];

        // Find user by username
        $user = $this->auth->findByUsername($username);

        // Verify credentials
        if (!$user || $password !== $user['password']) {

            http_response_code(401);

            return [
                'status' => false,
                'message' => 'Invalid username or password.'
            ];
        }

        // Generate Access Token (1 day)
        $accessToken = JWT::generateAccessToken([
            'user_id' => $user['id']
        ]);

        // Generate Refresh Token (3 days)
        $refreshToken = JWT::generateRefreshToken([
            'user_id' => $user['id']
        ]);

        // Detect HTTPS connection
        $isHttps = (
            !empty($_SERVER['HTTPS']) &&
            $_SERVER['HTTPS'] !== 'off'
        );

        // Set Access Token Cookie
        setcookie('access_token', $accessToken, [
            'expires' => time() + (60 * 60 * 24),
            'path' => '/library/backend/public/api',
            'secure' => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);

        // Set Refresh Token Cookie
        setcookie('refresh_token', $refreshToken, [
            'expires' => time() + (60 * 60 * 24 * 3),
            'path' => '/library/backend/public/api',
            'secure' => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);

        // Authentication successful
        http_response_code(200);

        return [
            'status' => true,
            'message' => 'Authentication successful.',
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email']
            ]
        ];
    }


    // =====================================
    // REFRESH ACCESS TOKEN
    // =====================================

    public function refresh(): array
    {
        // Get Refresh Token from HttpOnly cookie
        $refreshToken = $_COOKIE['refresh_token'] ?? null;

        // Check whether refresh token exists
        if (!$refreshToken) {

            http_response_code(401);

            return [
                'status' => false,
                'message' => 'Refresh token not found. Please login again.'
            ];
        }

        try {

            // Verify Refresh Token
            $payload = JWT::verify($refreshToken, 'refresh');

            // Check user ID exists
            if (empty($payload->user_id)) {
                throw new UnexpectedValueException('Invalid refresh token.');
            }

            // Generate new Access Token
            $accessToken = JWT::generateAccessToken([
                'user_id' => $payload->user_id
            ]);

            // Detect HTTPS connection
            $isHttps = (
                !empty($_SERVER['HTTPS']) &&
                $_SERVER['HTTPS'] !== 'off'
            );

            // Set new Access Token Cookie
            setcookie('access_token', $accessToken, [
                'expires' => time() + (60 * 60 * 24),
                'path' => '/library/backend/public/api',
                'secure' => $isHttps,
                'httponly' => true,
                'samesite' => 'Lax'
            ]);

            http_response_code(200);

            return [
                'status' => true,
                'message' => 'Access token refreshed successfully.'
            ];

        } catch (Throwable $e) {

            http_response_code(401);

            return [
                'status' => false,
                'message' => 'Refresh token is invalid or expired. Please login again.'
            ];
        }
    }

// =====================================
// LOGOUT
// =====================================

public function logout(): array
{
    // Detect HTTPS connection
    $isHttps = (
        !empty($_SERVER['HTTPS']) &&
        $_SERVER['HTTPS'] !== 'off'
    );

    // Delete Access Token Cookie
    setcookie('access_token', '', [
        'expires' => time() - 3600,
        'path' => '/library/backend/public/api',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    // Delete Refresh Token Cookie
    setcookie('refresh_token', '', [
        'expires' => time() - 3600,
        'path' => '/library/backend/public/api',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    http_response_code(200);

    return [
        'status' => true,
        'message' => 'Logged out successfully.'
    ];
}


}
