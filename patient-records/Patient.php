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

    // Get all patients
    public function getAll()
    {
        $sql = "SELECT * FROM patients ORDER BY id DESC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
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
        $sql = "INSERT INTO patients 
                (name, date_of_birth, phone, gender, status)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $data['name'],
            $data['date_of_birth'],
            $data['phone'],
            $data['gender'],
            $data['status']
        ]);
    }

    // Update patient
    public function update($id, $data)
    {
        $sql = "UPDATE patients 
                SET name = ?, date_of_birth = ?, phone = ?, 
                    gender = ?, status = ?
                WHERE id = ?";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $data['name'],
            $data['date_of_birth'],
            $data['phone'],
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

        return $stmt->execute([$id]);
    }
}