<?php
require_once 'auth.php';
requireAuth();

include 'db.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    exit("Invalid university ID.");
}

// Get the specific university info
$sql = "SELECT * FROM university WHERE university_id = ?";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$row = mysqli_fetch_assoc($result);

if (!$row) {
    exit("University not found.");
}
?>

<!doctype html>
<html lang="en">
<body>

<h1>Update University</h1>

<form action="update-university.php" method="post">

    <input type="hidden" name="csrf_token"
           value="<?=escape(generateCsrfToken())?>">

    <input type="hidden" name="university_id"
           value="<?=escape($row['university_id'])?>">

    <label>University Name:</label><br>
    <input type="text" name="university_name"
           value="<?=escape($row['university_name'])?>"
           maxlength="150" required><br><br>

    <label>Description:</label><br>
    <textarea name="university_description"
              rows="5" cols="40"
              maxlength="5000"
              required><?=escape($row['university_description'])?></textarea><br><br>

    <label>Rating:</label><br>
    <input type="number" name="rating"
           value="<?=escape($row['rating'])?>"
           min="1" max="10" required><br><br>

    <label>Establish Date:</label><br>
    <input type="date" name="established_date"
           value="<?=escape($row['established_date'])?>"
           max="<?=date('Y-m-d')?>"
           required><br><br>

    <input class="btn" type="submit"
           value="Update University">

</form>

<a href="list-university.php">Back to list</a>

</body>
</html>