<?php
require_once 'auth.php';
requireAuth();

// Connect to database
include("db.php");

// Read search keywords
$keywords = $_POST['keywords'] ?? '';

if (!is_string($keywords)) {
    exit("Invalid search.");
}

$keywords = trim($keywords);

if (strlen($keywords) > 150) {
    exit("Search is too long.");
}

// Define SQL query
$sql = "SELECT * FROM university";

$params = [];
$types = "";

// Search all database fields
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

// Execute secure search
$stmt = $mysqli->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();

$results = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>UniManage - Search Results</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #edf2f7;
            font-family: Arial, Helvetica, sans-serif;
            color: #14283f;
        }

        header {
            background: #14283f;
            color: white;
            padding: 22px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
        }

        .brand span {
            color: #5eead4;
        }

        .container {
            width: 90%;
            max-width: 1150px;
            margin: 35px auto;
        }

        h1 {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #64748b;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin: 25px 0;
        }

        .search-input {
            flex: 1;
            min-width: 0;
            padding: 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 15px;
            outline: none;
        }

        .search-input:focus {
            border-color: #0d9488;
        }

        .search-btn {
            background: #0d9488;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 12px 24px;
            font-size: 15px;
            cursor: pointer;
        }

        .search-btn:hover {
            background: #0f766e;
        }

        .back-btn {
            background: #0d9488;
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 14px;
        }

        .result-count {
            color: #64748b;
            margin-bottom: 20px;
        }

        .table-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th {
            background: #e8eef5;
            color: #475569;
            padding: 16px;
            text-align: left;
            font-size: 13px;
            text-transform: uppercase;
        }

        td {
            padding: 18px 16px;
            border-bottom: 1px solid #e2e8f0;
        }

        tr:hover {
            background: #f0fdfa;
        }

        .university-link {
            color: #14283f;
            font-weight: bold;
            text-decoration: none;
        }

        .university-link:hover {
            color: #0d9488;
        }

        .rating {
            background: #dcfce7;
            color: #166534;
            padding: 7px 13px;
            border-radius: 20px;
            font-weight: bold;
            white-space: nowrap;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #64748b;
        }

        footer {
            text-align: center;
            color: #64748b;
            padding: 30px;
            font-size: 13px;
        }

    </style>

</head>

<body>

<header>

    <div class="brand">
        Uni<span>Manage</span>
    </div>

    <a class="back-btn" href="list-university.php">
        Back to Dashboard
    </a>

</header>

<div class="container">

    <h1>Search Universities</h1>

    <p class="subtitle">
        Search by name, description, ID, rating or date.
    </p>

    <form class="search-form"
          action="search-university.php"
          method="post">

        <input class="search-input"
               type="text"
               name="keywords"
               maxlength="150"
               placeholder="Search anything..."
               value="<?=escape($keywords)?>">

        <button type="submit" class="search-btn">
            Search
        </button>

    </form>

    <p class="result-count">

        <?=mysqli_num_rows($results)?> university record(s) found.

    </p>

    <div class="table-card">

        <table>

            <thead>

                <tr>
                    <th>ID</th>
                    <th>University Name</th>
                    <th>Date Established</th>
                    <th>Rating</th>
                </tr>

            </thead>

            <tbody>

            <?php if (mysqli_num_rows($results) === 0): ?>

                <tr>
                    <td colspan="4" class="empty">
                        No universities found.
                    </td>
                </tr>

            <?php endif; ?>

            <?php while ($a_row = mysqli_fetch_assoc($results)): ?>

                <tr>

                    <td>
                        <?=(int)$a_row['university_id']?>
                    </td>

                    <td>

                        <a class="university-link"
                           href="university-details.php?id=<?=(int)$a_row['university_id']?>">

                            <?=escape($a_row['university_name'])?>

                        </a>

                    </td>

                    <td>
                        <?=escape($a_row['established_date'])?>
                    </td>

                    <td>

                        <span class="rating">
                            <?=(int)$a_row['rating']?>/10
                        </span>

                    </td>

                </tr>

            <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</div>

<footer>

    UniManage | University Management System |
    &copy; <?=date('Y')?>

</footer>

</body>
</html>

<?php
$stmt->close();
?>