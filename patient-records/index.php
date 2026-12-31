<?php

require_once 'Patient.php';

$patient = null;
$patients = [];
$message = "";
$error = "";

// Database connection
try {
    $patient = new Patient();

} catch (Throwable $e) {

    error_log($e->getMessage());

    $error = "Unable to connect to the database. Please try again later.";
}

// Add new patient
if ($patient && $_SERVER["REQUEST_METHOD"] === "POST") {

    try {

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'date_of_birth' => $_POST['date_of_birth'] ?? '',
            'phone' => trim($_POST['phone'] ?? ''),
            'gender' => $_POST['gender'] ?? '',
            'status' => $_POST['status'] ?? ''
        ];

        $patient->create($data);

        header("Location: index.php?success=1");
        exit;

    } catch (PDOException $e) {

        error_log($e->getMessage());

        $error = "Unable to save patient information. Please try again.";

    } catch (Exception $e) {

        $error = $e->getMessage();

    }
}

// Success messages
if (isset($_GET['success'])) {
    $message = "Patient added successfully!";
}

if (isset($_GET['updated'])) {
    $message = "Patient updated successfully!";
}

if (isset($_GET['deleted'])) {
    $message = "Patient deleted successfully!";
}

// Search and status filter
$search = trim($_GET['search'] ?? '');
$status = $_GET['status'] ?? '';

if ($patient) {

    try {

        $patients = $patient->getAll($search, $status, 100);

    } catch (PDOException $e) {

        error_log($e->getMessage());

        $error = "Unable to load patient records. Please try again later.";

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

    <title>SmartCare - Patient Records</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        h1 {
            color: #243b53;
        }

        .form-box, .table-box {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        input, select {
            width: 100%;
            padding: 11px;
            margin: 8px 0 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button, .add-btn {
            background: #247ba0;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        button:hover, .add-btn:hover {
            background: #185b78;
        }

        .delete-btn {
            background: #dc3545;
        }

        .delete-btn:hover {
            background: #b02a37;
        }

        .view-btn {
            background: #247ba0;
            color: white;
            padding: 7px 12px;
            border-radius: 5px;
            text-decoration: none;
        }

        .edit-btn {
            color: #247ba0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #eaf2f8;
        }

        .success {
            color: green;
            margin-bottom: 15px;
        }

        .error {
            color: red;
            margin-bottom: 15px;
        }

        .actions {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        .actions form {
            margin: 0;
        }

        .search-form {
            display: grid;
            grid-template-columns: 2fr 1fr auto auto;
            gap: 10px;
            align-items: center;
            margin-bottom: 20px;
        }

        .search-form input,
        .search-form select {
            margin: 0;
        }

        .reset-btn {
            background: #6c757d;
        }

        .reset-btn:hover {
            background: #565e64;
        }

        @media(max-width: 600px) {

            body {
                padding: 12px;
            }

            .form-box, .table-box {
                padding: 15px;
            }

            .table-box {
                overflow-x: auto;
            }

            table {
                min-width: 850px;
            }

            .search-form {
                grid-template-columns: 1fr;
            }

            .search-form button,
            .search-form a {
                text-align: center;
            }

        }

    </style>

</head>

<body>

<div class="container">

    <h1>SmartCare Patient Records</h1>

    <p>Manage clinic patient information.</p>

    <?php if ($message): ?>

        <p class="success">
            <?= htmlspecialchars($message) ?>
        </p>

    <?php endif; ?>

    <?php if ($error): ?>

        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>

    <?php endif; ?>


    <!-- Add Patient Section -->

    <div class="form-box" id="add-patient">

        <h2>Add New Patient</h2>

        <form method="POST">

            <label>Patient Name</label>

            <input type="text"
                   name="name"
                   maxlength="100"
                   required>

            <label>Date of Birth</label>

            <input type="date"
                   name="date_of_birth"
                   required>

            <label>Phone Number</label>

            <input type="text"
                   name="phone"
                   required>

            <label>Gender</label>

            <select name="gender" required>

                <option value="">Select Gender</option>

                <option value="Male">Male</option>

                <option value="Female">Female</option>

                <option value="Other">Other</option>

            </select>

            <label>Status</label>

            <select name="status" required>

                <option value="">Select Status</option>

                <option value="Active">Active</option>

                <option value="Inactive">Inactive</option>

            </select>

            <button type="submit">Add Patient</button>

        </form>

    </div>


    <!-- Patient Records Section -->

    <div class="table-box">

        <h2>All Patients</h2>

        <a href="#add-patient" class="add-btn">
            + Add Patient
        </a>

        <br><br>


        <!-- Search and Filter Form -->

        <form method="GET" class="search-form">

            <input
                type="text"
                name="search"
                placeholder="Search patient by name..."
                value="<?= htmlspecialchars($search) ?>"
            >

            <select name="status">

                <option value="">All Statuses</option>

                <option value="Active"
                    <?= $status === 'Active' ? 'selected' : '' ?>>
                    Active
                </option>

                <option value="Inactive"
                    <?= $status === 'Inactive' ? 'selected' : '' ?>>
                    Inactive
                </option>

            </select>

            <button type="submit">
                Search
            </button>

            <a href="index.php" class="add-btn reset-btn">
                Reset
            </a>

        </form>


        <!-- Patient Table -->

        <table>

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Name</th>

                    <th>Date of Birth</th>

                    <th>Phone</th>

                    <th>Gender</th>

                    <th>Status</th>

                    <th>Actions</th>

                </tr>

            </thead>

            <tbody>

                <?php if (!empty($patients)): ?>

                    <?php foreach ($patients as $p): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars((string)$p['id']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($p['name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($p['date_of_birth']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($p['phone']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($p['gender']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($p['status']) ?>
                            </td>

                            <td>

                                <div class="actions">

                                    <a class="view-btn"
                                       href="view.php?id=<?= (int)$p['id'] ?>">
                                        View
                                    </a>

                                    <a class="edit-btn"
                                       href="edit.php?id=<?= (int)$p['id'] ?>">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="delete.php"
                                          onsubmit="return confirm('Are you sure you want to delete this patient?');">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= (int)$p['id'] ?>">

                                        <button type="submit"
                                                class="delete-btn">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="7">
                            No patient records found.
                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

</body>

</html>