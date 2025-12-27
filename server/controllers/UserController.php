<?php
/**
 * User Controller
 * Handle user management CRUD operations
 */
class UserController
{
    private $userModel;

    public function __construct($pdo)
    {
        $this->userModel = new User($pdo);
    }

    /**
     * Get all users
     * GET /api/users
     */
    public function index()
    {
        AuthMiddleware::requireAdmin();

        $params = Router::getQueryParams();
        $page = isset($params['page']) ? (int) $params['page'] : 1;
        $limit = isset($params['limit']) ? (int) $params['limit'] : 10;

        $result = $this->userModel->getAll($page, $limit);

        Response::success($result, 'Users retrieved successfully');
    }

    /**
     * Get user by ID
     * GET /api/users/{id}
     */
    public function show($id)
    {
        $currentUser = AuthMiddleware::authenticate();

        // Users can only view their own profile unless they're admin
        if ($currentUser['role'] !== 'bidan' && $currentUser['id'] != $id) {
            Response::forbidden('You can only view your own profile');
        }

        $user = $this->userModel->getById($id);

        if ($user) {
            Response::success($user, 'User retrieved successfully');
        } else {
            Response::notFound('User not found');
        }
    }

    /**
     * Update user
     * PUT /api/users/{id}
     */
    public function update($id)
    {
        $currentUser = AuthMiddleware::authenticate();

        // Users can only update their own profile unless they're admin
        if ($currentUser['role'] !== 'bidan' && $currentUser['id'] != $id) {
            Response::forbidden('You can only update your own profile');
        }

        $data = Router::getJsonInput();

        // Validate input
        $rules = [];

        if (isset($data['name'])) {
            $rules['name'] = ['min:3'];
        }

        if (isset($data['email'])) {
            $rules['email'] = ['email'];
        }

        if (isset($data['password'])) {
            $rules['password'] = ['min:6'];
        }

        if (isset($data['role']) && $currentUser['role'] !== 'bidan') {
            Response::forbidden('Only admin can change user roles');
        }

        if (!empty($rules)) {
            ValidationMiddleware::validate($data, $rules);
        }

        $result = $this->userModel->update($id, $data);

        if ($result) {
            $updatedUser = $this->userModel->getById($id);
            Response::success($updatedUser, 'User updated successfully');
        } else {
            Response::error('Failed to update user. Email may already exist.');
        }
    }

    /**
     * Delete user
     * DELETE /api/users/{id}
     */
    public function delete($id)
    {
        AuthMiddleware::requireAdmin();

        $user = $this->userModel->getById($id);

        if (!$user) {
            Response::notFound('User not found');
        }

        $result = $this->userModel->delete($id);

        if ($result) {
            Response::success(null, 'User deleted successfully');
        } else {
            Response::error('Failed to delete user');
        }
    }
}
