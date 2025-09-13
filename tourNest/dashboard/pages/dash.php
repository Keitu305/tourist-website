<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/loginform.php");
    exit;
}
$loggedInUserName = $_SESSION['username'] ?? 'Guest'; 

?>
        <section>

       
            <section class="welcome-section fade-in">
         
                
                <div class="welcome-content">
                    
                    <h2>Hello, <?php echo htmlspecialchars($loggedInUserName); ?>! <i class="fas fa-hand-sparkles"></i></h2>
                    <p>Where would you like to explore today? Your next adventure awaits!</p>
                </div>
            </section>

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
          
<!-- TourNest Travel Tips -->
<div class="tips-container fade-in">
    <h3>Travel Tips for TourNest Users</h3>
    <ul id="tips-list">
        <li>Plan your trip early to get the best deals on accommodations.</li>
        <li>Check local weather forecasts before booking activities.</li>
        <li>Read reviews and ratings from other TourNest travelers.</li>
        <li style="display: none;">Save important locations offline in case of no internet.</li>
        <li style="display: none;">Compare transportation options for cost and convenience.</li>
        <li style="display: none;">Take advantage of TourNest’s interactive maps to explore hidden gems.</li>
    </ul>
    <button id="toggle-tips">Show More Tips</button>
</div>


<script>
            document.addEventListener("DOMContentLoaded", function () {
    const tipsList = document.querySelectorAll('#tips-list li');
    const toggleBtn = document.getElementById('toggle-tips');
    let showingAll = false;

    toggleBtn.addEventListener('click', () => {
        if (!showingAll) {
            tipsList.forEach(tip => tip.style.display = 'list-item');
            toggleBtn.textContent = 'Show Less Tips';
            showingAll = true;
        } else {
            tipsList.forEach((tip, index) => {
                tip.style.display = index < 3 ? 'list-item' : 'none';
            });
            toggleBtn.textContent = 'Show More Tips';
            showingAll = false;
        }
    });
});
</script>
 </section>
