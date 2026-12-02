<?php
require_once 'auth.php';
requireAuth();

include 'db.php';

// Check request method and CSRF token
if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
    !validateCsrfToken($_POST['csrf_token'] ?? null)) {
    exit("Invalid request.");
}

// Read values from the form
$university_id = filter_var(
    $_POST['university_id'] ?? '',
    FILTER_VALIDATE_INT
);

$university_name = trim($_POST['university_name'] ?? '');
$university_description = trim($_POST['university_description'] ?? '');
$established_date = $_POST['established_date'] ?? '';

$rating = filter_var(
    $_POST['rating'] ?? '',
    FILTER_VALIDATE_INT
);

// Validate inputs
if ($university_id === false || $university_id < 1 ||
    $university_name === '' ||
    strlen($university_name) > 150 ||
    $university_description === '' ||
    strlen($university_description) > 5000 ||
    $rating === false || $rating < 1 || $rating > 10) {
    exit("Invalid university information.");
}

// Validate date
$date = DateTime::createFromFormat('!Y-m-d', $established_date);

if (!$date ||
    $date->format('Y-m-d') !== $established_date ||
    $established_date > date('Y-m-d')) {
    exit("Invalid established date.");
}

// Update query
$sql = "UPDATE university
        SET university_name = ?,
            university_description = ?,
            rating = ?,
            established_date = ?
        WHERE university_id = ?";

$stmt = $mysqli->prepare($sql);

$stmt->bind_param(
    "ssisi",
    $university_name,
    $university_description,
    $rating,
    $established_date,
    $university_id
);

$stmt->execute();
$stmt->close();

// Redirect back to list
header("Location: list-university.php");
exit;
?>