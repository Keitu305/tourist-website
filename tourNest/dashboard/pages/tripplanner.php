<?php
ob_start();
include '../include/database.php';

// Enhanced function to fetch 10-day Bulawayo weather forecast
function getBulawayoWeatherForecast() {
    $apiKey = "485112ee80ec4978a2e211937251209"; // Your WeatherAPI key
    $city = "Bulawayo,Zimbabwe";
    
    // WeatherAPI forecast endpoint (supports up to 10 days on paid plans, 3 days on free)
    $url = "http://api.weatherapi.com/v1/forecast.json?key={$apiKey}&q={$city}&days=10&aqi=no&alerts=no";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_USERAGENT, 'TourNest/1.0');
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response && $httpCode == 200) {
        $data = json_decode($response, true);
        if (isset($data['forecast'])) {
            return $data;
        }
    }
    
    // Fallback: Try OpenWeatherMap One Call API for 7-day forecast
    $openWeatherKey = "your_openweather_key_here"; // Replace with actual OpenWeatherMap key
    $lat = "-20.1700"; // Bulawayo latitude
    $lon = "28.5700";  // Bulawayo longitude
    $openWeatherUrl = "https://api.openweathermap.org/data/2.5/onecall?lat={$lat}&lon={$lon}&appid={$openWeatherKey}&units=metric&exclude=minutely,hourly,alerts";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $openWeatherUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response && $httpCode == 200) {
        return json_decode($response, true);
    }
    
    return null;
}

// Fetch weather forecast
$weatherForecast = getBulawayoWeatherForecast();

// Function to get weather icon class based on condition
function getWeatherIcon($condition) {
    $condition = strtolower($condition);
    
    if (strpos($condition, 'sunny') !== false || strpos($condition, 'clear') !== false) {
        return 'fas fa-sun';
    } elseif (strpos($condition, 'cloud') !== false) {
        return 'fas fa-cloud';
    } elseif (strpos($condition, 'rain') !== false || strpos($condition, 'shower') !== false) {
        return 'fas fa-cloud-rain';
    } elseif (strpos($condition, 'thunder') !== false) {
        return 'fas fa-thunderstorm';
    } elseif (strpos($condition, 'snow') !== false) {
        return 'fas fa-snowflake';
    } elseif (strpos($condition, 'mist') !== false || strpos($condition, 'fog') !== false) {
        return 'fas fa-smog';
    } else {
        return 'fas fa-cloud-sun';
    }
}

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to handle database errors
function handle_db_error($stmt, $conn) {
    $error_message = $conn->error ?: ($stmt ? $stmt->error : 'Unknown statement error');
    die("Database Error: " . $error_message);
    
    if ($stmt) {
        $stmt->close();
    }
    $conn->close();
    exit();
}

// Function to safely redirect
function safe_redirect($url) {
    if (ob_get_length()) {
        ob_clean();
    }
    
    if (!headers_sent()) {
        header("Location: " . $url);
        exit();
    } else {
        echo "<script>window.location.href = '" . $url . "';</script>";
        exit();
    }
}

// Ensure user_id is set in the session before proceeding
if (!isset($_SESSION['user_id'])) {
    die("Error: User is not logged in. Session not found.");
}

$userId = (int) $_SESSION['user_id'];

// [Include all your existing form handling code here - create_trip, delete_trip, etc.]
// ... (keeping the same logic as in your original file)

