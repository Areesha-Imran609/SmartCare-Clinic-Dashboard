<?php

require_once 'Patient.php';

$patient = new Patient();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request.");
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Invalid patient ID.");
}

try {

    $record = $patient->getById($id);

    if (!$record) {
        die("Patient not found.");
    }

    if (!$patient->delete($id)) {
        die("Patient could not be deleted.");
    }

    header("Location: index.php?deleted=1");
    exit;

} catch (Exception $e) {

    error_log($e->getMessage());
    die("Unable to delete patient.");

}