<?php
// Check if user is not logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Please login to access that page.";
    header("Location: login.php");
    exit();
}

// Optional: Add role-based access control here
// $allowedRoles = ['admin', 'accountant'];
// if (!in_array($_SESSION['user_role'], $allowedRoles)) {
//     $_SESSION['error'] = "Access denied.";
//     header("Location: index.php");
//     exit();
// }
?>