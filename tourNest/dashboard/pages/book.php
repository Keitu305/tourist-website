<?php
session_start();
require_once '../../include/database.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Only handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $tour_id = (int) $_POST['tour_id'];
    $date = $_POST['booking_date'];

    // --- Step 1: Check if the tour exists and is an accommodation ---
    $check_stmt = $conn->prepare("SELECT category FROM tours WHERE id = ?");
    $check_stmt->bind_param("i", $tour_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    $tour = $result->fetch_assoc();

    if (!$tour) {
        die("Error: Tour not found.");
    }

    if ($tour['category'] !== 'accommodation') {
        die("Error: Booking is only allowed for accommodations.");
    }

    // --- Step 2: Insert booking ---
    $stmt = $conn->prepare("INSERT INTO booking (user_id, tour_id, booking_date, status, payment_status) VALUES (?, ?, ?, 'pending', 'unpaid')");
    $stmt->bind_param("iis", $user_id, $tour_id, $date);

    if ($stmt->execute()) {
        // Booking created, redirect to payment page
        $booking_id = $stmt->insert_id;
        header("Location: payment.php?booking_id=$booking_id");
        exit;
    } else {
        die("Error creating booking: " . $conn->error);
    }
} else {
    // If accessed directly, redirect to tours page
    header("Location: discover.php");
    exit;
}
