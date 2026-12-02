<?php
require_once 'auth.php';
requireAuth();

// Check request method and CSRF token
if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
    !validateCsrfToken($_POST['csrf_token'] ?? null)) {
    exit("Invalid request.");
}

// Read university ID
$university_id = filter_var(
    $_POST['id'] ?? '',
    FILTER_VALIDATE_INT
);

if ($university_id === false || $university_id < 1) {
    exit("Invalid university ID.");
}

// Connect to database
include("db.php");

// Define SQL query
$sql = "DELETE FROM university WHERE university_id = ?";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $university_id);

// Run SQL statement
if (!$stmt->execute()) {
    exit("Unable to delete university.");
}

$stmt->close();

// Redirect to list
header("Location: list-university.php");
exit;
?>