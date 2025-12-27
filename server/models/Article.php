<?php
class Article
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Get all articles with author info
     */
    public function getAll($page = 1, $limit = 10)
    {
        $offset = ($page - 1) * $limit;

        $stmt = $this->pdo->prepare(
            "SELECT a.*, u.name as author_name 
             FROM articles a 
             LEFT JOIN users u ON a.author_id = u.id 
             ORDER BY a.created_at DESC 
             LIMIT :limit OFFSET :offset"
        );
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();
        $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Get total count
        $countStmt = $this->pdo->query("SELECT COUNT(*) FROM articles");
        $total = $countStmt->fetchColumn();

        return [
            'data' => $articles,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $limit,
                'total' => $total,
                'total_pages' => ceil($total / $limit)
            ]
        ];
    }

    /**
     * Get article by ID
     */
    public function getById($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT a.*, u.name as author_name 
             FROM articles a 
             LEFT JOIN users u ON a.author_id = u.id 
             WHERE a.id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Create new article
     */
    public function create($data)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO articles (title, content, image, author_id) VALUES (?, ?, ?, ?)"
        );

        $result = $stmt->execute([
            $data['title'],
            $data['content'],
            $data['image'] ?? null,
            $data['author_id']
        ]);

        if ($result) {
            return $this->getById($this->pdo->lastInsertId());
        }

        return false;
    }

    /**
     * Update article
     */
    public function update($id, $data)
    {
        $fields = [];
        $values = [];

        if (isset($data['title'])) {
            $fields[] = "title = ?";
            $values[] = $data['title'];
        }

        if (isset($data['content'])) {
            $fields[] = "content = ?";
            $values[] = $data['content'];
        }

        if (isset($data['image'])) {
            $fields[] = "image = ?";
            $values[] = $data['image'];
        }

        if (empty($fields)) {
            return false;
        }

        $values[] = $id;
        $sql = "UPDATE articles SET " . implode(', ', $fields) . " WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($values);
    }

    /**
     * Delete article
     */
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM articles WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Search articles by title or content
     */
    public function search($query, $page = 1, $limit = 10)
    {
        $offset = ($page - 1) * $limit;

        $stmt = $this->pdo->prepare(
            "SELECT a.*, u.name as author_name 
             FROM articles a 
             LEFT JOIN users u ON a.author_id = u.id 
             WHERE a.title LIKE ? OR a.content LIKE ? 
             ORDER BY a.created_at DESC 
             LIMIT :limit OFFSET :offset"
        );
        $searchTerm = "%$query%";
        $stmt->bindValue(1, $searchTerm);
        $stmt->bindValue(2, $searchTerm);
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();
        $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Get total count
        $countStmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM articles WHERE title LIKE ? OR content LIKE ?"
        );
        $countStmt->execute([$searchTerm, $searchTerm]);
        $total = $countStmt->fetchColumn();

        return [
            'data' => $articles,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $limit,
                'total' => $total,
                'total_pages' => ceil($total / $limit)
            ]
        ];
    }

    /**
     * Get article count
     */
    public function count()
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM articles");
        return $stmt->fetchColumn();
    }

    /**
     * Get recent articles
     */
    public function getRecent($limit = 5)
    {
        $stmt = $this->pdo->prepare(
            "SELECT a.*, u.name as author_name 
             FROM articles a 
             LEFT JOIN users u ON a.author_id = u.id 
             ORDER BY a.created_at DESC 
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
