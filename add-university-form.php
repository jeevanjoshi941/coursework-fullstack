<?php
require_once 'auth.php';
requireAuth();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add University</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5" style="max-width: 750px;">

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <h2 class="mb-4">Add a University</h2>

            <form action="add-university.php" method="POST">

                <input type="hidden" name="csrf_token"
                       value="<?= escape(generateCsrfToken()) ?>">

                <div class="mb-3">
                    <label class="form-label">University Name</label>

                    <input type="text"
                           name="UniversityName"
                           class="form-control"
                           maxlength="150"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>

                    <textarea name="UniversityDescription"
                              class="form-control"
                              rows="5"
                              maxlength="5000"
                              required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Date Established</label>

                    <input type="date"
                           name="DateEstablished"
                           class="form-control"
                           max="<?= date('Y-m-d') ?>"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label">University Rating (1–10)</label>

                    <input type="number"
                           name="UniversityRating"
                           class="form-control"
                           min="1"
                           max="10"
                           required>
                </div>

                <button type="submit" class="btn btn-success">
                    Add University
                </button>

                <a href="list-university.php" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>