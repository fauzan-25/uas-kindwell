<?php
/**
 * Authentication Controller
 * Handle user authentication (register, login, logout)
 */
class AuthController
{
    private $userModel;

    public function __construct($pdo)
    {
        $this->userModel = new User($pdo);
    }

    /**
     * Register new user
     * POST /api/auth/register
     */
    public function register()
    {
        $data = Router::getJsonInput();

        // Validate input
        ValidationMiddleware::validate($data, [
            'name' => ['required', 'min:3'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6'],
            'role' => ['in:ibu,bidan']
        ]);

        $role = isset($data['role']) ? $data['role'] : 'ibu';

        $result = $this->userModel->register(
            $data['name'],
            $data['email'],
            $data['password'],
            $role
        );

        if ($result) {
            Response::created([
                'message' => 'Registration successful. Please login.'
            ], 'User registered successfully');
        } else {
            Response::error('Registration failed. Email may already exist.');
        }
    }

    /**
     * Login user
     * POST /api/auth/login
     */
    public function login()
    {
        $data = Router::getJsonInput();

        // Validate input
        ValidationMiddleware::validate($data, [
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        $user = $this->userModel->login($data['email'], $data['password']);

        if ($user) {
            // Generate JWT token
            $payload = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role']
            ];

            $token = JWT::generate($payload, 3600); // 1 hour
            $refreshToken = JWT::generate($payload, 604800); // 7 days

            Response::success([
                'user' => [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ],
                'token' => $token,
                'refresh_token' => $refreshToken,
                'expires_in' => 3600
            ], 'Login successful');
        } else {
            Response::unauthorized('Invalid email or password');
        }
    }

    /**
     * Get current user info
     * GET /api/auth/me
     */
    public function me()
    {
        $user = AuthMiddleware::authenticate();

        $userDetails = $this->userModel->getById($user['id']);

        if ($userDetails) {
            Response::success($userDetails, 'User details retrieved');
        } else {
            Response::notFound('User not found');
        }
    }

    /**
     * Logout (client-side token removal)
     * POST /api/auth/logout
     */
    public function logout()
    {
        AuthMiddleware::authenticate();

        Response::success(null, 'Logout successful. Please remove token from client.');
    }

    /**
     * Refresh token
     * POST /api/auth/refresh
     */
    public function refresh()
    {
        $data = Router::getJsonInput();

        if (!isset($data['refresh_token'])) {
            Response::error('Refresh token is required');
        }

        $payload = JWT::verify($data['refresh_token']);

        if (!$payload) {
            Response::unauthorized('Invalid or expired refresh token');
        }

        // Generate new access token
        $newPayload = [
            'id' => $payload['id'],
            'name' => $payload['name'],
            'email' => $payload['email'],
            'role' => $payload['role']
        ];

        $newToken = JWT::generate($newPayload, 3600);

        Response::success([
            'token' => $newToken,
            'expires_in' => 3600
        ], 'Token refreshed successfully');
    }
}
