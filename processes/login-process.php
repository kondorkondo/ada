<?php
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 1. Validate input
    // 2. Check user in database
    $stmt = $conn->prepare("SELECT id, password_hash, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        // 3. Verify password
        if (password_verify($password, $user['password_hash'])) {
            // 4. Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['success'] = "Login successful!";
            header("Location: ../index.php"); // Redirect to dashboard
            exit();
        }
    }

    // If login fails
    $_SESSION['error'] = "Invalid email or password.";
    header("Location: ../login.php");
    exit();
}
?>