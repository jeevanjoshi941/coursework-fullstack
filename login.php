<?php
session_start();
require_once 'db.php';

function loginError($message) {
    $_SESSION['login_error'] = $message;
    header("Location: login-form.php");
    exit;
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login-form.php");
    exit;
}

// Validate CSRF token
$token = $_POST['csrf_token'] ?? '';

if (!is_string($token) ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $token)) {
    loginError("Invalid security token.");
}

unset($_SESSION['csrf_token']);

// Validate CAPTCHA
$captcha = filter_var(
    $_POST['captcha'] ?? '',
    FILTER_VALIDATE_INT
);

$expected = $_SESSION['captcha'] ?? null;
unset($_SESSION['captcha']);

if ($expected === null || $captcha !== $expected) {
    loginError("Incorrect CAPTCHA answer.");
}

// Read login details
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (!is_string($username) || !is_string($password)) {
    loginError("Invalid input.");
}

$username = trim($username);

// Input validation
if ($username === '' || $password === '' ||
    strlen($username) > 100) {
    loginError("Please enter valid login details.");
}

// Prevent repeated login attempts
if (($_SESSION['blocked_until'] ?? 0) > time()) {
    loginError("Too many attempts. Try again in 5 minutes.");
}

if (isset($_SESSION['blocked_until'])) {
    unset($_SESSION['blocked_until']);
    $_SESSION['login_attempts'] = 0;
}

// Prepared statement prevents SQL injection
$sql = "SELECT id, username, password_hash
        FROM users WHERE username = ?";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Verify hashed password
if (!$user || !password_verify($password, $user['password_hash'])) {

    $_SESSION['login_attempts'] =
        ($_SESSION['login_attempts'] ?? 0) + 1;

    if ($_SESSION['login_attempts'] >= 5) {
        $_SESSION['blocked_until'] = time() + 300;
    }

    loginError("Invalid username or password.");
}

// Successful login
session_regenerate_id(true);

$_SESSION['loggedin'] = true;
$_SESSION['username'] = $user['username'];
$_SESSION['user_id'] = $user['id'];
$_SESSION['login_attempts'] = 0;

$stmt->close();

// Redirect to website
header("Location: index.php");
exit;