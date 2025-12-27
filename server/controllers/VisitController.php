<?php
/**
 * Visit Controller
 * Handle visit management CRUD operations
 */
class VisitController
{
    private $visitModel;

    public function __construct($pdo)
    {
        $this->visitModel = new Visit($pdo);
    }

    /**
     * Get all visits
     * GET /api/visits
     */
    public function index()
    {
        AuthMiddleware::authenticate();

        $params = Router::getQueryParams();
        $page = isset($params['page']) ? (int) $params['page'] : 1;
        $limit = isset($params['limit']) ? (int) $params['limit'] : 10;
        $patientId = isset($params['patient_id']) ? (int) $params['patient_id'] : null;

        if ($patientId) {
            $result = $this->visitModel->getByPatientId($patientId, $page, $limit);
        } else {
            $result = $this->visitModel->getAll($page, $limit);
        }

        Response::success($result, 'Visits retrieved successfully');
    }

    /**
     * Get visit by ID
     * GET /api/visits/{id}
     */
    public function show($id)
    {
        AuthMiddleware::authenticate();

        $visit = $this->visitModel->getById($id);

        if ($visit) {
            Response::success($visit, 'Visit retrieved successfully');
        } else {
            Response::notFound('Visit not found');
        }
    }

    /**
     * Create new visit
     * POST /api/visits
     */
    public function store()
    {
        AuthMiddleware::requireAdmin();

        $data = Router::getJsonInput();

        // Validate input
        ValidationMiddleware::validate($data, [
            'patient_id' => ['required', 'integer'],
            'visit_date' => ['required'],
            'weight' => ['numeric'],
            'blood_pressure' => ['min:3']
        ]);

        $visit = $this->visitModel->create($data);

        if ($visit) {
            Response::created($visit, 'Visit created successfully');
        } else {
            Response::error('Failed to create visit');
        }
    }

    /**
     * Update visit
     * PUT /api/visits/{id}
     */
    public function update($id)
    {
        AuthMiddleware::requireAdmin();

        $visit = $this->visitModel->getById($id);

        if (!$visit) {
            Response::notFound('Visit not found');
        }

        $data = Router::getJsonInput();

        // Validate input
        $rules = [];

        if (isset($data['patient_id'])) {
            $rules['patient_id'] = ['integer'];
        }

        if (isset($data['weight'])) {
            $rules['weight'] = ['numeric'];
        }

        if (isset($data['blood_pressure'])) {
            $rules['blood_pressure'] = ['min:3'];
        }

        if (!empty($rules)) {
            ValidationMiddleware::validate($data, $rules);
        }

        $result = $this->visitModel->update($id, $data);

        if ($result) {
            $updatedVisit = $this->visitModel->getById($id);
            Response::success($updatedVisit, 'Visit updated successfully');
        } else {
            Response::error('Failed to update visit');
        }
    }

    /**
     * Delete visit
     * DELETE /api/visits/{id}
     */
    public function delete($id)
    {
        AuthMiddleware::requireAdmin();

        $visit = $this->visitModel->getById($id);

        if (!$visit) {
            Response::notFound('Visit not found');
        }

        $result = $this->visitModel->delete($id);

        if ($result) {
            Response::success(null, 'Visit deleted successfully');
        } else {
            Response::error('Failed to delete visit');
        }
    }
}
