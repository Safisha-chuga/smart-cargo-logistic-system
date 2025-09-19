<?php
// IMPORTANT SECURITY WARNING:
// This script implements a *highly insecure* password reset method.
// It allows password reset based ONLY on knowing a mobile number.
// There is NO SECOND FACTOR authentication (like an OTP).
// This means anyone who knows a user's mobile number could potentially
// reset their password and gain access to their account.
// DO NOT USE THIS IN A PRODUCTION ENVIRONMENT.

// Enable error reporting for debugging (REMOVE OR DISABLE IN PRODUCTION)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Set content type for AJAX response
header('Content-Type: text/plain');

// Include your database configuration file
// Make sure 'db_config.php' is in the same directory as this file,
// or adjust the path accordingly.
require_once 'db_config.php';

// Check if the database connection from db_config.php was successful
if (!$conn) {
    // Log the error for server-side debugging
    error_log("back_reset_password_simple.php: Database connection failed via db_config.php.");
    // Send a generic error message to the client
    http_response_code(500); // Internal Server Error
    die("Internal server error: Database connection failed.");
}

// Function to sanitize input data
function sanitize_input($data) {
    // Trim whitespace from the beginning and end of the string
    $data = trim($data);
    // Remove backslashes added by magic quotes (if enabled, though rarely is now)
    $data = stripslashes($data);
    // Convert special characters to HTML entities to prevent XSS attacks
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Get and sanitize input from the POST request
// Use null coalescing operator (??) to handle undefined $_POST keys gracefully
$mobile = sanitize_input($_POST['mobile'] ?? '');
$new_password = $_POST['new_password'] ?? ''; // Password will be hashed, do not htmlspecialchars it

// 1. Server-side Validation
$errors = [];

// Mobile number validation (Tanzanian format: starts with 0 or +255, followed by 9 digits)
// Example: 0712345678 or +255712345678
if (empty($mobile) || !preg_match('/^(0|\+255)\d{9}$/', $mobile)) {
    $errors[] = "Invalid mobile number format.";
}

// Password strength validation:
// At least 8 characters long
// At least one uppercase letter
// At least one lowercase letter
// At least one digit
// At least one special character (from the common set)
if (empty($new_password) || !preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_+{}\[\]:;<>,.?~\\/-]).{8,}$/', $new_password)) {
    $errors[] = "New password does not meet strength requirements (min 8 chars, incl. uppercase, lowercase, number, special char).";
}

// If any validation errors occurred, return them and exit
if (!empty($errors)) {
    http_response_code(400); // Bad Request
    die(implode("\n", $errors)); // Return all errors, each on a new line
}

// 2. Check if the mobile number exists in the 'users' table
// Use prepared statements to prevent SQL injection
$stmt_check_user = $conn->prepare("SELECT id FROM users WHERE mobile = ?");

if ($stmt_check_user === false) {
    error_log("back_reset_password_simple.php: Prepare statement failed for user check: " . $conn->error);
    http_response_code(500);
    die("Internal server error: Could not prepare user check.");
}

$stmt_check_user->bind_param("s", $mobile); // 's' for string type
$stmt_check_user->execute();
$stmt_check_user->store_result(); // Store results to check num_rows

if ($stmt_check_user->num_rows === 0) {
    $stmt_check_user->close();
    http_response_code(404); // Not Found
    // For security, avoid confirming if a number exists or not.
    // However, for this "simple mode", it's necessary to know if the user exists to update.
    die("Mobile number not registered.");
}
$stmt_check_user->close(); // Close the statement after checking existence

// 3. Hash the new password securely
// PASSWORD_DEFAULT uses the strongest hashing algorithm available (currently bcrypt)
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// 4. Update the user's password in the 'users' table
$stmt_update_password = $conn->prepare("UPDATE users SET password = ? WHERE mobile = ?");

if ($stmt_update_password === false) {
    error_log("back_reset_password_simple.php: Prepare statement failed for password update: " . $conn->error);
    http_response_code(500);
    die("Internal server error: Could not prepare password update.");
}

// 'ss' indicates two string parameters: hashed_password and mobile
$stmt_update_password->bind_param("ss", $hashed_password, $mobile);

if ($stmt_update_password->execute()) {
    echo "success"; // Signal success to the client-side JavaScript
} else {
    // Log the detailed error from the statement execution
    error_log("back_reset_password_simple.php: Password update failed for mobile " . $mobile . ": " . $stmt_update_password->error);
    http_response_code(500); // Internal Server Error
    die("Failed to update password. Please try again.");
}

$stmt_update_password->close(); // Close the update statement

// Close the main database connection
$conn->close();

?>