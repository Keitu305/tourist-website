<?php
// File: auth/signup.php

// Include the centralized database connection and table setup file.
// The path '../include/' assumes signup.php is in a directory like 'auth/'.
require_once '../include/database.php';

// Check if the database connection is valid
if ($conn->connect_error) {
    // The connection script already handles dying on failure, but this is a safeguard.
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get and sanitize form data
    $fullName = trim($_POST["full_name"]);
    $email = trim(strtolower($_POST["email"])); // Convert email to lowercase
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirmpassword"];

    // Validation
    $errors = [];

    if (empty($fullName)) {
        $errors[] = "Full name is required.";
    }

    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long.";
    }

    if ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match.";
    }

    // If there are validation errors, redirect to an error page
    if (!empty($errors)) {
        $errorMessage = implode("|", $errors);
        $encodedError = urlencode($errorMessage);
        header("Location: signup-error.html?error=" . $encodedError);
        exit();
    }

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    if (!$stmt) {
        die("Database prepare error: " . $conn->error);
    }
    
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->close();
        $errorMessage = urlencode("An account with this email address already exists. Please try with a different email or login instead.");
        header("Location: signup-error.html?error=" . $errorMessage);
        exit();
    }
    $stmt->close();

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert new user
    $stmt = $conn->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)");
    if (!$stmt) {
        die("Database prepare error: " . $conn->error);
    }
    
    $stmt->bind_param("sss", $fullName, $email, $hashedPassword);

    if ($stmt->execute()) {
        $stmt->close();
        // Redirect to login page on successful signup
        header("Location: loginform.php?signup=success");
        exit();
    } else {
        $stmt->close();
        $errorMessage = urlencode("There was an error creating your account. Please try again later.");
        header("Location: signup-error.html?error=" . $errorMessage);
        exit();
    }
}

// Close the connection when the script is done
$conn->close();
?>
