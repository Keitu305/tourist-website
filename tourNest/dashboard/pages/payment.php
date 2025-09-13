<?php
session_start();
require_once '../../include/database.php';

if (!isset($_GET['booking_id'])) {
    die("Invalid booking.");
}

$booking_id = (int) $_GET['booking_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simulate successful payment
    $payment_reference = "PAY-" . uniqid();

    $stmt = $conn->prepare("UPDATE booking SET payment_status='paid', status='confirmed', payment_reference=? WHERE id=?");
    $stmt->bind_param("si", $payment_reference, $booking_id);

    if ($stmt->execute()) {
        header("Location: my_bookings.php?success=1");
        exit;
    } else {
        echo "Error updating booking: " . $conn->error;
    }
}
?>

<h2>Complete Payment</h2>
<p>Your booking ID: <?php echo htmlspecialchars($booking_id); ?></p>
<form method="POST">
    <button type="submit">Pay Now</button>
</form>
