<?php
$host = "localhost";
$dbname = "school_db";
$username = "root";
$password = "";
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Database connection successful";
} catch (PDOException $e) {
    echo "Database connection failed: " . $e->getMessage();
}
?>
