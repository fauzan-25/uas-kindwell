<?php
class Patient
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Get all patients with pagination
     */
    public function getAll($page = 1, $limit = 10)
    {
        $offset = ($page - 1) * $limit;

        $stmt = $this->pdo->prepare("SELECT * FROM patients ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();
        $patients = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Get total count
        $countStmt = $this->pdo->query("SELECT COUNT(*) FROM patients");
        $total = $countStmt->fetchColumn();

        return [
            'data' => $patients,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $limit,
                'total' => $total,
                'total_pages' => ceil($total / $limit)
            ]
        ];
    }

    /**
     * Get patient by ID
     */
    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM patients WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Create new patient
     */
    public function create($data)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO patients (name, nik, age, address, phone) VALUES (?, ?, ?, ?, ?)"
        );

        $result = $stmt->execute([
            $data['name'],
            $data['nik'],
            $data['age'],
            $data['address'] ?? null,
            $data['phone'] ?? null
        ]);

        if ($result) {
            return $this->getById($this->pdo->lastInsertId());
        }

        return false;
    }

    /**
     * Update patient
     */
    public function update($id, $data)
    {
        $fields = [];
        $values = [];

        if (isset($data['name'])) {
            $fields[] = "name = ?";
            $values[] = $data['name'];
        }

        if (isset($data['nik'])) {
            // Check if NIK already exists for another patient
            $check = $this->pdo->prepare("SELECT id FROM patients WHERE nik = ? AND id != ?");
            $check->execute([$data['nik'], $id]);

            if ($check->rowCount() > 0) {
                return false;
            }

            $fields[] = "nik = ?";
            $values[] = $data['nik'];
        }

        if (isset($data['age'])) {
            $fields[] = "age = ?";
            $values[] = $data['age'];
        }

        if (isset($data['address'])) {
            $fields[] = "address = ?";
            $values[] = $data['address'];
        }

        if (isset($data['phone'])) {
            $fields[] = "phone = ?";
            $values[] = $data['phone'];
        }

        if (empty($fields)) {
            return false;
        }

        $values[] = $id;
        $sql = "UPDATE patients SET " . implode(', ', $fields) . " WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($values);
    }

    /**
     * Delete patient
     */
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM patients WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Search patients by name or NIK
     */
    public function search($query, $page = 1, $limit = 10)
    {
        $offset = ($page - 1) * $limit;

        $stmt = $this->pdo->prepare(
            "SELECT * FROM patients WHERE name LIKE ? OR nik LIKE ? ORDER BY created_at DESC LIMIT :limit OFFSET :offset"
        );
        $searchTerm = "%$query%";
        $stmt->bindValue(1, $searchTerm);
        $stmt->bindValue(2, $searchTerm);
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();
        $patients = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Get total count
        $countStmt = $this->pdo->prepare("SELECT COUNT(*) FROM patients WHERE name LIKE ? OR nik LIKE ?");
        $countStmt->execute([$searchTerm, $searchTerm]);
        $total = $countStmt->fetchColumn();

        return [
            'data' => $patients,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $limit,
                'total' => $total,
                'total_pages' => ceil($total / $limit)
            ]
        ];
    }

    /**
     * Get patient count
     */
    public function count()
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM patients");
        return $stmt->fetchColumn();
    }
}
