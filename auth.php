<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check whether the user is logged in
function isLoggedIn(): bool {
    return isset($_SESSION['loggedin']) &&
           $_SESSION['loggedin'] === true;
}

// Protect sensitive pages
function requireAuth(): void {
    if (!isLoggedIn()) {
        header("Location: login-form.php");
        exit;
    }
}

// Protect against XSS
function escape($value): string {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

// Generate CSRF token
function generateCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] =
            bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Validate CSRF token
function validateCsrfToken($token): bool {
    return is_string($token) &&
           isset($_SESSION['csrf_token']) &&
           hash_equals($_SESSION['csrf_token'], $token);
}