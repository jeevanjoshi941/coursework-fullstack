<?php

require_once 'auth.php';
requireAuth();

// Redirect to university dashboard
header("Location: list-university.php");
exit;

?>