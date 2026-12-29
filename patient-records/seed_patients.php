<?php

require_once 'Database.php';

try {

    $database = new Database();
    $db = $database->connect();

    // Check existing patients
    $count = $db->query("SELECT COUNT(*) FROM patients")->fetchColumn();

    if ($count >= 40) {
        die("Database already contains 40 or more patients.");
    }

    // Sample patient names
    $maleNames = [
        "Ali", "Ahmed", "Usman", "Hamza", "Hassan",
        "Bilal", "Umar", "Zain", "Ahsan", "Danish"
    ];

    $femaleNames = [
        "Ayesha", "Fatima", "Zainab", "Hira", "Sana",
        "Mariam", "Noor", "Iqra", "Laiba", "Amna"
    ];

    $lastNames = [
        "Khan", "Ahmed", "Malik", "Ali", "Raza",
        "Sheikh", "Butt", "Imran", "Hussain", "Akram"
    ];

    $sql = "INSERT INTO patients
            (name, date_of_birth, phone, gender, status)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $db->prepare($sql);

    // Generate patients until total reaches 40
    for ($i = $count; $i < 40; $i++) {

        $gender = random_int(0, 1) === 0 ? "Male" : "Female";

        if ($gender === "Male") {
            $firstName = $maleNames[array_rand($maleNames)];
        } else {
            $firstName = $femaleNames[array_rand($femaleNames)];
        }

        $lastName = $lastNames[array_rand($lastNames)];

        $name = $firstName . " " . $lastName;

        // Generate a random date of birth
        $startDate = strtotime("1950-01-01");
        $endDate = strtotime("2008-12-31");

        $dob = date(
            "Y-m-d",
            random_int($startDate, $endDate)
        );

        // Generate fictional phone number
        $phone = "0300" . random_int(1000000, 9999999);

        $status = random_int(0, 1) === 0 ? "Active" : "Inactive";

        $stmt->execute([
            $name,
            $dob,
            $phone,
            $gender,
            $status
        ]);
    }

    echo "Sample patients generated successfully!";

} catch (Exception $e) {

    echo "Error: " . $e->getMessage();

}