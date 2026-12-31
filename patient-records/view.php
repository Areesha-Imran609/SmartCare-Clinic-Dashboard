<?php

require_once 'Patient.php';

$error = "";
$patientData = null;

try {

    $patient = new Patient();

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id <= 0) {
        throw new Exception("Invalid patient ID.");
    }

    $patientData = $patient->getById($id);

    if (!$patientData) {
        throw new Exception("Patient record not found.");
    }

} catch (Throwable $e) {

    error_log($e->getMessage());

    $error = "Unable to load patient details. Please try again.";

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SmartCare - Patient Details</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        h1 {
            color: #243b53;
        }

        .detail {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        .label {
            font-weight: bold;
            color: #52606d;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            margin-right: 10px;
            padding: 10px 18px;
            background: #247ba0;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .error {
            color: red;
        }

        @media(max-width: 600px) {
            body {
                padding: 12px;
            }

            .container {
                padding: 18px;
            }
        }

    </style>

</head>

<body>

<div class="container">

    <h1>Patient Details</h1>

    <?php if ($error): ?>

        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>

    <?php else: ?>

        <div class="detail">
            <span class="label">Patient ID:</span>
            <?= htmlspecialchars((string)$patientData['id']) ?>
        </div>

        <div class="detail">
            <span class="label">Name:</span>
            <?= htmlspecialchars($patientData['name']) ?>
        </div>

        <div class="detail">
            <span class="label">Date of Birth:</span>
            <?= htmlspecialchars($patientData['date_of_birth']) ?>
        </div>

        <div class="detail">
            <span class="label">Phone:</span>
            <?= htmlspecialchars($patientData['phone']) ?>
        </div>

        <div class="detail">
            <span class="label">Gender:</span>
            <?= htmlspecialchars($patientData['gender']) ?>
        </div>

        <div class="detail">
            <span class="label">Status:</span>
            <?= htmlspecialchars($patientData['status']) ?>
        </div>

        <a href="edit.php?id=<?= (int)$patientData['id'] ?>">
            Edit Patient
        </a>

    <?php endif; ?>

    <a href="index.php">Back to Patients</a>

</div>

</body>
</html>