<?php
/**
 * Authentication Middleware
 * Verify JWT token dan protect routes
 */
class AuthMiddleware
{
    /**
     * Require authentication
     * Verify JWT token dan return user data
     */
    public static function authenticate()
    {
        $user = JWT::getCurrentUser();

        if (!$user) {
            Response::unauthorized('Authentication required. Please provide a valid token.');
        }

        return $user;
    }

    /**
     * Require specific role
     */
    public static function requireRole($requiredRole)
    {
        $user = self::authenticate();

        if ($user['role'] !== $requiredRole) {
            Response::forbidden('You do not have permission to access this resource.');
        }

        return $user;
    }

    /**
     * Require admin role (bidan)
     */
    public static function requireAdmin()
    {
        return self::requireRole('bidan');
    }

    /**
     * Optional authentication
     * Return user if authenticated, null otherwise
     */
    public static function optional()
    {
        return JWT::getCurrentUser();
    }
}
