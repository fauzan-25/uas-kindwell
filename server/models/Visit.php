<?php
class Visit
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Get all visits with patient info
     */
    public function getAll($page = 1, $limit = 10)
    {
        $offset = ($page - 1) * $limit;

        $stmt = $this->pdo->prepare(
            "SELECT v.*, p.name as patient_name, p.nik as patient_nik 
             FROM visits v 
             LEFT JOIN patients p ON v.patient_id = p.id 
             ORDER BY v.visit_date DESC, v.created_at DESC 
             LIMIT :limit OFFSET :offset"
        );
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();
        $visits = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Get total count
        $countStmt = $this->pdo->query("SELECT COUNT(*) FROM visits");
        $total = $countStmt->fetchColumn();

        return [
            'data' => $visits,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $limit,
                'total' => $total,
                'total_pages' => ceil($total / $limit)
            ]
        ];
    }

    /**
     * Get visit by ID
     */
    public function getById($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT v.*, p.name as patient_name, p.nik as patient_nik 
             FROM visits v 
             LEFT JOIN patients p ON v.patient_id = p.id 
             WHERE v.id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get visits by patient ID
     */
    public function getByPatientId($patientId, $page = 1, $limit = 10)
    {
        $offset = ($page - 1) * $limit;

        $stmt = $this->pdo->prepare(
            "SELECT v.*, p.name as patient_name, p.nik as patient_nik 
             FROM visits v 
             LEFT JOIN patients p ON v.patient_id = p.id 
             WHERE v.patient_id = :patient_id 
             ORDER BY v.visit_date DESC 
             LIMIT :limit OFFSET :offset"
        );
        $stmt->bindValue(':patient_id', $patientId);
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();
        $visits = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Get total count
        $countStmt = $this->pdo->prepare("SELECT COUNT(*) FROM visits WHERE patient_id = ?");
        $countStmt->execute([$patientId]);
        $total = $countStmt->fetchColumn();

        return [
            'data' => $visits,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $limit,
                'total' => $total,
                'total_pages' => ceil($total / $limit)
            ]
        ];
    }

    /**
     * Create new visit
     */
    public function create($data)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO visits (patient_id, visit_date, weight, blood_pressure, notes) 
             VALUES (?, ?, ?, ?, ?)"
        );

        $result = $stmt->execute([
            $data['patient_id'],
            $data['visit_date'],
            $data['weight'] ?? null,
            $data['blood_pressure'] ?? null,
            $data['notes'] ?? null
        ]);

        if ($result) {
            return $this->getById($this->pdo->lastInsertId());
        }

        return false;
    }

    /**
     * Update visit
     */
    public function update($id, $data)
    {
        $fields = [];
        $values = [];

        if (isset($data['patient_id'])) {
            $fields[] = "patient_id = ?";
            $values[] = $data['patient_id'];
        }

        if (isset($data['visit_date'])) {
            $fields[] = "visit_date = ?";
            $values[] = $data['visit_date'];
        }

        if (isset($data['weight'])) {
            $fields[] = "weight = ?";
            $values[] = $data['weight'];
        }

        if (isset($data['blood_pressure'])) {
            $fields[] = "blood_pressure = ?";
            $values[] = $data['blood_pressure'];
        }

        if (isset($data['notes'])) {
            $fields[] = "notes = ?";
            $values[] = $data['notes'];
        }

        if (empty($fields)) {
            return false;
        }

        $values[] = $id;
        $sql = "UPDATE visits SET " . implode(', ', $fields) . " WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($values);
    }

    /**
     * Delete visit
     */
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM visits WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Get visit count
     */
    public function count()
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM visits");
        return $stmt->fetchColumn();
    }

    /**
     * Get recent visits
     */
    public function getRecent($limit = 5)
    {
        $stmt = $this->pdo->prepare(
            "SELECT v.*, p.name as patient_name, p.nik as patient_nik 
             FROM visits v 
             LEFT JOIN patients p ON v.patient_id = p.id 
             ORDER BY v.created_at DESC 
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
