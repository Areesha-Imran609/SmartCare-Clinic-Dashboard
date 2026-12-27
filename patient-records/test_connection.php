<?php

require_once 'Database.php';

try {
    $database = new Database();

    $connection = $database->connect();

    echo "Database connected successfully!";

} catch (Exception $e) {

    echo "Connection Error: " . $e->getMessage();
}

?>