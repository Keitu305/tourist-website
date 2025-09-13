<?php
session_start();
require_once '../../include/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

// Fetch bookings with tour info, only accommodations
$sql = "SELECT b.*, t.title AS tour_name 
        FROM booking b 
        JOIN tours t ON b.tour_id = t.id 
        WHERE b.user_id = ? AND t.category = 'accommodation'";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("SQL Error: " . $conn->error);
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$bookings = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Bookings</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f9f9f9;
      padding: 20px;
    }
    h2 {
      color: #333;
    }
    .booking-card {
      background: #fff;
      margin-bottom: 15px;
      padding: 15px;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .booking-card strong {
      color: #2c3e50;
    }
    .status {
      font-weight: bold;
      color: #27ae60;
    }
    .unpaid {
      color: #e74c3c;
    }
  </style>
</head>
<body>

<h2>My Bookings</h2>

<?php if (count($bookings) > 0): ?>
  <?php foreach ($bookings as $b): ?>
    <div class="booking-card">
      <p><strong>Tour:</strong> <?php echo htmlspecialchars($b['tour_name']); ?></p>
      <p><strong>Date:</strong> <?php echo htmlspecialchars($b['booking_date']); ?></p>
      <p><strong>Status:</strong> 
         <span class="status"><?php echo ucfirst($b['status']); ?></span>
      </p>
      <p><strong>Payment:</strong> 
         <span class="<?php echo $b['payment_status'] === 'paid' ? 'status' : 'unpaid'; ?>">
           <?php echo ucfirst($b['payment_status']); ?>
         </span>
      </p>
      <?php if (!empty($b['payment_reference'])): ?>
        <p><strong>Reference:</strong> <?php echo htmlspecialchars($b['payment_reference']); ?></p>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
<?php else: ?>
  <p>You have no accommodation bookings yet.</p>
<?php endif; ?>

</body>
</html>
