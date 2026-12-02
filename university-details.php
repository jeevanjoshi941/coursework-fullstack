<?php
require_once 'auth.php';
requireAuth();

require_once 'db.php';

// Validate university ID
$id = filter_var(
    $_GET['id'] ?? '',
    FILTER_VALIDATE_INT
);

if ($id === false || $id < 1) {
    http_response_code(400);
    exit("Invalid university ID.");
}

// Prepared statement prevents SQL injection
$sql = "SELECT * FROM university
        WHERE university_id = ?";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$university = $result->fetch_assoc();

$stmt->close();

// Check whether university exists
if (!$university) {
    http_response_code(404);
    exit("University not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>University Details</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5" style="max-width: 800px;">

    <div class="card shadow-sm">

        <div class="card-header bg-dark text-white">
            <h3 class="mb-0">University Details</h3>
        </div>

        <div class="card-body p-4">

            <h2>
                <?= escape($university['university_name']) ?>
            </h2>

            <hr>

            <h5>Description</h5>

            <p>
                <?= nl2br(escape($university['university_description'])) ?>
            </p>

            <h5>Date Established</h5>

            <p>
                <?= escape($university['established_date']) ?>
            </p>

            <h5>Rating</h5>

            <p>
                <span class="badge bg-success fs-6">
                    <?= escape($university['rating']) ?>/10
                </span>
            </p>

            <hr>

            <a href="list-university.php"
               class="btn btn-secondary">
                Back to List
            </a>

            <a href="edit-university-form.php?id=<?= (int)$university['university_id'] ?>"
               class="btn btn-warning">
                Edit University
            </a>

        </div>

    </div>

</div>

</body>
</html>