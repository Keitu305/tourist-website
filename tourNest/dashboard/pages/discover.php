<?php
// discover.php - TourNest Discovery Page with Simplified Filtering

require_once __DIR__ . '/../../include/database.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
$tours;
//Get selected category from URL parameter [cite: 13]
$search= isset($_GET['search'])?  
trim($_GET['search']) : '' ;

 if ($search){
   
    $stmt= $pdo-> prepare("SELECT * FROM tours WHERE name LIKE :nameSearch OR category LIKE :categorySearch");
    $stmt-> execute([
        'nameSearch' => "%$search%",
         'categorySearch' => "%$search%"
    ]);
    $tours = $stmt->fetchAll(PDO::FETCH_ASSOC);
 } else {
    $toursQuery = "SELECT * FROM tours ORDER BY created_at DESC"; 
    $toursStmt = $pdo->prepare($toursQuery);
    $toursStmt->execute();
     $tours = $toursStmt->fetchAll(PDO::FETCH_ASSOC); 
 }


// Step 1: Get all categories for filter dropdown [cite: 15]
$categoryQuery = "SELECT DISTINCT category FROM tours WHERE category IS NOT NULL AND category != ''";
$categoryStmt = $pdo->prepare($categoryQuery); 
$categoryStmt->execute(); 
$categories = $categoryStmt->fetchAll(PDO::FETCH_ASSOC); 
$selectedCategory= isset($_POST['category'])?  
trim($_POST['category']) : '' ;
// Step 2: Get tours based on selected category [cite: 20]
if (!empty($selectedCategory)  ) { 
    $toursQuery = "SELECT * FROM tours WHERE category = :category ORDER BY created_at DESC"; 
    $toursStmt = $pdo->prepare($toursQuery); 
    $toursStmt->bindParam(':category', $selectedCategory);
    $toursStmt->execute(); 
    $tours = $toursStmt->fetchAll(PDO::FETCH_ASSOC); 
} else if(!empty($selectedCategory)&&!$search ) {
    // Get all tours if no category selected 
    $toursQuery = "SELECT * FROM tours ORDER BY created_at DESC"; 
    $toursStmt = $pdo->prepare($toursQuery);
    $toursStmt->execute();
     $tours = $toursStmt->fetchAll(PDO::FETCH_ASSOC); 
   
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discover Tours - TourNest</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            color: #333;
            padding-top: 80px; /* Space for fixed header */
            min-height: 100vh;
        }

        /* Fixed Header */
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            backdrop-filter: blur(10px);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            height: 70px;
        }

        .logo {
            color: white;
            font-size: 1.8rem;
            font-weight: 700;
            text-decoration: none;
            background: linear-gradient(45deg, #fbbf24, #f59e0b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 1.5rem;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            position: relative;
        }

        .nav-links a:hover {
            background: rgba(255,255,255,0.1);
            transform: translateY(-2px);
        }

        .nav-links a.active {
            background: rgba(255,255,255,0.2);
            font-weight: 600;
        }

        /* Main Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Smaller, nicer page header */
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            text-align: center;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: rotate(45deg);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }

        .page-header h1 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 1;
        }

        .page-header p {
            font-size: 1rem;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        /* Search Section */
        .search-section {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .search-form {
            display: flex;
            gap: 1rem;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
        }

        .search-input {
            flex: 1;
            min-width: 250px;
            padding: 0.75rem 1rem;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
        }

        .search-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .filter-select {
            padding: 0.75rem 1rem;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 1rem;
            min-width: 180px;
            background: white;
            transition: all 0.3s ease;
        }

        .filter-select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(245, 87, 108, 0.3);
        }

        /* Results Section */
        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .results-count {
            color: #6b7280;
            font-size: 1rem;
            font-weight: 500;
        }

        .sort-options {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .sort-btn {
            padding: 0.5rem 1rem;
            border: 2px solid #e1e5e9;
            background: white;
            border-radius: 8px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .sort-btn.active, .sort-btn:hover {
            border-color: #667eea;
            background: #667eea;
            color: white;
        }

        /* Tours Grid */
        .tours-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }

        .tour-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            cursor: pointer;
            border: 1px solid rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
        }

        .tour-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .tour-image {
            position: relative;
            width: 100%;
            height: 220px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.9rem;
            overflow: hidden;
        }

        .tour-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .tour-card:hover .tour-image img {
            transform: scale(1.05);
        }

        .like-btn {
            position: absolute;
            top: 12px;
            right: 12px;
            background: rgba(0, 0, 0, 0.4);
            border: none;
            color: white;
            cursor: pointer;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .like-btn:hover {
            background: rgba(0, 0, 0, 0.7);
            transform: scale(1.1);
        }

        .like-btn.liked {
            background: #e74c3c;
            color: white;
        }

        .tour-content {
            padding: 1.5rem;
        }

        .tour-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 0.75rem;
            line-height: 1.4;
        }

        .tour-category {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-block;
            margin-bottom: 0.75rem;
        }

        .tour-description {
            color: #6b7280;
            line-height: 1.6;
            margin-bottom: 1rem;
            display: -webkit-box;
          
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .tour-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.9rem;
            color: #9ca3af;
            border-top: 1px solid #f3f4f6;
            padding-top: 1rem;
        }

        .no-tours {
            text-align: center;
            padding: 4rem 2rem;
            color: #6b7280;
            grid-column: 1 / -1;
        }

        .no-tours i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: #d1d5db;
        }

        .no-tours h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: #374151;
        }

        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            body {
                padding-top: 70px;
            }

            .nav-container {
                padding: 0.75rem 1rem;
            }

            .logo {
                font-size: 1.5rem;
            }

            .nav-links {
                gap: 0.75rem;
            }

            .nav-links a {
                padding: 0.375rem 0.75rem;
                font-size: 0.9rem;
            }

            .container {
                padding: 1rem;
            }

            .page-header {
                padding: 1.5rem;
            }

            .page-header h1 {
                font-size: 1.5rem;
            }

            .search-form {
                flex-direction: column;
                gap: 1rem;
            }

            .search-input,
            .filter-select {
                width: 100%;
                min-width: unset;
            }

            .tours-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .results-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .sort-options {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .nav-links {
                display: none; /* Hide nav links on very small screens */
            }

            .page-header {
                padding: 1rem;
            }

            .search-section {
                padding: 1rem;
            }

            .tour-content {
                padding: 1rem;
            }
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Fixed Header -->
    <header class="header">
        <div class="nav-container">
            <a href="#" class="logo">TourNest</a>
            <nav>
                <ul class="nav-links">
                    <li><a href="#" class="active">Discover</a></li>
                    <li><a href="#">My Tours</a></li>
                    <li><a href="#">Favorites</a></li>
                    <li><a href="#">Profile</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h1><i class="fas fa-compass"></i> Discover Amazing Tours</h1>
            <p>Explore our curated collection of tours and find your perfect adventure</p>
        </div>

        <!-- Search and Filter Section -->
        <div class="search-section">
            <form method="POST" action="" class="search-form">
                <input type="text" name="search" class="search-input" placeholder="Search tours..." value="<?= htmlspecialchars($search) ?>">
                <select name="category" class="filter-select">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= htmlspecialchars($category['category']) ?>"
                            <?= $selectedCategory === $category['category'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($category['category']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Search
                </button>
                <?php if (!empty($selectedCategory)): ?>
                    <a href="discover.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Clear
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Results Header -->
        <div class="results-header">
            <div class="results-count">
                <?php
                $totalTours = count($tours);
                if (!empty($selectedCategory)) {
                    echo "<i class='fas fa-filter'></i> Found {$totalTours} tours in '{$selectedCategory}' category";
                } elseif (!empty($search)) {
                    echo "<i class='fas fa-search'></i> Found {$totalTours} tours for '{$search}'";
                } else {
                    echo "<i class='fas fa-list'></i> Showing all {$totalTours} tours";
                }
                ?>
            </div>
            <div class="sort-options">
                <span style="color: #6b7280; font-size: 0.9rem; margin-right: 0.5rem;">Sort by:</span>
                <button class="sort-btn active">Latest</button>
                <button class="sort-btn">Popular</button>
                <button class="sort-btn">A-Z</button>
            </div>
        </div>
        
        <!-- Tours Grid -->
        <div class="tours-grid">
            <?php if (empty($tours)): ?>
                <div class="no-tours">
                    <i class="fas fa-search"></i>
                    <h3>No tours found</h3>
                    <p>Try adjusting your search criteria or check back later for new tours.</p>
                </div>
            <?php else: ?>
                <?php foreach ($tours as $tour): ?>
                    <div class="tour-card" data-tour-id="<?= $tour['id'] ?>">
                        <div class="tour-image">
                            <button class="like-btn" data-tour-id="<?= $tour['id'] ?>">
                                <i class="far fa-heart"></i>
                            </button>
                            <?php if (!empty($tour['image_url'])): ?>
                                <img src="<?= htmlspecialchars($tour['image_url']) ?>" alt="<?= htmlspecialchars($tour['name']) ?>" onerror="this.parentElement.innerHTML='<span><i class=\'fas fa-image\'></i><br>No Image Available</span>'">
                            <?php else: ?>
                                <span><i class="fas fa-image"></i><br>No Image Available</span>
                            <?php endif; ?>
                        </div>
                        <div class="tour-content">
                            <h3 class="tour-title"><?= htmlspecialchars($tour['title']) ?></h3>
                            <?php if (!empty($tour['category'])): ?>
                                <span class="tour-category">
                                    <i class="fas fa-tag"></i> <?= htmlspecialchars($tour['category']) ?>
                                </span>
                            <?php endif; ?>
                            <p class="tour-description">
                                <?= htmlspecialchars($tour['description']) ?>
                            </p>
                            <div class="tour-meta">
                                <span><i class="fas fa-clock"></i> Recently added</span>
                                <span><i class="fas fa-eye"></i> View Details</span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Like button functionality
            const likeButtons = document.querySelectorAll('.like-btn');
            likeButtons.forEach(button => {
                button.addEventListener('click', function(event) {
                    event.stopPropagation();
                    
                    const tourId = this.dataset.tourId;
                    console.log(`Liked tour ID: ${tourId}`);
                    
                    // Toggle the 'liked' class for visual feedback
                    this.classList.toggle('liked');
                    
                    // Toggle the heart icon style
                    const icon = this.querySelector('i');
                    icon.classList.toggle('far');
                    icon.classList.toggle('fas');

                    // Add a subtle animation
                    this.style.transform = 'scale(1.2)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1)';
                    }, 150);

                    // Here you would send an AJAX request to save the like
                });
            });

            // Tour card click functionality
            const tourCards = document.querySelectorAll('.tour-card');
            tourCards.forEach(card => {
                card.addEventListener('click', function() {
                    const tourId = this.dataset.tourId;
                    window.location.href = 'pages/tour_details.php?id=' + tourId; 
                });
            });

            // Sort functionality
            const sortButtons = document.querySelectorAll('.sort-btn');
            sortButtons.forEach(button => {
                button.addEventListener('click', function() {
                    sortButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Add sorting logic here
                    const sortType = this.textContent.toLowerCase();
                    console.log(`Sorting by: ${sortType}`);
                });
            });

            // Search input enhancement
            const searchInput = document.querySelector('.search-input');
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    // Add debounced search functionality here
                });
            }

            // Add smooth scrolling for better UX
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    document.querySelector(this.getAttribute('href')).scrollIntoView({
                        behavior: 'smooth'
                    });
                });
            });
        });

        // Add scroll effect for header
        window.addEventListener('scroll', function() {
            const header = document.querySelector('.header');
            if (window.scrollY > 100) {
                header.style.background = 'linear-gradient(135deg, rgba(102, 126, 234, 0.95) 0%, rgba(118, 75, 162, 0.95) 100%)';
                header.style.backdropFilter = 'blur(20px)';
            } else {
                header.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
                header.style.backdropFilter = 'blur(10px)';
            }
        });
    </script>
</body>
</html>