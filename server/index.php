<?php
/**
 * KindWell API Server
 * RESTful API Entry Point
 */

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// CORS Headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Autoload dependencies
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/api/Response.php';
require_once __DIR__ . '/api/JWT.php';
require_once __DIR__ . '/api/Router.php';
require_once __DIR__ . '/middleware/AuthMiddleware.php';
require_once __DIR__ . '/middleware/ValidationMiddleware.php';

// Load models
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Patient.php';
require_once __DIR__ . '/models/Visit.php';
require_once __DIR__ . '/models/Article.php';

// Load controllers
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/UserController.php';
require_once __DIR__ . '/controllers/PatientController.php';
require_once __DIR__ . '/controllers/VisitController.php';
require_once __DIR__ . '/controllers/ArticleController.php';
require_once __DIR__ . '/controllers/DashboardController.php';

// Initialize router
$router = new Router();

// Initialize controllers
$authController = new AuthController($pdo);
$userController = new UserController($pdo);
$patientController = new PatientController($pdo);
$visitController = new VisitController($pdo);
$articleController = new ArticleController($pdo);
$dashboardController = new DashboardController($pdo);

// ============================================
// Authentication Routes
// ============================================
$router->post('/api/auth/register', [$authController, 'register']);
$router->post('/api/auth/login', [$authController, 'login']);
$router->post('/api/auth/logout', [$authController, 'logout']);
$router->get('/api/auth/me', [$authController, 'me']);
$router->post('/api/auth/refresh', [$authController, 'refresh']);

// ============================================
// User Routes
// ============================================
$router->get('/api/users', [$userController, 'index']);
$router->get('/api/users/{id}', [$userController, 'show']);
$router->put('/api/users/{id}', [$userController, 'update']);
$router->delete('/api/users/{id}', [$userController, 'delete']);

// ============================================
// Patient Routes
// ============================================
$router->get('/api/patients', [$patientController, 'index']);
$router->get('/api/patients/{id}', [$patientController, 'show']);
$router->post('/api/patients', [$patientController, 'store']);
$router->put('/api/patients/{id}', [$patientController, 'update']);
$router->delete('/api/patients/{id}', [$patientController, 'delete']);

// ============================================
// Visit Routes
// ============================================
$router->get('/api/visits', [$visitController, 'index']);
$router->get('/api/visits/{id}', [$visitController, 'show']);
$router->post('/api/visits', [$visitController, 'store']);
$router->put('/api/visits/{id}', [$visitController, 'update']);
$router->delete('/api/visits/{id}', [$visitController, 'delete']);

// ============================================
// Article Routes
// ============================================
$router->get('/api/articles', [$articleController, 'index']);
$router->get('/api/articles/{id}', [$articleController, 'show']);
$router->post('/api/articles', [$articleController, 'store']);
$router->put('/api/articles/{id}', [$articleController, 'update']);
$router->delete('/api/articles/{id}', [$articleController, 'delete']);

// ============================================
// Dashboard Routes
// ============================================
$router->get('/api/dashboard/stats', [$dashboardController, 'stats']);

// ============================================
// Health Check
// ============================================
$router->get('/api/health', function () {
    Response::success([
        'status' => 'healthy',
        'timestamp' => date('Y-m-d H:i:s'),
        'version' => '1.0.0'
    ], 'API is running');
});

// Dispatch request
try {
    $router->dispatch();
} catch (Exception $e) {
    Response::serverError($e->getMessage());
}
