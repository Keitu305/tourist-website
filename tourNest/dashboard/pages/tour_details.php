<?php
require_once __DIR__ . '/../../include/database.php';

// Connect to DB
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Get tour ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid tour ID");
}
$tourId = (int) $_GET['id'];

// Fetch tour from DB
$stmt = $pdo->prepare("SELECT * FROM tours WHERE id = :id");
$stmt->execute(['id' => $tourId]);
$tour = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tour) {
    die("Tour not found");
}

// Fetch related tours from the same category (excluding current tour)
$relatedStmt = $pdo->prepare("SELECT * FROM tours WHERE category = :category AND id != :id LIMIT 6");
$relatedStmt->execute(['category' => $tour['category'], 'id' => $tourId]);
$relatedTours = $relatedStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($tour['title']) ?> - Tour Details</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: rgba(0, 0, 0, 0.8); overflow-x: hidden; }

.modal-overlay {
    position: fixed; top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(0, 0, 0, 0.9); backdrop-filter: blur(5px);
    z-index: 1000; display: flex; align-items: center; justify-content: center;
    animation: fadeIn 0.3s ease-out;
}
@keyframes fadeIn { from {opacity:0;} to {opacity:1;} }

.modal-container {
    background: white; max-width: 90vw; max-height: 90vh; width: 1000px;
    border-radius: 20px; overflow: hidden; box-shadow: 0 25px 50px rgba(0,0,0,0.3);
    animation: slideUp 0.4s ease-out; position: relative;
}
@keyframes slideUp { from {transform:translateY(50px); opacity:0;} to {transform:translateY(0); opacity:1;} }

.modal-header { position: relative; height: 300px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); overflow: hidden; }
.modal-header img { width: 100%; height: 100%; object-fit: cover; }
.header-overlay { position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(0,0,0,0.7)); padding: 40px 30px 20px; color: white; }
.close-btn { position: absolute; top: 15px; right: 20px; background: rgba(255,255,255,0.2); border: none; width:40px; height:40px; border-radius:50%; color:white; font-size:20px; cursor:pointer; backdrop-filter:blur(10px); transition: all 0.3s ease; z-index:10; }
.close-btn:hover { background: rgba(255,255,255,0.3); transform: rotate(90deg); }

.tour-title { font-size: 2.5rem; font-weight:bold; margin-bottom:10px; text-shadow: 2px 2px 4px rgba(0,0,0,0.5); }
.tour-category { display:inline-block; padding:8px 16px; background: rgba(255,255,255,0.2); border-radius:25px; font-size:0.9rem; backdrop-filter: blur(10px); border:1px solid rgba(255,255,255,0.3); }

