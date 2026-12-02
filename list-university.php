<?php
require_once 'auth.php';
requireAuth();

// Connect to database
include("db.php");

// Get university records
$sql = "SELECT * FROM university ORDER BY established_date";
$results = mysqli_query($mysqli, $sql);

if (!$results) {
    die("Unable to load universities.");
}

// Dashboard statistics
$stats_sql = "SELECT COUNT(*) AS total,
                     AVG(rating) AS average_rating,
                     MAX(rating) AS highest_rating
              FROM university";

$stats_result = mysqli_query($mysqli, $stats_sql);

if (!$stats_result) {
    die("Unable to load statistics.");
}

$stats = mysqli_fetch_assoc($stats_result);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>UniManage - University Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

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

        /* Navigation bar */

        .navbar {
            background: #14283f;
            padding: 18px 0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.12);
        }

        .navbar-brand {
            color: white;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .navbar-brand:hover {
            color: #5eead4;
        }

        .brand-accent {
            color: #5eead4;
        }

        .nav-link {
            color: #e2e8f0;
            font-size: 14px;
            margin-right: 15px;
        }

        .nav-link:hover {
            color: #5eead4;
        }

        .user-name {
            color: #cbd5e1;
            font-size: 14px;
            margin-right: 15px;
        }

        .logout-btn {
            background: #be123c;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 9px 18px;
            text-decoration: none;
            font-size: 14px;
        }

        .logout-btn:hover {
            background: #9f1239;
            color: white;
        }

        /* Dashboard heading */

        .dashboard-header {
            padding: 35px 0 20px;
        }

        .dashboard-header h1 {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .dashboard-header p {
            color: #64748b;
            font-size: 15px;
        }

        /* Statistics cards */

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            border-left: 5px solid #0d9488;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            height: 100%;
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.09);
        }

        .stat-label {
            color: #64748b;
            font-size: 14px;
            font-weight: 600;
        }

        .stat-value {
            font-size: 36px;
            font-weight: 800;
            color: #14283f;
            margin-top: 10px;
        }

        .stat-description {
            color: #0d9488;
            font-size: 13px;
            margin-top: 5px;
        }

        /* Search and actions */

        .action-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin: 30px 0 20px;
            flex-wrap: wrap;
        }

        .search-form {
            display: flex;
            gap: 10px;
            flex: 1;
            max-width: 550px;
        }

        .search-input {
            background: white;
            border: 1px solid #dbe3ec;
            border-radius: 10px;
            padding: 12px 15px;
            width: 100%;
            min-width: 0;
            outline: none;
        }

        .search-input:focus {
            border-color: #0d9488;
            box-shadow: 0 0 0 3px rgba(13,148,136,0.12);
        }

        .search-btn {
            background: #14283f;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
        }

        .search-btn:hover {
            background: #24445f;
        }

        .add-btn {
            background: #0d9488;
            color: white;
            padding: 12px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .add-btn:hover {
            background: #0f766e;
            color: white;
            transform: translateY(-2px);
        }

        /* University table */

        .table-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.06);
        }

        .table-title {
            font-size: 21px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        #searchStatus {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .custom-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        .custom-table thead th {
            background: #e8eef5;
            color: #475569;
            padding: 15px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: none;
        }

        .custom-table thead th:first-child {
            border-radius: 8px 0 0 8px;
        }

        .custom-table thead th:last-child {
            border-radius: 0 8px 8px 0;
        }

        .custom-table tbody tr {
            border-bottom: 1px solid #e8eef5;
            transition: 0.2s;
        }

        .custom-table tbody tr:hover {
            background: #f0fdfa;
        }

        .custom-table td {
            padding: 18px 15px;
            vertical-align: middle;
        }

        .university-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #e0f2f1;
            color: #0d9488;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
            margin-right: 10px;
        }

        .university-link {
            color: #14283f;
            text-decoration: none;
            font-weight: 700;
            font-size: 15px;
            overflow-wrap: anywhere;
        }

        .university-link:hover {
            color: #0d9488;
        }

        .date-text {
            color: #64748b;
            font-size: 14px;
        }

        /* Rating badges */

        .rating-badge {
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .rating-high {
            background: #dcfce7;
            color: #166534;
        }

        .rating-mid {
            background: #fef3c7;
            color: #92400e;
        }

        .rating-low {
            background: #ffe4e6;
            color: #be123c;
        }

        /* Edit and delete buttons */

        .btn-edit {
            background: #e0e7ff;
            color: #4338ca;
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-edit:hover {
            background: #4338ca;
            color: white;
        }

        .btn-delete {
            background: #ffe4e6;
            color: #be123c;
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-delete:hover {
            background: #be123c;
            color: white;
        }

        .empty-message {
            text-align: center;
            color: #64748b;
            padding: 35px !important;
        }

        /* Footer */

        footer {
            text-align: center;
            color: #64748b;
            font-size: 13px;
            padding: 30px 15px;
            margin-top: 20px;
        }

        /* Mobile responsive */

        @media (max-width: 768px) {

            .dashboard-header h1 {
                font-size: 25px;
            }

            .stat-card {
                padding: 20px;
            }

            .stat-value {
                font-size: 28px;
            }

            .search-form {
                max-width: 100%;
                width: 100%;
                flex: auto;
            }

            .add-btn {
                width: 100%;
                text-align: center;
            }

            .table-card {
                padding: 15px;
            }

            .navbar-nav {
                margin-top: 15px;
            }

            .user-name {
                display: block;
                margin: 15px 0;
            }

        }

    </style>

</head>

<body>

<!-- Navigation bar -->

<nav class="navbar navbar-expand-lg navbar-dark">

    <div class="container">

        <a class="navbar-brand" href="list-university.php">

            Uni<span class="brand-accent">Manage</span>

        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav me-auto">

                <li class="nav-item">

                    <a class="nav-link" href="index.php">
                        Dashboard
                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link"
                       href="list-university.php">
                        Universities
                    </a>

                </li>

                <!-- AJAX Features -->

                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle"
                       href="#"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">

                        AJAX Features

                    </a>

                    <ul class="dropdown-menu">

                        <li>

                            <a class="dropdown-item"
                               href="bootstrap-ajax-dropdown.html">

                                Dropdown Example

                            </a>

                        </li>

                        <li>

                            <a class="dropdown-item"
                               href="bootstrap-ajax-modal.html">

                                Modal Example

                            </a>

                        </li>

                    </ul>

                </li>

            </ul>

            <span class="user-name">

                Logged in as:

                <strong>
                    <?=escape($_SESSION['username'] ?? '')?>
                </strong>

            </span>

            <a class="logout-btn" href="logout.php">
                Logout
            </a>

        </div>

    </div>

</nav>

<!-- Main content -->

<div class="container">

    <!-- Dashboard heading -->

    <div class="dashboard-header">

        <h1>University Dashboard</h1>

        <p>
            Manage, search and explore university records.
        </p>

    </div>

    <!-- Statistics -->

    <div class="row g-3">

        <div class="col-md-4">

            <div class="stat-card">

                <div class="stat-label">
                    Total Universities
                </div>

                <div class="stat-value">
                    <?=(int)$stats['total']?>
                </div>

                <div class="stat-description">
                    Registered universities
                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="stat-card">

                <div class="stat-label">
                    Average Rating
                </div>

                <div class="stat-value">
                    <?= $stats['average_rating'] !== null
                        ? number_format((float)$stats['average_rating'], 1)
                        : 'N/A' ?>
                </div>

                <div class="stat-description">
                    Overall university rating
                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="stat-card">

                <div class="stat-label">
                    Highest Rating
                </div>

                <div class="stat-value">
                    <?= $stats['highest_rating'] !== null
                        ? (int)$stats['highest_rating'] . '/10'
                        : 'N/A' ?>
                </div>

                <div class="stat-description">
                    Top university performance
                </div>

            </div>

        </div>

    </div>

    <!-- Search and Add University -->

    <div class="action-bar">

        <form class="search-form"
              action="search-university.php"
              method="post">

            <input class="search-input"
                   type="text"
                   id="liveSearch"
                   name="keywords"
                   placeholder="Search name, number or year..."
                   maxlength="150"
                   aria-label="Search universities"
                   autocomplete="off">

            <button type="submit" class="search-btn">

                Search

            </button>

        </form>

        <a href="add-university-form.php"
           class="add-btn">

            + Add University

        </a>

    </div>

    <!-- University table -->

    <div class="table-card">

        <h2 class="table-title">
            University Directory
        </h2>

        <p id="searchStatus" aria-live="polite">

            <?=mysqli_num_rows($results)?>
            university record(s) found.

        </p>

        <div class="table-responsive">

            <table class="custom-table">

                <thead>

                    <tr>

                        <th>University Name</th>

                        <th>Date Established</th>

                        <th>Rating</th>

                        <th>Actions</th>

                    </tr>

                </thead>

                <tbody id="universityTable">

                <?php if (mysqli_num_rows($results) === 0): ?>

                    <tr>

                        <td colspan="4" class="empty-message">

                            No universities found.

                        </td>

                    </tr>

                <?php endif; ?>

                <?php while ($a_row = mysqli_fetch_assoc($results)): ?>

                    <?php

                    $rating = (int)$a_row['rating'];

                    if ($rating >= 8) {

                        $class = "rating-high";

                    } elseif ($rating >= 5) {

                        $class = "rating-mid";

                    } else {

                        $class = "rating-low";

                    }

                    ?>

                    <tr>

                        <!-- University name -->

                        <td>

                            <span class="university-icon">
                                U
                            </span>

                            <a class="university-link"
                               href="university-details.php?id=<?=(int)$a_row['university_id']?>">

                                <?=escape($a_row['university_name'])?>

                            </a>

                        </td>

                        <!-- Date established -->

                        <td class="date-text">

                            <?=escape($a_row['established_date'])?>

                        </td>

                        <!-- Rating -->

                        <td>

                            <span class="rating-badge <?=$class?>">

                                <?=$rating?>/10

                            </span>

                        </td>

                        <!-- Actions -->

                        <td>

                            <div class="d-flex gap-2">

                                <!-- Edit button -->

                                <a class="btn-edit"
                                   href="edit-university-form.php?id=<?=(int)$a_row['university_id']?>">

                                    Edit

                                </a>

                                <!-- Secure delete -->

                                <form action="delete-university.php"
                                      method="post"
                                      onsubmit="return confirm('Are you sure you want to delete this university?');">

                                    <input type="hidden"
                                           name="id"
                                           value="<?=(int)$a_row['university_id']?>">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?=escape(generateCsrfToken())?>">

                                    <button type="submit"
                                            class="btn-delete">

                                        Delete

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- Footer -->

<footer>

    <strong>UniManage</strong> |
    University Management System |
    &copy; <?=date('Y')?> |
    5CS045 Web Development

</footer>

<!-- Bootstrap JavaScript -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- AJAX Live Search -->

<script>

    const search = document.getElementById("liveSearch");

    const table = document.getElementById("universityTable");

    const searchStatus = document.getElementById("searchStatus");

    const csrfToken = <?=json_encode(
        generateCsrfToken(),
        JSON_HEX_TAG | JSON_HEX_AMP |
        JSON_HEX_APOS | JSON_HEX_QUOT
    )?>;

    let timer;
    let controller;

    // Create a table cell safely
    function createCell(value) {

        const cell = document.createElement("td");

        cell.textContent = value;

        return cell;

    }

    // Load matching university records
    async function liveSearch() {

        if (controller) {
            controller.abort();
        }

        controller = new AbortController();

        const currentController = controller;

        searchStatus.textContent = "Searching...";

        try {

            const response = await fetch(

                "ajax.php?search=" +
                encodeURIComponent(search.value),

                {
                    signal: currentController.signal,
                    cache: "no-store"
                }

            );

            // Check login session
            if (response.status === 401) {

                window.location.href = "login-form.php";

                return;

            }

            if (!response.ok) {

                throw new Error("Search failed");

            }

            const data = await response.json();

            if (currentController !== controller) {

                return;

            }

            if (!Array.isArray(data)) {

                throw new Error("Invalid response");

            }

            // Clear existing table records
            table.replaceChildren();

            searchStatus.textContent =
                data.length + " university record(s) found.";

            // Display matching records
            data.forEach(function(university) {

                const row = document.createElement("tr");

                // University name
                const nameCell = document.createElement("td");

                const icon = document.createElement("span");

                icon.className = "university-icon";

                icon.textContent = "U";

                const nameLink = document.createElement("a");

                nameLink.className = "university-link";

                nameLink.href =
                    "university-details.php?id=" +
                    encodeURIComponent(university.university_id);

                nameLink.textContent =
                    university.university_name;

                nameCell.appendChild(icon);

                nameCell.appendChild(nameLink);

                row.appendChild(nameCell);

                // Established date
                const dateCell = createCell(
                    university.established_date
                );

                dateCell.className = "date-text";

                row.appendChild(dateCell);

                // Rating
                const ratingCell =
                    document.createElement("td");

                const rating = Number(university.rating);

                const badge =
                    document.createElement("span");

                badge.className = "rating-badge ";

                if (rating >= 8) {

                    badge.className += "rating-high";

                } else if (rating >= 5) {

                    badge.className += "rating-mid";

                } else {

                    badge.className += "rating-low";

                }

                badge.textContent = rating + "/10";

                ratingCell.appendChild(badge);

                row.appendChild(ratingCell);

                // Actions
                const actionCell =
                    document.createElement("td");

                const actions =
                    document.createElement("div");

                actions.className = "d-flex gap-2";

                // Edit button
                const edit = document.createElement("a");

                edit.className = "btn-edit";

                edit.textContent = "Edit";

                edit.href =
                    "edit-university-form.php?id=" +
                    encodeURIComponent(university.university_id);

                // Secure delete form
                const form = document.createElement("form");

                form.action = "delete-university.php";

                form.method = "post";

                form.addEventListener("submit", function(event) {

                    if (!confirm(
                        "Are you sure you want to delete this university?"
                    )) {

                        event.preventDefault();

                    }

                });

                // University ID
                const id = document.createElement("input");

                id.type = "hidden";

                id.name = "id";

                id.value = university.university_id;

                // CSRF token
                const token =
                    document.createElement("input");

                token.type = "hidden";

                token.name = "csrf_token";

                token.value = csrfToken;

                // Delete button
                const deleteButton =
                    document.createElement("button");

                deleteButton.type = "submit";

                deleteButton.className = "btn-delete";

                deleteButton.textContent = "Delete";

                form.appendChild(id);

                form.appendChild(token);

                form.appendChild(deleteButton);

                actions.appendChild(edit);

                actions.appendChild(form);

                actionCell.appendChild(actions);

                row.appendChild(actionCell);

                table.appendChild(row);

            });

            // No matching records
            if (data.length === 0) {

                const row =
                    document.createElement("tr");

                const cell =
                    document.createElement("td");

                cell.colSpan = 4;

                cell.className = "empty-message";

                cell.textContent = "No universities found.";

                row.appendChild(cell);

                table.appendChild(row);

            }

        } catch (error) {

            if (error.name === "AbortError") {

                return;

            }

            searchStatus.textContent =
                "Unable to search universities. Please try again.";

        }

    }

    // Search automatically while typing
    search.addEventListener("input", function() {

        clearTimeout(timer);

        if (controller) {

            controller.abort();

        }

        timer = setTimeout(liveSearch, 300);

    });

</script>

</body>

</html>