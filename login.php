<?php
// Display errors for debugging (remove in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session
session_start();

// ----- Admin credentials -----
$ADMIN_EMAIL = "admin@site.com";
$ADMIN_HASH = '$2y$10$Skd49tApHcCK2t5.5DpyL.VcV0626g6FeeI5KTbUiCNE4gky8op8S'; // Replace with your hash from _hash.php

// ----- Read JSON data from fetch -----
$data = json_decode(file_get_contents("php://input"), true);
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';

// ----- Verify login -----
if ($email === $ADMIN_EMAIL && password_verify($password, $ADMIN_HASH)) {
    $_SESSION['admin'] = true;
    echo json_encode(["success" => true]); // Send success back to fetch
    exit;
} else {
    echo json_encode(["success" => false]); // Send failure back to fetch
    exit;
}