// Handle new trip creation
if (isset($_POST['create_trip'])) {
    $trip_name = $_POST['trip_name'];
    $description = $_POST['description'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $activities = isset($_POST['activities']) ? $_POST['activities'] : [];

    // Insert trip
    $stmt = $conn->prepare("INSERT INTO trips (created_by, name, description, start_date, end_date) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) handle_db_error($stmt, $conn);

    $stmt->bind_param("issss", $userId, $trip_name, $description, $start_date, $end_date);
    
    if (!$stmt->execute()) {
        handle_db_error($stmt, $conn);
    }

    $trip_id = $conn->insert_id;
    $stmt->close();

    // Insert activities
    if (!empty($activities)) {
        foreach ($activities as $activity) {
            if (!empty(trim($activity['name']))) {
                $stmt = $conn->prepare("INSERT INTO activities (trip_id, activity_name) VALUES (?, ?)");
                if (!$stmt) handle_db_error($stmt, $conn);
                
                $stmt->bind_param("is", $trip_id, $activity['name']);
                
                if (!$stmt->execute()) {
                    handle_db_error($stmt, $conn);
                }
                $stmt->close();
            }
        }
    }
    
    // Redirect to prevent form resubmission on refresh
    safe_redirect('?page=tripplanner');
}

// Handle trip deletion
if (isset($_POST['delete_trip'])) {
    $trip_id = $_POST['trip_id'];

    // Delete activities first (foreign key constraint)
    $stmt = $conn->prepare("DELETE FROM activities WHERE trip_id = ?");
    if (!$stmt) handle_db_error($stmt, $conn);
    $stmt->bind_param("i", $trip_id);
    if (!$stmt->execute()) {
        handle_db_error($stmt, $conn);
    }
    $stmt->close();

    // Delete trip
    $stmt = $conn->prepare("DELETE FROM trips WHERE id = ?");
    if (!$stmt) handle_db_error($stmt, $conn);
    $stmt->bind_param("i", $trip_id);
    if (!$stmt->execute()) {
        handle_db_error($stmt, $conn);
    }
    $stmt->close();
    
    // Redirect to prevent form resubmission on refresh
    safe_redirect('?page=tripplanner');
}

// Handle activity deletion
if (isset($_POST['delete_activity'])) {
    $activity_id = $_POST['activity_id'];

    $stmt = $conn->prepare("DELETE FROM activities WHERE id = ?");
    if (!$stmt) handle_db_error($stmt, $conn);
    $stmt->bind_param("i", $activity_id);
    if (!$stmt->execute()) {
        handle_db_error($stmt, $conn);
    }
    $stmt->close();
    
    // Redirect to prevent form resubmission on refresh
    safe_redirect('?page=tripplanner');
}

// Handle trip update
if (isset($_POST['update_trip'])) {
    $trip_id = $_POST['trip_id'];
    $new_trip_name = $_POST['new_trip_name'];
    $new_description = $_POST['new_description'];
    $new_start_date = $_POST['new_start_date'];
    $new_end_date = $_POST['new_end_date'];

    $stmt = $conn->prepare("UPDATE trips SET name = ?, description = ?, start_date = ?, end_date = ? WHERE id = ?");
    if (!$stmt) handle_db_error($stmt, $conn);
    $stmt->bind_param("ssssi", $new_trip_name, $new_description, $new_start_date, $new_end_date, $trip_id);
    if (!$stmt->execute()) {
        handle_db_error($stmt, $conn);
    }
    $stmt->close();
    
    // Redirect to prevent form resubmission on refresh
    safe_redirect('?page=tripplanner');
}

// Handle new activity addition to existing trip
if (isset($_POST['add_activity'])) {
    $trip_id = $_POST['trip_id'];
    $activity_name = $_POST['activity_name'];

    $stmt = $conn->prepare("INSERT INTO activities (trip_id, activity_name) VALUES (?, ?)");
    if (!$stmt) handle_db_error($stmt, $conn);
    $stmt->bind_param("is", $trip_id, $activity_name);
    if (!$stmt->execute()) {
        handle_db_error($stmt, $conn);
    }
    $stmt->close();
    
    // Redirect to prevent form resubmission on refresh
    safe_redirect('?page=tripplanner');
}

// --- fetchin data for display with sorting ---

// Default sort order
$sort_by = 'start_date';
$order = 'DESC';

// Check for sorting parameters from the URL
if (isset($_GET['sort_by']) && isset($_GET['order'])) {
    $allowed_sort_cols = ['name', 'start_date', 'end_date'];
    $allowed_orders = ['ASC', 'DESC'];

    if (in_array($_GET['sort_by'], $allowed_sort_cols)) {
        $sort_by = $_GET['sort_by'];
    }

    if (in_array(strtoupper($_GET['order']), $allowed_orders) ) {
        $order = strtoupper($_GET['order']);
    }
}

// Fetching all trips with the dynamic sorting
$sql = "SELECT t.id AS trip_id, t.name AS trip_name, t.description, t.start_date, t.end_date, 
               a.id AS activity_id, a.activity_name
        FROM trips t
        LEFT JOIN activities a ON t.id = a.trip_id
        WHERE t.created_by = ?
        ORDER BY t.{$sort_by} {$order}, a.id ASC";

$stmt = $conn->prepare($sql);
if (!$stmt) handle_db_error($stmt, $conn);
$stmt->bind_param("i", $userId);
if (!$stmt->execute()) {
    handle_db_error($stmt, $conn);
}
$result = $stmt->get_result();

$trips = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $trip_id = $row['trip_id'];
        
        // Initializing trip details if not set
        if (!isset($trips[$trip_id])) {
            $trips[$trip_id] = [
                'id' => $trip_id,
                'name' => $row['trip_name'],
                'description' => $row['description'],
                'start_date' => $row['start_date'],
                'end_date' => $row['end_date'],
                'activities' => []
            ];
        }

        // Add activity if it exists
        if ($row['activity_id']) {
            $trips[$trip_id]['activities'][] = [
                'id' => $row['activity_id'],
                'name' => $row['activity_name']
            ];
        }
    }
}
$stmt->close();

