<?php

require_once 'Patient.php';

$patient = new Patient();

try {

    // 1. CREATE
    $patientData = [
        'name' => 'Test Patient',
        'date_of_birth' => '2000-05-15',
        'phone' => '03001234567',
        'gender' => 'Female',
        'status' => 'Active'
    ];

    $patient->create($patientData);

    echo "<h3>Patient created successfully!</h3>";

    // 2. READ
    $patients = $patient->getAll();

    echo "<h3>Patient Records:</h3>";

    foreach ($patients as $record) {
        if ($record['name'] === 'Test Patient') {
            $id = $record['id'];

            echo "Patient ID: " . $id . "<br>";
            echo "Name: " . htmlspecialchars($record['name']) . "<br>";

            // 3. UPDATE
            $patientData['name'] = 'Updated Test Patient';

            $patient->update($id, $patientData);

            echo "<h3>Patient updated successfully!</h3>";

            // 4. DELETE
            $patient->delete($id);

            echo "<h3>Patient deleted successfully!</h3>";

            break;
        }
    }

} catch (Exception $e) {

    echo "Error: " . htmlspecialchars($e->getMessage());

}