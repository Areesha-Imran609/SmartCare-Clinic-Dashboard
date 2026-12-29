```php
<?php

require_once 'Patient.php';

$patient = new Patient();

$error = "";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Invalid patient ID.");
}

$record = $patient->getById($id);

if (!$record) {
    die("Patient not found.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    try {

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'date_of_birth' => $_POST['date_of_birth'] ?? '',
            'phone' => trim($_POST['phone'] ?? ''),
            'gender' => $_POST['gender'] ?? '',
            'status' => $_POST['status'] ?? ''
        ];

        if (
            empty($data['name']) ||
            empty($data['date_of_birth']) ||
            empty($data['phone']) ||
            empty($data['gender']) ||
            empty($data['status'])
        ) {
            throw new Exception("Please fill all fields.");
        }

        $patient->update($id, $data);

        header("Location: index.php?updated=1");
        exit;

    } catch (Exception $e) {

        $error = $e->getMessage();

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Patient - SmartCare</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        input, select {
            width: 100%;
            padding: 11px;
            margin: 8px 0 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            background: #247ba0;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 5px;
            cursor: pointer;
        }

        .error {
            color: red;
        }

        a {
            color: #247ba0;
            text-decoration: none;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>Edit Patient</h1>

    <?php if ($error): ?>
        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Patient Name</label>

        <input
            type="text"
            name="name"
            value="<?= htmlspecialchars($record['name']) ?>"
            required
        >

        <label>Date of Birth</label>

        <input
            type="date"
            name="date_of_birth"
            value="<?= htmlspecialchars($record['date_of_birth']) ?>"
            required
        >

        <label>Phone Number</label>

        <input
            type="text"
            name="phone"
            value="<?= htmlspecialchars($record['phone']) ?>"
            required
        >

        <label>Gender</label>

        <select name="gender" required>

            <option value="Male" <?= $record['gender'] === 'Male' ? 'selected' : '' ?>>
                Male
            </option>

            <option value="Female" <?= $record['gender'] === 'Female' ? 'selected' : '' ?>>
                Female
            </option>

            <option value="Other" <?= $record['gender'] === 'Other' ? 'selected' : '' ?>>
                Other
            </option>

        </select>

        <label>Status</label>

        <select name="status" required>

            <option value="Active" <?= $record['status'] === 'Active' ? 'selected' : '' ?>>
                Active
            </option>

            <option value="Inactive" <?= $record['status'] === 'Inactive' ? 'selected' : '' ?>>
                Inactive
            </option>

        </select>

        <button type="submit">Update Patient</button>

    </form>

    <br>

    <a href="index.php">← Back to Patient Records</a>

</div>

</body>
</html>
```