// [Include all your existing trip fetching and sorting code here]
// ... (keeping the same logic as in your original file)

ob_end_flush();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trip Planner - TourNest</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* [Include all your existing CSS here] */
     
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            color: #333;
            padding-top: 80px;
            min-height: 100vh;
        }

        /* Fixed Header - Same as discover page */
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
        }

        .nav-links a:hover {
            background: rgba(255,255,255,0.1);
            transform: translateY(-2px);
        }

        .nav-links a.active {
            background: rgba(255,255,255,0.2);
            font-weight: 600;
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1.5rem;
        }

        /* Compact Page Header */
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .page-header h1 {
            font-size: 1.75rem;
            margin-bottom: 0.5rem;
        }

        .page-header p {
            font-size: 0.95rem;
            opacity: 0.9;
        }

        /* Weather Widget - Enhanced */
        .weather-widget {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            padding: 1.2rem;
            border-radius: 12px;
            text-align: center;
            margin: 1.5rem 0;
            font-size: 0.95rem;
            box-shadow: 0 4px 20px rgba(79, 172, 254, 0.3);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .weather-widget .weather-info {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .weather-widget .weather-temp {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .weather-widget .weather-desc {
            text-transform: capitalize;
            opacity: 0.9;
        }

        .weather-error {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
            padding: 1rem;
            border-radius: 10px;
            text-align: center;
            margin: 1.5rem 0;
            font-size: 0.9rem;
        }

        /* Compact Create Trip Section */
        .create-trip-section {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border-left: 4px solid #667eea;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 1rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.4rem;
        }

        .form-input {
            padding: 0.6rem 0.8rem;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            background: white;
        }

        .form-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        textarea.form-input {
            resize: vertical;
            min-height: 60px;
        }

        /* Activities Section in Form */
        .activities-container {
            margin-bottom: 1rem;
        }

        .activities-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.75rem;
        }

        .activity-row {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
            align-items: center;
        }

        .activity-input {
            flex: 1;
            padding: 0.5rem 0.7rem;
            border: 2px solid #e5e7eb;
            border-radius: 6px;
            font-size: 0.85rem;
        }

        /* Buttons */
        .btn {
            padding: 0.6rem 1rem;
            border: none;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            justify-content: center;
        }

        .btn-small {
            padding: 0.4rem 0.7rem;
            font-size: 0.75rem;
        }

        .btn-large {
            padding: 0.8rem 1.5rem;
            font-size: 0.9rem;
            width: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
        }

        .btn-info {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
        }

        .btn-info:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        }

        /* Sort Controls */
        .sort-controls {
            background: white;
            padding: 1rem 1.5rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .sort-label {
            font-size: 0.9rem;
            font-weight: 600;
            color: #374151;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .sort-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .sort-btn {
            padding: 0.5rem 1rem;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            text-decoration: none;
            color: #64748b;
            font-size: 0.8rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .sort-btn:hover {
            background: #667eea;
            color: white;
            transform: translateY(-1px);
        }

        /* Trips Grid - Improved Layout */
        .trips-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.2rem;
        }

        .trip-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border: 1px solid rgba(0,0,0,0.05);
        }

        .trip-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }

        /* Trip Header */
        .trip-header {
            padding: 1.2rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .trip-info h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.4rem;
        }

        .trip-info p {
            font-size: 0.85rem;
            color: #64748b;
            line-height: 1.4;
            margin-bottom: 0.8rem;
        }

        /* Compact Date Badges */
        .trip-dates {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
            margin-bottom: 0.8rem;
        }

        .date-badge {
            font-size: 0.7rem;
            padding: 0.25rem 0.6rem;
            border-radius: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .badge-start {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        .badge-end {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
        }

        .badge-duration {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: white;
        }

        .trip-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 0.8rem;
        }

        /* Edit Form */
        .edit-form {
            padding: 1rem;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
        }

        .edit-form.hidden {
            display: none;
        }

        /* Activities Section */
        .activities-section {
            padding: 1rem 1.2rem;
        }

        .activities-section .activities-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.8rem;
        }

        .activities-section h4 {
            font-size: 0.95rem;
            font-weight: 600;
            color: #374151;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .add-activity-form {
            background: #f8fafc;
            padding: 0.8rem;
            border-radius: 8px;
            margin-bottom: 0.8rem;
        }

        .add-activity-form.hidden {
            display: none;
        }

        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }

        .activity-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.6rem;
            background: #f1f5f9;
            border-radius: 6px;
            font-size: 0.85rem;
        }

        .activity-name {
            flex: 1;
            color: #374151;
            font-weight: 500;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: #6b7280;
            grid-column: 1 / -1;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #d1d5db;
        }

        .empty-state h3 {
            font-size: 1.25rem;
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

            .container {
                padding: 1rem;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .trips-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .sort-controls {
                flex-direction: column;
                align-items: stretch;
            }

            .sort-buttons {
                justify-content: center;
            }

            .trip-actions {
                flex-direction: column;
            }

            .trip-dates {
                justify-content: center;
            }

            .weather-widget .weather-info {
                flex-direction: column;
                gap: 0.5rem;
            }
        }

        @media (max-width: 480px) {
            .nav-links {
                display: none;
            }

            .page-header {
                padding: 1rem;
            }

            .create-trip-section {
                padding: 1rem;
            }

            .trip-header {
                padding: 1rem;
            }

            .activities-section {
                padding: 1rem;
            }
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            color: #333;
            padding-top: 80px;
            min-height: 100vh;
        }

        /* Enhanced Weather Forecast Widget */
        .weather-forecast-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            padding: 1.5rem;
            margin: 1.5rem 0;
            box-shadow: 0 8px 30px rgba(102, 126, 234, 0.3);
            color: white;
        }

        .weather-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .weather-location {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .weather-current {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .current-temp {
            font-size: 2rem;
            font-weight: bold;
        }

        .current-desc {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        /* 10-Day Forecast Grid */
        .forecast-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 0.8rem;
            margin-top: 1rem;
        }

        .forecast-day {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 1rem 0.8rem;
            text-align: center;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        .forecast-day:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }

        .forecast-date {
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            opacity: 0.8;
        }

        .forecast-icon {
            font-size: 1.5rem;
            margin: 0.5rem 0;
            color: #fbbf24;
        }

        .forecast-temps {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 0.5rem 0;
        }

        .temp-high {
            font-weight: bold;
            font-size: 0.9rem;
        }

        .temp-low {
            font-size: 0.8rem;
            opacity: 0.7;
        }

        .forecast-desc {
            font-size: 0.7rem;
            opacity: 0.8;
            line-height: 1.2;
        }

        .forecast-details {
            margin-top: 0.5rem;
            font-size: 0.65rem;
            opacity: 0.7;
        }

        /* Weather error state */
        .weather-error {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
            padding: 1rem;
            border-radius: 10px;
            text-align: center;
            margin: 1.5rem 0;
            font-size: 0.9rem;
        }

        /* Mobile responsiveness for weather */
        @media (max-width: 768px) {
            .forecast-grid {
                grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
                gap: 0.6rem;
            }

            .forecast-day {
                padding: 0.8rem 0.6rem;
            }

            .weather-header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .weather-current {
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .forecast-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .weather-forecast-container {
                padding: 1rem;
            }
        }

        /* Loading state for weather */
        .weather-loading {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem;
            color: white;
        }

        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-right: 0.5rem;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- [Include your existing header] -->

    <div class="container">
        <!-- [Include your existing page header] -->
    <div class="page-header">
            <h1><i class="fas fa-route"></i> Trip Planner</h1>
            <p>Plan your perfect adventures with ease</p>
        </div>
        <!-- [Include your existing create trip section] -->
  <div class="create-trip-section">
            <div class="section-title">
                <i class="fas fa-plus-circle"></i>
                Create New Trip
            </div>
            
            <form action="" method="POST" id="tripForm">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" name="start_date" id="start_date" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" name="end_date" id="end_date" class="form-input" required>
                    </div>
                </div>

                <!-- Activities Section -->
                <div class="activities-container">
                    <div class="activities-header">
                        <label class="form-label">Activities</label>
                        <button type="button" onclick="addActivityField()" class="btn btn-success btn-small">
                            <i class="fas fa-plus"></i> Add Activity
                        </button>
                    </div>
                    
                    <div id="activitiesContainer">
                        <div class="activity-row">
                            <input type="text" name="activities[0][name]" placeholder="Activity name" class="activity-input">
                            <button type="button" onclick="removeActivityField(this)" class="btn btn-danger btn-small">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" name="create_trip" class="btn btn-primary btn-large">
                    <i class="fas fa-rocket"></i> Create Trip
                </button>
            </form>
        </div>
        <!-- Enhanced 10-Day Weather Forecast Widget -->
        <?php if ($weatherForecast): ?>
            <div class="weather-forecast-container">
                <div class="weather-header">
                    <div class="weather-location">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Bulawayo, Zimbabwe</span>
                    </div>
                    
                    <?php if (isset($weatherForecast['current'])): ?>
                        <!-- Current weather from WeatherAPI -->
                        <div class="weather-current">
                            <div class="current-temp"><?php echo round($weatherForecast['current']['temp_c']); ?>°C</div>
                            <div>
                                <div class="current-desc"><?php echo $weatherForecast['current']['condition']['text']; ?></div>
                                <div class="current-desc">Feels like <?php echo round($weatherForecast['current']['feelslike_c']); ?>°C</div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="forecast-grid">
                    <?php 
                    $forecastDays = [];
                    
                    // Handle WeatherAPI format
                    if (isset($weatherForecast['forecast']['forecastday'])) {
                        $forecastDays = $weatherForecast['forecast']['forecastday'];
                    }
                    // Handle OpenWeatherMap format
                    elseif (isset($weatherForecast['daily'])) {
                        $forecastDays = $weatherForecast['daily'];
                    }
                    
                    $dayCount = 0;
                    foreach ($forecastDays as $day): 
                        if ($dayCount >= 10) break; // Limit to 10 days
                        
                        // Parse data based on API format
                        if (isset($day['date'])) {
                            // WeatherAPI format
                            $date = $day['date'];
                            $maxTemp = round($day['day']['maxtemp_c']);
                            $minTemp = round($day['day']['mintemp_c']);
                            $condition = $day['day']['condition']['text'];
                            $humidity = $day['day']['avghumidity'];
                            $windSpeed = round($day['day']['maxwind_kph']);
                        } else {
                            // OpenWeatherMap format
                            $date = date('Y-m-d', $day['dt']);
                            $maxTemp = round($day['temp']['max']);
                            $minTemp = round($day['temp']['min']);
                            $condition = $day['weather'][0]['description'];
                            $humidity = $day['humidity'];
                            $windSpeed = round($day['wind_speed'] * 3.6); // Convert m/s to km/h
                        }
                        
                        $dayName = ($dayCount === 0) ? 'Today' : date('D', strtotime($date));
                        $dateFormatted = date('M j', strtotime($date));
                        $icon = getWeatherIcon($condition);
                        $dayCount++;
                    ?>
                        <div class="forecast-day">
                            <div class="forecast-date"><?php echo $dayName; ?></div>
                            <div class="forecast-date" style="opacity: 0.6;"><?php echo $dateFormatted; ?></div>
                            
                            <div class="forecast-icon">
                                <i class="<?php echo $icon; ?>"></i>
                            </div>
                            
                            <div class="forecast-temps">
                                <span class="temp-high"><?php echo $maxTemp; ?>°</span>
                                <span class="temp-low"><?php echo $minTemp; ?>°</span>
                            </div>
                            
                            <div class="forecast-desc"><?php echo ucfirst($condition); ?></div>
                            
                            <div class="forecast-details">
                                <div><i class="fas fa-tint"></i> <?php echo $humidity; ?>%</div>
                                <div><i class="fas fa-wind"></i> <?php echo $windSpeed; ?> km/h</div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="weather-error">
                <i class="fas fa-exclamation-triangle"></i>
                <strong>Weather forecast temporarily unavailable</strong>
                <br><small>Please check your API key or try again later</small>
            </div>
        <?php endif; ?>

        <!-- [Include all your existing trip display code] -->
     <?php if (empty($trips)): ?>
            <div class="empty-state">
                <i class="fas fa-map-marked-alt"></i>
                <h3>No trips planned yet!</h3>
                <p>Start by creating your first adventure above</p>
            </div>
        <?php else: ?>
            <div class="trips-grid">
                <?php foreach ($trips as $trip): ?>
                    <div class="trip-card">
                        
                        <!-- Trip Header -->
                        <div class="trip-header">
                            <div class="trip-info">
                                <h3><?php echo htmlspecialchars($trip['name']); ?></h3>
                                <p><?php echo htmlspecialchars($trip['description']); ?></p>
                                <div class="trip-dates">
                                    <span class="date-badge badge-start">
                                        <i class="fas fa-play"></i>
                                        <?php echo date('M j, Y', strtotime($trip['start_date'])); ?>
                                    </span>
                                    <span class="date-badge badge-end">
                                        <i class="fas fa-flag-checkered"></i>
                                        <?php echo date('M j, Y', strtotime($trip['end_date'])); ?>
                                    </span>
                                    <?php 
                                    $duration = (strtotime($trip['end_date']) - strtotime($trip['start_date'])) / (60 * 60 * 24) + 1;
                                    ?>
                                    <span class="date-badge badge-duration">
                                        <i class="fas fa-clock"></i>
                                        <?php echo $duration; ?> days
                                    </span>
                                </div>
                            </div>
                            
                            <div class="trip-actions">
                                <button onclick="toggleEditForm('edit-trip-<?php echo $trip['id']; ?>')" class="btn btn-info btn-small">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <form action="" method="POST" style="display: inline;"
                                      onsubmit="return confirm('Delete this entire trip? This cannot be undone!');">
                                    <input type="hidden" name="trip_id" value="<?php echo $trip['id']; ?>">
                                    <button type="submit" name="delete_trip" class="btn btn-danger btn-small">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Edit Trip Form (initially hidden) -->
                        <div id="edit-trip-<?php echo $trip['id']; ?>" class="edit-form hidden">
                            <form action="" method="POST">
                                <input type="hidden" name="trip_id" value="<?php echo $trip['id']; ?>">
                                
                                <div class="form-grid">
                                    <div class="form-group">
                                        <label class="form-label">Trip Name</label>
                                        <input type="text" name="new_trip_name" value="<?php echo htmlspecialchars($trip['name']); ?>" class="form-input" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Description</label>
                                        <textarea name="new_description" rows="2" class="form-input" required><?php echo htmlspecialchars($trip['description']); ?></textarea>
                                    </div>
                                </div>
                                
                                <div class="form-grid">
                                    <div class="form-group">
                                        <label class="form-label">Start Date</label>
                                        <input type="date" name="new_start_date" value="<?php echo htmlspecialchars($trip['start_date']); ?>" class="form-input" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">End Date</label>
                                        <input type="date" name="new_end_date" value="<?php echo htmlspecialchars($trip['end_date']); ?>" class="form-input" required>
                                    </div>
                                </div>
                                
                                <button type="submit" name="update_trip" class="btn btn-info btn-large">
                                    <i class="fas fa-save"></i> Save Changes
                                </button>
                            </form>
                        </div>

                        <!-- Activities Section -->
                        <div class="activities-section">
                            <div class="activities-header">
                                <h4>
                                    <i class="fas fa-list-check"></i>
                                    Activities (<?php echo count($trip['activities']); ?>)
                                </h4>
                                <button onclick="toggleAddActivityForm('add-activity-<?php echo $trip['id']; ?>')" class="btn btn-success btn-small">
                                    <i class="fas fa-plus"></i> Add
                                </button>
                            </div>

                            <!-- Add Activity Form (initially hidden) -->
                            <div id="add-activity-<?php echo $trip['id']; ?>" class="add-activity-form hidden">
                                <form action="" method="POST">
                                    <input type="hidden" name="trip_id" value="<?php echo $trip['id']; ?>">
                                    <div class="form-group" style="margin-bottom: 0.8rem;">
                                        <input type="text" name="activity_name" placeholder="Enter activity name..." class="form-input" required>
                                    </div>
                                    <button type="submit" name="add_activity" class="btn btn-success">
                                        <i class="fas fa-plus"></i> Add Activity
                                    </button>
                                </form>
                            </div>

                            <!-- Display Activities -->
                            <?php if (!empty($trip['activities'])): ?>
                                <div class="activity-list">
                                    <?php foreach ($trip['activities'] as $index => $activity): ?>
                                        <div class="activity-item">
                                            <span class="activity-name">
                                                <i class="fas fa-check-circle" style="color: #10b981; margin-right: 0.4rem;"></i>
                                                <?php echo htmlspecialchars($activity['name']); ?>
                                            </span>
                                            <form action="" method="POST" style="display: inline;">
                                                <input type="hidden" name="activity_id" value="<?php echo $activity['id']; ?>">
                                                <button type="submit" name="delete_activity" class="btn btn-danger btn-small"
                                                        onclick="return confirm('Delete this activity?')">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div style="text-align: center; padding: 1.5rem; color: #9ca3af; font-style: italic; font-size: 0.85rem;">
                                    <i class="fas fa-calendar-plus" style="font-size: 1.5rem; margin-bottom: 0.5rem; display: block; color: #d1d5db;"></i>
                                    No activities planned yet
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
    </div>

    <!-- [Include your existing JavaScript] -->

    <script>
        let activityCount = 1;

        function addActivityField() {
            const container = document.getElementById('activitiesContainer');
            const newRow = document.createElement('div');
            newRow.className = 'activity-row';
            newRow.innerHTML = `
                <input type="text" name="activities[${activityCount}][name]" placeholder="Activity name" class="activity-input">
                <button type="button" onclick="removeActivityField(this)" class="btn btn-danger btn-small">
                    <i class="fas fa-trash"></i>
                </button>
            `;
            container.appendChild(newRow);
            activityCount++;
        }

        function removeActivityField(button) {
            const row = button.closest('.activity-row');
            if (document.querySelectorAll('.activity-row').length > 1) {
                row.remove();
            }
        }

        function toggleEditForm(formId) {
            const form = document.getElementById(formId);
            if (form) {
                form.classList.toggle('hidden');
            }
        }

        function toggleAddActivityForm(formId) {
            const form = document.getElementById(formId);
            if (form) {
                form.classList.toggle('hidden');
            }
        }

        // Set minimum dates and form validation
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');
            
            startDateInput.min = today;
            endDateInput.min = today;
            
            // Update end date minimum when start date changes
            startDateInput.addEventListener('change', function() {
                endDateInput.min = this.value;
                if (endDateInput.value && endDateInput.value < this.value) {
                    endDateInput.value = this.value;
                }
            });

            // Form validation
            const tripForm = document.getElementById('tripForm');
            tripForm.addEventListener('submit', function(e) {
                const startDate = new Date(startDateInput.value);
                const endDate = new Date(endDateInput.value);
                
                if (endDate < startDate) {
                    e.preventDefault();
                    alert('End date cannot be before start date!');
                    return false;
                }
            });

            // Add smooth animations
            const tripCards = document.querySelectorAll('.trip-card');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            });

            tripCards.forEach((card) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(card);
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

        // Add loading states for form submissions
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function() {
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<div class="loading"></div> Processing...';
                    submitBtn.disabled = true;
                    
                    // Re-enable after 3 seconds as fallback
                    setTimeout(() => {
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                    }, 3000);
                }
            });
        });
    </script>
</body>
</html>

<?php
$conn->close();
?>