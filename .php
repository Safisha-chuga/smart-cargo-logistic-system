<?php
session_start();
include("db_config.php");

// Get phone from session
$phone = $_SESSION['reset_phone'] ?? '';

if (!$phone) {
    // Redirect if phone not found
    header("Location: user_forgot_password.php");
    exit;
}

// Handle POST submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = trim($_POST['password']);

    if (strlen($password) < 6) {
        $error = "❌ Password must be at least 6 characters.";
    } else {
        $new_password = password_hash($password, PASSWORD_DEFAULT);

        // Secure update using prepared statement
        $stmt = $conn->prepare("UPDATE users SET Password = ? WHERE Phone = ?");
        $stmt->bind_param("ss", $new_password, $phone);
        $update = $stmt->execute();

        if ($update) {
            session_destroy();
            $success = "✅ Password updated successfully!";
        } else {
            $error = "❌ Failed to update password. Please try again.";
        }
    }
}
?>
