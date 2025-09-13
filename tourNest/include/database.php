<?php


// --- DATABASE  ---
$host="localhost";
$dbname="tour-nest";
$username="root";
$password= "";

// ---  MYSQLI CONNECTION ---
$conn = new mysqli($host, $username, $password, $dbname);

// Checkin for connection errors
if ($conn->connect_error) {
    
    error_log("Database Connection Failed: " . $conn->connect_error);
    die("A connection error occurred. Please try again later.");
}


function createAllTables(mysqli $conn) {
    $queries = [
        // Users Table
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(255) NOT NULL,
            email VARCHAR(255) UNIQUE NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            profile_picture VARCHAR(255) DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )",

        // Tours Table
        "CREATE TABLE IF NOT EXISTS tours (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            price DECIMAL(10, 2) NOT NULL,
            duration VARCHAR(100),
            location VARCHAR(255),
            max_participants INT DEFAULT 20,
            user_id INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        )",

        // Bookings Table
        "CREATE TABLE IF NOT EXISTS bookings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            tour_id INT NOT NULL,
            booking_date DATE NOT NULL,
            participants INT DEFAULT 1,
            total_price DECIMAL(10, 2) NOT NULL,
            status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (tour_id) REFERENCES tours(id) ON DELETE CASCADE
        )",

        // Reviews Table 
        "CREATE TABLE IF NOT EXISTS reviews (
            id INT AUTO_INCREMENT PRIMARY KEY,
            tour_id INT NOT NULL,
            user_id INT NOT NULL,
            rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
            comment TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (tour_id) REFERENCES tours(id) ON DELETE CASCADE
        )",
        
        // Likes Table 
        "CREATE TABLE IF NOT EXISTS likes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            tour_id INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY (user_id, tour_id),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (tour_id) REFERENCES tours(id) ON DELETE CASCADE
        )",

        // User Photos Table
        "CREATE TABLE IF NOT EXISTS user_photos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            url VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )",

        // Favorites Table 
        "CREATE TABLE IF NOT EXISTS favorites (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            tour_id INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY (user_id, tour_id),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (tour_id) REFERENCES tours(id) ON DELETE CASCADE
        )",
        
        
        // User Wishlist Table
        "CREATE TABLE IF NOT EXISTS user_wishlist (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            place_name VARCHAR(255) NOT NULL,
            location VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )",

        // Tips Table 
        "CREATE TABLE IF NOT EXISTS tips (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            content TEXT NOT NULL,
            category VARCHAR(100),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        "CREATE TABLE IF NOT EXISTS trips (
          id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
          name varchar(255) NOT NULL,
          start_date date NOT NULL,
          created_at timestamp NOT NULL DEFAULT current_timestamp(),
          activities longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(activities)),
          created_by int(11) DEFAULT NULL,
          end_date date DEFAULT NULL,
          description text DEFAULT NULL
        )",
        "CREATE TABLE IF NOT EXISTS activities (
          id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
          trip_id int(11) NOT NULL,
          activity_name varchar(255) NOT NULL
        )"
    ];

    // Execute each query
    foreach ($queries as $sql) {
        if (!$conn->query($sql)) {
            error_log("Error creating table: " . $conn->error);
        }
    }
}


function seedTips(mysqli $conn) {
    // First, check if tips already exist to prevent re-seeding
    $result = $conn->query("SELECT id FROM tips LIMIT 1");
    if ($result && $result->num_rows > 0) {
        return; // Tips table is not empty, so we exit the function.
    }

    
    $tips = [
        ['Packing Light', 'Roll your clothes instead of folding them to save space in your luggage. Only pack essentials to avoid heavy bags.', 'Packing'],
        ['Stay Hydrated', 'Always carry a reusable water bottle. Staying hydrated is crucial, especially in warm climates or when you are walking a lot.', 'Health & Safety'],
        ['Learn Basic Phrases', 'Learning a few basic phrases in the local language like "Hello", "Thank You", and "Goodbye" can go a long way with locals.', 'Culture & Etiquette'],
        ['Inform Your Bank', 'Let your bank and credit card companies know about your travel plans to avoid your cards being blocked for suspicious activity.', 'Finance'],
        ['Get Travel Insurance', 'Never travel without insurance. It protects you from unforeseen events like medical emergencies, trip cancellations, or lost luggage.', 'Safety'],
        ['Digital & Physical Copies', 'Keep digital copies of your important documents (passport, visa, ID) in cloud storage, and have physical photocopies as well.', 'Safety'],
        ['Use Public Transport', 'Using local buses, trains, or subways is often the most affordable and authentic way to get around a new city.', 'Budgeting'],
        ['Eat Where Locals Eat', 'Avoid tourist-trap restaurants. Eat where the locals eat to experience authentic cuisine and save money.', 'Food & Drink'],
        ['Be Aware of Surroundings', 'Always be mindful of your belongings and surroundings, especially in crowded places, to avoid pickpockets.', 'Safety'],
        ['Pack a Portable Charger', 'A power bank is a lifesaver for keeping your phone and other electronics charged on the go for navigation and photos.', 'Packing'],
        ['Be Flexible with Plans', 'Sometimes the best experiences are the unplanned ones. Do not overschedule your itinerary; leave room for spontaneous adventures.', 'General'],
        ['Respect Local Customs', 'Research and respect the local customs, traditions, and dress codes, especially when visiting religious sites.', 'Culture & Etiquette'],
        ['Download Offline Maps', 'Download maps of your destination on your phone so you can navigate without needing a constant internet connection.', 'Technology'],
        ['Ask Locals for Tips', 'Locals can give you the best recommendations for restaurants, attractions, and hidden gems that are not in the guidebooks.', 'General'],
        ['Check Visa Requirements', 'Well in advance of your trip, check if you need a visa for your destination country and allow ample time for the application process.', 'Planning'],
        ['Pack a Basic First-Aid Kit', 'Carry a small kit with essentials like band-aids, pain relievers, antiseptic wipes, and any personal medications.', 'Health & Safety'],
        ['Wake Up Early', 'Start your day early to visit popular attractions before the crowds arrive and to enjoy the magical morning light for photos.', 'General'],
        ['Try Street Food Carefully', 'Street food can be delicious, but choose vendors that are busy and look clean to minimize any health risks.', 'Food & Drink']
    ];

    // Prepare the SQL statement to prevent SQL injection
    $sql = "INSERT INTO tips (title, content, category) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);

    // Check if statement was prepared successfully
    if (!$stmt) {
        error_log("Error preparing statement for tips seeding: " . $conn->error);
        return;
    }

    // Bind parameters and execute for each tip
    foreach ($tips as $tip) {
        // sss indicates three string parameters
        $stmt->bind_param("sss", $tip[0], $tip[1], $tip[2]);
        if (!$stmt->execute()) {
            error_log("Error inserting tip '{$tip[0]}': " . $stmt->error);
        }
    }

    // Close the statement
    $stmt->close();
}


// --- RUN THE TABLE CREATION AND SEEDING FUNCTIONS ---
createAllTables($conn);
seedTips($conn); // This will add the tips after creating the tables


return $conn;
?>
