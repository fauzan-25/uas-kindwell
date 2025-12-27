<?php
/**
 * Article Controller
 * Handle article management CRUD operations
 */
class ArticleController
{
    private $articleModel;

    public function __construct($pdo)
    {
        $this->articleModel = new Article($pdo);
    }

    /**
     * Get all articles
     * GET /api/articles
     */
    public function index()
    {
        // Articles can be viewed by anyone (authenticated or not)
        $user = AuthMiddleware::optional();

        $params = Router::getQueryParams();
        $page = isset($params['page']) ? (int) $params['page'] : 1;
        $limit = isset($params['limit']) ? (int) $params['limit'] : 10;
        $search = isset($params['search']) ? $params['search'] : null;

        if ($search) {
            $result = $this->articleModel->search($search, $page, $limit);
        } else {
            $result = $this->articleModel->getAll($page, $limit);
        }

        Response::success($result, 'Articles retrieved successfully');
    }

    /**
     * Get article by ID
     * GET /api/articles/{id}
     */
    public function show($id)
    {
        // Articles can be viewed by anyone
        $user = AuthMiddleware::optional();

        $article = $this->articleModel->getById($id);

        if ($article) {
            Response::success($article, 'Article retrieved successfully');
        } else {
            Response::notFound('Article not found');
        }
    }

    /**
     * Create new article
     * POST /api/articles
     */
    public function store()
    {
        AuthMiddleware::requireAdmin();

        $data = Router::getJsonInput();

        ValidationMiddleware::validate($data, [
            'title' => ['required'],
            'content' => ['required']
        ]);

        // Set author_id from authenticated user
        // Ensure we use the logged-in user's ID
        $user = AuthMiddleware::authenticate();
        $data['author_id'] = $user['id'];

        // Handle empty image
        if (empty($data['image'])) {
            $data['image'] = null;
        }

        $article = $this->articleModel->create($data);

        if ($article) {
            Response::created($article, 'Article created successfully');
        } else {
            Response::error('Failed to create article');
        }
    }

    /**
     * Update article
     * PUT /api/articles/{id}
     */
    public function update($id)
    {
        AuthMiddleware::requireAdmin();

        $article = $this->articleModel->getById($id);

        if (!$article) {
            Response::notFound('Article not found');
        }

        $data = Router::getJsonInput();

        // Validate input
        $rules = [];

        if (isset($data['title'])) {
            $rules['title'] = ['required'];
        }

        if (isset($data['content'])) {
            $rules['content'] = ['required'];
        }

        if (!empty($rules)) {
            ValidationMiddleware::validate($data, $rules);
        }

        $result = $this->articleModel->update($id, $data);

        if ($result) {
            $updatedArticle = $this->articleModel->getById($id);
            Response::success($updatedArticle, 'Article updated successfully');
        } else {
            Response::error('Failed to update article');
        }
    }

    /**
     * Delete article
     * DELETE /api/articles/{id}
     */
    public function delete($id)
    {
        AuthMiddleware::requireAdmin();
        error_log("Trying to delete article ID: " . $id);

        $article = $this->articleModel->getById($id);

        if (!$article) {
            Response::notFound('Article not found');
        }

        $result = $this->articleModel->delete($id);

        if ($result) {
            Response::success(null, 'Article deleted successfully');
        } else {
            Response::error('Failed to delete article');
        }
    }
}
