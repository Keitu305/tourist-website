<?php
session_start(); 


if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/loginform.php");
    exit;
}
$userid=$_SESSION['user_id'];
$loggedInUserName = $_SESSION['username'] ?? 'Guest'; 
$loggedInUserPic = $_SESSION['user_profile_pic'] ?? '';
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - TourNest</title>
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
     integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
     crossorigin=""/>
<!-- offline Font Awesome CSS -->
    <link rel="stylesheet" href= "../css/all.min.css">
    <link rel="stylesheet" href= "../css/dashstyle.css">
    <link rel="stylesheet" href= "../css/wishlist.css">
    <link rel="stylesheet" href="../profile.css">
    <link rel="stylesheet" href="../css/tripplanner.css" >
   
</head>
<body>
    <header class="header">
        <div class="header-container">
            <a href="#" class="logo">TourNest</a>
            
<div class="user-menu">
    <a class="nav-btn home-btn" href="../index.php"><i class="fas fa-house"></i><span>Home</span></a>
    <span class="user-name"><?php echo htmlspecialchars($loggedInUserName); ?></span>
    <div class="user-avatar">
        <?php if (!empty($loggedInUserPic)): ?>
            <!-- Add an ID to the image tag -->
            <img id="header-avatar-img" src="<?php echo htmlspecialchars($loggedInUserPic); ?>" alt="Avatar" class="avatar-img">
        <?php else: ?>
            <!-- Add an ID to the initials div and a placeholder class -->
            <div id="header-avatar-initials" class="avatar-img" style="display: flex; align-items: center; justify-content: center;">
                <?php echo htmlspecialchars(substr($loggedInUserName, 0, 2)); ?>
            </div>
        <?php endif; ?>
    </div>
    <a href="../auth/logout.php" class="nav-btn logout-btn"><i class="fas fa-right-from-bracket"></i><span>Logout</span></a>
</div>

        </div>
    </header>

    <div class="main-container">
        <aside class="sidebar slide-in">
            <h3>Explore</h3>
            <ul class="nav-menu">
                
                <li><a href="?page=profile" class="active"><span class="nav-icon"><i class="fas fa-user-circle"></i></span> My Profile</a></li>
                <li><a href="?page=dash" class="active"><span class="nav-icon"><i class="fas fa-tachometer-alt"></i></span> Dashboard</a></li>
                <li><a href="?page=tripplanner" class="active"><span class="nav-icon"><i class="fas fa-route"></i></span> My Trip Planner</a></li>
                <li><a href="?page=wishlist" class="active"><span class="nav-icon"><i class="fas fa-star"></i></span> My Wishlist</a></li>
                 <li><a href="?page=discover" class="active"><span class="nav-icon"><i class="fas fa-star"></i></span> discover </a></li>
            </ul>
        </aside>

        <main class="content">
            <?php
                $page = $_GET['page'] ?? 'dash';
                // Updated the list of allowed pages
                $allowed_pages = ['dash', 'profile', 'discover', 'tripplanner', 'wishlist','discover'];
                if (in_array($page, $allowed_pages)) {
                    // Ensure the file exists before including it
                    if (file_exists("pages/$page.php")) {
                        include "pages/$page.php";
                    } else {
                        // Optional: show a 404 or default page if the file is missing
                        echo "<h2>Page not found</h2><p>The requested page could not be found.</p>";
                    }
                } else {
                    // If the page is not in the allowed list, default to the dashboard
                    include "pages/dash.php";
                }
            ?>
        </main>
    </div>

    <!-- Leaflet JavaScript -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
     integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
     crossorigin=""></script>

    
   <script src="../js/dash.js"></script>
</body>
</html>