.modal-content { max-height: calc(90vh - 300px); overflow-y:auto; }
.tour-description { padding:30px; font-size:1.1rem; line-height:1.8; color:#2c3e50; border-bottom:1px solid #eee; }

.related-section { padding:30px; background:#f8f9fa; }
.related-title { font-size:1.5rem; color:#2c3e50; margin-bottom:20px; font-weight:600; }
.related-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:20px; }
.related-card { background:white; border-radius:12px; overflow:hidden; transition:all 0.3s ease; cursor:pointer; box-shadow:0 4px 15px rgba(0,0,0,0.1); }
.related-card:hover { transform:translateY(-5px); box-shadow:0 10px 30px rgba(0,0,0,0.15); }
.related-card-image { height:180px; background:linear-gradient(135deg, #667eea 0%, #764ba2 100%); position:relative; overflow:hidden; }
.related-card-image img { width:100%; height:100%; object-fit:cover; }
.related-card-content { padding:20px; }
.related-card h3 { font-size:1.1rem; color:#2c3e50; margin-bottom:8px; font-weight:600; }
.related-card p { color:#7f8c8d; font-size:0.9rem; line-height:1.5; display:-webkit-box; -webkit-box-orient: vertical; overflow:hidden; }
.no-related { text-align:center; color:#7f8c8d; font-style:italic; padding:40px; }

.modal-content::-webkit-scrollbar { width:6px; }
.modal-content::-webkit-scrollbar-track { background:#f1f1f1; }
.modal-content::-webkit-scrollbar-thumb { background:#c1c1c1; border-radius:3px; }
.modal-content::-webkit-scrollbar-thumb:hover { background:#a8a8a8; }

@media (max-width:768px) {
    .modal-container { max-width:95vw; max-height:95vh; margin:20px; }
    .tour-title { font-size:2rem; }
    .related-grid { grid-template-columns:1fr; }
    .tour-description, .related-section { padding:20px; }
}

/* Booking modal styles */
#bookingModal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.8); backdrop-filter:blur(5px); z-index:2000; align-items:center; justify-content:center; }
#bookingModal .modal-container { max-width:500px; width:90%; padding:20px; }
#bookingModal label { display:block; margin:10px 0 5px; }
#bookingModal input[type=date] { width:100%; padding:8px; margin-bottom:15px; border-radius:5px; border:1px solid #ccc; }
#bookingModal button { padding:10px 20px; margin-right:10px; border:none; border-radius:5px; cursor:pointer; }
#bookingModal button#cancelBooking { background:#e74c3c; color:white; }
#bookingModal button#confirmBooking { background:#2ecc71; color:white; }
</style>
</head>
<body>

<div class="modal-overlay" onclick="closeModal(event)">
    <div class="modal-container" onclick="event.stopPropagation()">
        <button class="close-btn" onclick="closeModal()">&times;</button>
        
        <div class="modal-header">
            <?php if (!empty($tour['image_url'])): ?>
                <img src="<?= htmlspecialchars($tour['image_url']) ?>" alt="<?= htmlspecialchars($tour['title']) ?>">
            <?php endif; ?>
            <div class="header-overlay">
                <h1 class="tour-title"><?= htmlspecialchars($tour['title']) ?></h1>
                <?php if (!empty($tour['category'])): ?>
                    <span class="tour-category"><?= htmlspecialchars($tour['category']) ?></span>
                <?php endif; ?>
            </div>
        </div>

        <div class="modal-content">
            <div class="tour-description">
                <?= nl2br(htmlspecialchars($tour['description'])) ?>
            </div>

            <div class="related-section">
                <h2 class="related-title">More <?= htmlspecialchars($tour['category']) ?> Tours</h2>

                <?php if ($tour['category'] === 'accommodation'): ?>
                    <button id="bookNowBtn">Book Now</button>
                <?php else: ?>
                    <p>Booking not available for this tour.</p>
                <?php endif; ?>

                <?php if (!empty($relatedTours)): ?>
                    <div class="related-grid">
                        <?php foreach ($relatedTours as $relatedTour): ?>
                            <div class="related-card" onclick="openTour(<?= $relatedTour['id'] ?>)">
                                <div class="related-card-image">
                                    <?php if (!empty($relatedTour['image_url'])): ?>
                                        <img src="<?= htmlspecialchars($relatedTour['image_url']) ?>" alt="<?= htmlspecialchars($relatedTour['title']) ?>">
                                    <?php endif; ?>
                                </div>
                                <div class="related-card-content">
                                    <h3><?= htmlspecialchars($relatedTour['title']) ?></h3>
                                    <p><?= htmlspecialchars(substr($relatedTour['description'], 0, 120)) ?>...</p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="no-related">No other tours found in this category.</div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<!-- Booking Popup Modal -->
<div id="bookingModal">
    <div class="modal-container">
        <h2>Book This Tour</h2>
        <form action="book.php" method="POST">
            <input type="hidden" name="tour_id" value="<?= $tour['id'] ?>">
            <label for="booking_date">Choose Date:</label>
            <input type="date" name="booking_date" required>
            <div>
                <button type="submit" id="confirmBooking">Confirm Booking</button>
                <button type="button" id="cancelBooking">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
// Modal close
function closeModal() {
    document.querySelector('.modal-overlay').style.animation = 'fadeIn 0.3s ease-out reverse';
    document.querySelector('.modal-container').style.animation = 'slideUp 0.4s ease-out reverse';
    setTimeout(() => { window.history.back(); }, 300);
}

// Open related tour
function openTour(tourId) { window.location.href = `tour_details.php?id=${tourId}`; }

// Booking popup
const bookingBtn = document.getElementById('bookNowBtn');
const bookingModal = document.getElementById('bookingModal');
const cancelBooking = document.getElementById('cancelBooking');

if(bookingBtn) bookingBtn.addEventListener('click', ()=> bookingModal.style.display='flex');
cancelBooking.addEventListener('click', ()=> bookingModal.style.display='none');
window.addEventListener('click', e => { if(e.target === bookingModal) bookingModal.style.display='none'; });

// Close on Escape
document.addEventListener('keydown', e => { if(e.key==='Escape'){ closeModal(); bookingModal.style.display='none'; } });
document.body.style.overflow = 'hidden';
window.addEventListener('beforeunload', ()=> document.body.style.overflow='');
</script>

</body>
</html>
