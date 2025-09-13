<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

require_once '../../include/database.php';
$userId = (int) $_SESSION['user_id'];

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'photos:list':
        $stmt = $conn->prepare('SELECT id, url, created_at FROM user_photos WHERE user_id = ? ORDER BY id DESC LIMIT 24');
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = $res->fetch_all(MYSQLI_ASSOC);
        echo json_encode(['success' => true, 'photos' => $rows]);
        break;

    case 'photos:upload':
        if (empty($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['success' => false, 'message' => 'No image uploaded']);
            break;
        }
        $tmpName = $_FILES['photo']['tmp_name'];
        $originalName = basename($_FILES['photo']['name']);
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','webp'];
        if (!in_array($ext, $allowed, true)) {
            echo json_encode(['success' => false, 'message' => 'Invalid image type']);
            break;
        }
        $base = realpath(__DIR__ . '/../../');
        $uploadDir = $base . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR;
        if (!is_dir($uploadDir)) { @mkdir($uploadDir, 0775, true); }
        $newName = 'photo_' . uniqid('', true) . '.' . $ext;
        $dest = $uploadDir . $newName;
        if (!move_uploaded_file($tmpName, $dest)) {
            echo json_encode(['success' => false, 'message' => 'Upload failed']);
            break;
        }
        $publicUrl = '/uploads/' . $newName;
        $stmt = $conn->prepare('INSERT INTO user_photos (user_id, url) VALUES (?, ?)');
        $stmt->bind_param('is', $userId, $publicUrl);
        $stmt->execute();
        echo json_encode(['success' => true, 'url' => $publicUrl]);
        break;

    case 'photos:delete':
        $photoUrl = $_POST['url'] ?? '';

        if (empty($photoUrl)) {
            echo json_encode(['success' => false, 'message' => 'Photo URL is missing.']);
            break;
        }
        
        $stmt = $conn->prepare('SELECT id, url FROM user_photos WHERE user_id = ? AND url = ?');
        $stmt->bind_param('is', $userId, $photoUrl);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            echo json_encode(['success' => false, 'message' => 'Photo not found or you do not have permission to delete it.']);
            break;
        }
        $photoData = $result->fetch_assoc();
        $photoId = $photoData['id'];

        $base = realpath(__DIR__ . '/../../');
        $uploadDir = $base . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR;
        
        $fileName = basename($photoUrl);
        $filePath = $uploadDir . $fileName;

        if (file_exists($filePath)) {
            if (!unlink($filePath)) {
                echo json_encode(['success' => false, 'message' => 'Failed to delete file from disk.']);
                break;
            }
        }

        $stmt = $conn->prepare('DELETE FROM user_photos WHERE id = ? AND user_id = ?');
        $stmt->bind_param('ii', $photoId, $userId);
        $stmt->execute();
        
        if ($stmt->affected_rows > 0) {
            echo json_encode(['success' => true, 'message' => 'Photo deleted successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete database record.']);
        }
        break;

    case 'visited:list':
        $sql = "SELECT t.title AS place, t.location, b.booking_date AS visited_date
                FROM bookings b
                JOIN tours t ON b.tour_id = t.id
                WHERE b.user_id = ? AND b.status = 'confirmed' AND b.booking_date <= CURDATE()
                ORDER BY b.booking_date DESC
                LIMIT 50";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param('i', $userId);
            $stmt->execute();
            $res = $stmt->get_result();
            $items = [];
            while ($row = $res->fetch_assoc()) {
                $items[] = [
                    'place' => $row['place'] ?? '',
                    'location' => $row['location'] ?? '',
                    'visited_date' => $row['visited_date'] ?? null
                ];
            }
            $stmt->close();

            if (count($items) === 0) {
                $sqlFav = "SELECT t.title AS place, t.location
                           FROM favorites f
                           JOIN tours t ON f.tour_id = t.id
                           WHERE f.user_id = ?
                           ORDER BY f.id DESC
                           LIMIT 10";
                $stmt2 = $conn->prepare($sqlFav);
                if ($stmt2) {
                    $stmt2->bind_param('i', $userId);
                    $stmt2->execute();
                    $res2 = $stmt2->get_result();
                    while ($row = $res2->fetch_assoc()) {
                        $items[] = [
                            'place' => $row['place'] ?? '',
                            'location' => $row['location'] ?? '',
                            'visited_date' => null
                        ];
                    }
                    $stmt2->close();
                }
            }
            echo json_encode(['success' => true, 'items' => $items]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to fetch visited places']);
        }
        break;

    case 'wishlist:list':
        $stmt = $conn->prepare('SELECT id, place_name, location, created_at FROM user_wishlist WHERE user_id = ? ORDER BY created_at DESC');
        if (!$stmt) {
             echo json_encode(['success' => false, 'message' => 'Database query failed.']);
             break;
        }
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $res = $stmt->get_result();
        $items = $res->fetch_all(MYSQLI_ASSOC);
        echo json_encode(['success' => true, 'items' => $items]);
        break;

    // *** UPDATED THIS CASE WITH BETTER ERROR HANDLING ***
    case 'wishlist:add':
        $place = trim($_POST['place'] ?? '');
        $location = trim($_POST['location'] ?? '');
        if (empty($place) || empty($location)) {
            echo json_encode(['success' => false, 'message' => 'Place and location cannot be empty.']);
            break;
        }
        
        $stmt = $conn->prepare('INSERT INTO user_wishlist (user_id, place_name, location) VALUES (?, ?, ?)');
        
        // Add this check to ensure the query was prepared correctly
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Database error: Could not prepare statement.']);
            break;
        }
        
        $stmt->bind_param('iss', $userId, $place, $location);
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo json_encode(['success' => true, 'message' => 'Wishlist item added successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add wishlist item. No rows were affected.']);
            }
        } else {
             echo json_encode(['success' => false, 'message' => 'Failed to execute query.']);
        }
        break;

    case 'profile:update_picture':
        if (empty($_FILES['profile_picture']) || $_FILES['profile_picture']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['success' => false, 'message' => 'No image uploaded']);
            break;
        }
        
        $tmpName = $_FILES['profile_picture']['tmp_name'];
        $originalName = basename($_FILES['profile_picture']['name']);
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','webp'];
        
        if (!in_array($ext, $allowed, true)) {
            echo json_encode(['success' => false, 'message' => 'Invalid image type']);
            break;
        }
        
        $base = realpath(__DIR__ . '/../../');
        $uploadDir = $base . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'profiles' . DIRECTORY_SEPARATOR;
        if (!is_dir($uploadDir)) { 
            @mkdir($uploadDir, 0775, true); 
        }
        
        $newName = 'profile_' . $userId . '_' . uniqid('', true) . '.' . $ext;
        $dest = $uploadDir . $newName;
        
        if (!move_uploaded_file($tmpName, $dest)) {
            echo json_encode(['success' => false, 'message' => 'Upload failed']);
            break;
        }
        
        $publicUrl = '/uploads/profiles/' . $newName;
        
        $stmt = $conn->prepare('UPDATE users SET profile_picture = ? WHERE id = ?');
        $stmt->bind_param('si', $publicUrl, $userId);
        
        if ($stmt->execute()) {
            $_SESSION['user_profile_pic'] = $publicUrl;
            echo json_encode(['success' => true, 'url' => $publicUrl]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update database']);
        }
        break;

    case 'profile:update_name':
        $newName = trim($_POST['name'] ?? '');
        
        if (empty($newName)) {
            echo json_encode(['success' => false, 'message' => 'Name cannot be empty']);
            break;
        }
        
        if (strlen($newName) > 255) {
            echo json_encode(['success' => false, 'message' => 'Name is too long']);
            break;
        }
        
        $stmt = $conn->prepare('UPDATE users SET full_name = ? WHERE id = ?');
        $stmt->bind_param('si', $newName, $userId);
        
        if ($stmt->execute()) {
            $_SESSION['username'] = $newName;
            echo json_encode(['success' => true, 'message' => 'Name updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update name']);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Unknown action']);
}
exit;
