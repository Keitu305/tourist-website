<?php
session_start();

$loggedInUserName = $_SESSION['username'] ?? 'Guest'; 
$islogged = false;
if (isset($_SESSION['user_id'])) {
    $islogged = true;
}

?>
  <!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./dashboard/dashstyle.css">
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
     integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
     crossorigin=""/>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../tourNest/css/dashstyle.css">
    <title>Document</title>
    <style> 
    .header {
    background: linear-gradient(135deg, #3264d8 0%, #b4c3e2 100%);
    padding: 1rem 0;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    position: relative; 
}

.nav-container {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 2rem;
}

.logo {
    color: white;
    font-size: 2rem;
    font-weight: 700;
    text-decoration: none;
    background: linear-gradient(45deg, #fbbf24, #f59e0b);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.nav-links {
    display: flex;
    list-style: none;
    gap: 2rem;
}

.nav-links a {
    color: white;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    padding: 0.5rem 1rem;
    border-radius: 8px;
}

.nav-links a:hover {
    background: rgba(255,255,255,0.1);
    transform: translateY(-2px);
}

.nav-links a.active { /* Style for the current active page link */
    background: rgba(255,255,255,0.2);
    font-weight: 600;
}
.auth-buttons {
    display: flex;
    gap: 1rem;
}

.btn {
    color: white;
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 25px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
    text-align: center;
}

.btn-outline {
    background: transparent;
    color: white;
    border: 2px solid white;
}

.btn-outline:hover {
    background: white;
    color: #dee1e7;
    transform: translateY(-2px);
}
</style>
  </head>
  <body>
        <header class="header">
        <nav class="nav-container">
          <a href="#" class="logo">tournest</a>
         
                <a href="index.php" class="btn">Home</a>
                <a href="about.html" class="btn">About</a>
                <a href="contact.html" class="btn">Contact</a>
                <a href="discover.php" class="btn">Discover</a>
                        
           <?php
    
          if($islogged):              
           ?>
               <a href="  ./dashboard/index.php" class="btn">Dashboard</a>
          <a href="./auth/logout.php" class="btn">Logout</a>
          <?php else: ?>
       <a href="./auth/loginform.php" class="btn">Login</a>
        <a href="./auth/signup.html" class="btn">signup</a>
<?php endif;?>
        </nav>
    </header>
            <section>

       
         

            <section class="feature-grid fade-in">
                
                <div class="feature-card" data-feature="restaurant">
                    <div class="feature-icon restaurants"><i class="fas fa-utensils"></i></div>
                    <div class="feature-label">Restaurants</div>
                </div>
                <div class="feature-card" data-feature="gas_station">
                    <div class="feature-icon fuel"><i class="fas fa-gas-pump"></i></div>
                    <div class="feature-label">Fuel Stations</div>
                </div>
                <div class="feature-card" data-feature="lodging">
                    <div class="feature-icon lodging"><i class="fas fa-hotel"></i></div>
                    <div class="feature-label">Accommodations</div>
                </div>
                <div class="feature-card" data-feature="tourist_attraction">
                    <div class="feature-icon attractions"><i class="fas fa-binoculars"></i></div>
                    <div class="feature-label">Local Attractions</div>
                </div>
                <div class="feature-card" data-feature="shopping_mall">
                    <div class="feature-icon shopping"><i class="fas fa-shopping-bag"></i></div>
                    <div class="feature-label">Shopping Centres</div>
                </div>
                <div class="feature-card" data-feature="bank">
                    <div class="feature-icon banks"><i class="fas fa-university"></i></div>
                    <div class="feature-label">Banks</div>
                </div>
                <div class="feature-card" data-feature="hospital">
                    <div class="feature-icon hospitals"><i class="fas fa-hospital"></i></div>
                    <div class="feature-label">Hospitals</div>
                </div>
                <div class="feature-card" data-feature="school">
                    <div class="feature-icon schools"><i class="fas fa-graduation-cap"></i></div>
                    <div class="feature-label">Schools</div>
                </div>
            </section>

            <section class="map-container fade-in">
                <div class="section-header">
                    <h3 class="section-title">Explore on Map</h3>
                    
                    <a href="#" id="view-full-map-btn" class="view-all-btn">View Full Map</a>
                </div>
                
                <div class="map-wrapper">
                    
                    <div id="search-results" class="search-results-panel" style="display: none;">
                        <div class="results-header">
                            <h4 id="results-title">Search Results</h4>
                            <button id="close-results" class="close-btn">&times;</button>
                        </div>
                        <div id="results-list" class="results-list">
                            
                        </div>
                    </div>
                    
                    
                    <div id="map" class="map-section">
                    </div>
                </div>
            </section>
<!-- i need to show more tips, basically extend or reveal the tips below using javascript, initially show 3, then clicking more tips shows all of them -->
     <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
     integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
     crossorigin=""></script>

 <script src="./dashboard/dash.js"></script>
  </body>
  </html>




