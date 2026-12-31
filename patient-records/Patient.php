<?php

require_once 'Database.php';

class Patient
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    // Validate patient data
    private function validateData($data)
    {
        $name = trim($data['name'] ?? '');
        $dob = $data['date_of_birth'] ?? '';
        $phone = trim($data['phone'] ?? '');
        $gender = $data['gender'] ?? '';
        $status = $data['status'] ?? '';

        if ($name === '' || strlen($name) > 100) {
            throw new Exception("Please enter a valid patient name.");
        }

        $date = DateTime::createFromFormat('!Y-m-d', $dob);

        if (!$date || $date->format('Y-m-d') !== $dob) {
            throw new Exception("Please enter a valid date of birth.");
        }

        if ($dob > date('Y-m-d')) {
            throw new Exception("Date of birth cannot be in the future.");
        }

        if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
            throw new Exception("Please enter a valid phone number.");
        }

        if (!in_array($gender, ['Male', 'Female', 'Other'], true)) {
            throw new Exception("Please select a valid gender.");
        }

        if (!in_array($status, ['Active', 'Inactive'], true)) {
            throw new Exception("Please select a valid status.");
        }
    }

    // Get patients with search and status filter
public function getAll($search = '', $status = '', $limit = 100)
{
    $sql = "SELECT * FROM patients WHERE 1=1";
    $params = [];

    // Search patients by name
    if (!empty($search)) {
        $sql .= " AND name LIKE :search";
        $params[':search'] = '%' . trim($search) . '%';
    }

    // Filter patients by status
    if (!empty($status)) {

        if (!in_array($status, ['Active', 'Inactive'], true)) {
            throw new Exception("Invalid patient status.");
        }

        $sql .= " AND status = :status";
        $params[':status'] = $status;
    }

    // Order records by latest ID
    $sql .= " ORDER BY id DESC";

    // Limit database results
    $limit = max(1, min(100, (int)$limit));

    $sql .= " LIMIT :limit";

    $stmt = $this->db->prepare($sql);

    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value, PDO::PARAM_STR);
    }

    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    // Get patient by ID
    public function getById($id)
    {
        $sql = "SELECT * FROM patients WHERE id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Add new patient
    public function create($data)
    {
        $this->validateData($data);

        $sql = "INSERT INTO patients
                (name, date_of_birth, phone, gender, status)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            trim($data['name']),
            $data['date_of_birth'],
            trim($data['phone']),
            $data['gender'],
            $data['status']
        ]);
    }

    // Update patient
    public function update($id, $data)
    {
        if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
            throw new Exception("Invalid patient ID.");
        }

        $this->validateData($data);

        $sql = "UPDATE patients
                SET name = ?, date_of_birth = ?, phone = ?,
                    gender = ?, status = ?
                WHERE id = ?";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            trim($data['name']),
            $data['date_of_birth'],
            trim($data['phone']),
            $data['gender'],
            $data['status'],
            $id
        ]);
    }

    // Delete patient
    public function delete($id)
    {
        $sql = "DELETE FROM patients WHERE id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->rowCount() > 0;
    }
}