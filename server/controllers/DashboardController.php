<?php
/**
 * Dashboard Controller
 * Handle dashboard statistics and data
 */
class DashboardController
{
    private $pdo;
    private $userModel;
    private $patientModel;
    private $visitModel;
    private $articleModel;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->userModel = new User($pdo);
        $this->patientModel = new Patient($pdo);
        $this->visitModel = new Visit($pdo);
        $this->articleModel = new Article($pdo);
    }

    /**
     * Get dashboard statistics
     * GET /api/dashboard/stats
     */
    public function stats()
    {
        $user = AuthMiddleware::authenticate();

        $stats = [
            'total_users' => $this->userModel->count(),
            'total_patients' => $this->patientModel->count(),
            'total_visits' => $this->visitModel->count(),
            'total_articles' => $this->articleModel->count(),
            'recent_visits' => $this->visitModel->getRecent(5),
            'recent_articles' => $this->articleModel->getRecent(3)
        ];

        Response::success($stats, 'Dashboard statistics retrieved successfully');
    }
}
