<?php

require_once 'auth.php';

// Return JSON response
header("Content-Type: application/json; charset=UTF-8");

// Check login session
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(["error" => "Login required"]);
    exit;
}

// Connect to database
include("db.php");

// Read search value
$keywords = $_GET['search'] ?? '';

if (!is_string($keywords) || strlen($keywords) > 150) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid search"]);
    exit;
}

$keywords = trim($keywords);

// Define SQL query
$sql = "SELECT * FROM university";

$params = [];
$types = "";

// Search all university fields
if ($keywords !== '') {

    $words = preg_split('/\s+/', $keywords);
    $conditions = [];

    foreach ($words as $word) {

        $conditions[] = "(
            university_name LIKE ?
            OR university_description LIKE ?
            OR CAST(university_id AS CHAR) LIKE ?
            OR CAST(rating AS CHAR) LIKE ?
            OR CAST(established_date AS CHAR) LIKE ?
        )";

        $search = "%" . $word . "%";

        for ($i = 0; $i < 5; $i++) {
            $params[] = $search;
            $types .= "s";
        }
    }

    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY established_date";

// Run secure SQL query
$stmt = $mysqli->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();

// Get results
$results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Return JSON data
print(json_encode($results));

$stmt->close();

?>