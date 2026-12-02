
<?php

require_once __DIR__ . '/../models/Auth.php';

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
}
