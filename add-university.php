<?php
require_once 'auth.php';
requireAuth();

require_once 'db.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: add-university-form.php");
    exit;
}

// Validate CSRF token
if (!validateCsrfToken($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit("Invalid security token.");
}

// Validate text input types
foreach (['UniversityName', 'UniversityDescription',
          'DateEstablished'] as $field) {
    if (!isset($_POST[$field]) || !is_string($_POST[$field])) {
        exit("Invalid input.");
    }
}

// Read and filter inputs
$name = trim($_POST['UniversityName']);
$description = trim($_POST['UniversityDescription']);
$date = trim($_POST['DateEstablished']);

$rating = filter_var(
    $_POST['UniversityRating'] ?? '',
    FILTER_VALIDATE_INT
);

// Validate university name
if ($name === '' || mb_strlen($name) > 150) {
    exit("Please enter a valid university name.");
}

// Validate description
if ($description === '' || mb_strlen($description) > 5000) {
    exit("Please enter a valid description.");
}

// Validate rating
if ($rating === false || $rating < 1 || $rating > 10) {
    exit("Rating must be between 1 and 10.");
}

// Validate established date
$validDate = DateTime::createFromFormat('!Y-m-d', $date);

if (!$validDate ||
    $validDate->format('Y-m-d') !== $date ||
    $date > date('Y-m-d')) {
    exit("Please enter a valid established date.");
}

// Prepared statement prevents SQL injection
$sql = "INSERT INTO university
        (university_name, university_description,
         established_date, rating)
        VALUES (?, ?, ?, ?)";

$stmt = $mysqli->prepare($sql);

$stmt->bind_param(
    "sssi",
    $name,
    $description,
    $date,
    $rating
);

// Insert record
if ($stmt->execute()) {
    $stmt->close();

    header("Location: list-university.php");
    exit;
}

http_response_code(500);
exit("Unable to add university.");