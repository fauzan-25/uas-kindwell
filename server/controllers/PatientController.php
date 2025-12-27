<?php
/**
 * Patient Controller
 * Handle patient management CRUD operations
 */
class PatientController
{
    private $patientModel;

    public function __construct($pdo)
    {
        $this->patientModel = new Patient($pdo);
    }

    /**
     * Get all patients
     * GET /api/patients
     */
    public function index()
    {
        AuthMiddleware::authenticate();

        $params = Router::getQueryParams();
        $page = isset($params['page']) ? (int) $params['page'] : 1;
        $limit = isset($params['limit']) ? (int) $params['limit'] : 10;
        $search = isset($params['search']) ? $params['search'] : null;

        if ($search) {
            $result = $this->patientModel->search($search, $page, $limit);
        } else {
            $result = $this->patientModel->getAll($page, $limit);
        }

        Response::success($result, 'Patients retrieved successfully');
    }

    /**
     * Get patient by ID
     * GET /api/patients/{id}
     */
    public function show($id)
    {
        AuthMiddleware::authenticate();

        $patient = $this->patientModel->getById($id);

        if ($patient) {
            Response::success($patient, 'Patient retrieved successfully');
        } else {
            Response::notFound('Patient not found');
        }
    }

    /**
     * Create new patient
     * POST /api/patients
     */
    public function store()
    {
        AuthMiddleware::requireAdmin();

        $data = Router::getJsonInput();

        // Validate input
        ValidationMiddleware::validate($data, [
            'name' => ['required', 'min:3'],
            'nik' => ['required', 'min:16', 'max:16', 'unique:patients,nik'],
            'age' => ['required', 'integer'],
            'phone' => ['min:10']
        ]);

        $patient = $this->patientModel->create($data);

        if ($patient) {
            Response::created($patient, 'Patient created successfully');
        } else {
            Response::error('Failed to create patient');
        }
    }

    /**
     * Update patient
     * PUT /api/patients/{id}
     */
    public function update($id)
    {
        AuthMiddleware::requireAdmin();

        $patient = $this->patientModel->getById($id);

        if (!$patient) {
            Response::notFound('Patient not found');
        }

        $data = Router::getJsonInput();

        // Validate input
        $rules = [];

        if (isset($data['name'])) {
            $rules['name'] = ['min:3'];
        }

        if (isset($data['nik'])) {
            $rules['nik'] = ['min:16', 'max:16'];
        }

        if (isset($data['age'])) {
            $rules['age'] = ['integer'];
        }

        if (isset($data['phone'])) {
            $rules['phone'] = ['min:10'];
        }

        if (!empty($rules)) {
            ValidationMiddleware::validate($data, $rules);
        }

        $result = $this->patientModel->update($id, $data);

        if ($result) {
            $updatedPatient = $this->patientModel->getById($id);
            Response::success($updatedPatient, 'Patient updated successfully');
        } else {
            Response::error('Failed to update patient. NIK may already exist.');
        }
    }

    /**
     * Delete patient
     * DELETE /api/patients/{id}
     */
    public function delete($id)
    {
        AuthMiddleware::requireAdmin();

        $patient = $this->patientModel->getById($id);

        if (!$patient) {
            Response::notFound('Patient not found');
        }

        $result = $this->patientModel->delete($id);

        if ($result) {
            Response::success(null, 'Patient deleted successfully');
        } else {
            Response::error('Failed to delete patient');
        }
    }
}
