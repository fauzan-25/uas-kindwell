<?php
/**
 * Response Helper Class
 * Standardized JSON response untuk API
 */
class Response
{
    /**
     * Send success response
     */
    public static function success($data = null, $message = 'Success', $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');

        $response = [
            'success' => true,
            'message' => $message,
            'data' => $data
        ];

        echo json_encode($response, JSON_PRETTY_PRINT);
        exit;
    }

    /**
     * Send error response
     */
    public static function error($message = 'Error occurred', $errors = [], $statusCode = 400)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');

        $response = [
            'success' => false,
            'message' => $message,
            'errors' => $errors
        ];

        echo json_encode($response, JSON_PRETTY_PRINT);
        exit;
    }

    /**
     * Send created response (201)
     */
    public static function created($data = null, $message = 'Resource created successfully')
    {
        self::success($data, $message, 201);
    }

    /**
     * Send unauthorized response (401)
     */
    public static function unauthorized($message = 'Unauthorized')
    {
        self::error($message, [], 401);
    }

    /**
     * Send forbidden response (403)
     */
    public static function forbidden($message = 'Forbidden')
    {
        self::error($message, [], 403);
    }

    /**
     * Send not found response (404)
     */
    public static function notFound($message = 'Resource not found')
    {
        self::error($message, [], 404);
    }

    /**
     * Send validation error response (422)
     */
    public static function validationError($errors = [], $message = 'Validation failed')
    {
        self::error($message, $errors, 422);
    }

    /**
     * Send internal server error (500)
     */
    public static function serverError($message = 'Internal server error')
    {
        self::error($message, [], 500);
    }
}
