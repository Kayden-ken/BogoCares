<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

// Load Database class and create a PDO connection
require_once __DIR__ . '/../config/database.php';

$database = new Database();
$pdo = $database->getConnection();

$user_id = $_SESSION['user_id'];
$return_url = trim($_POST['return_url'] ?? 'recipient.php');
$title = trim($_POST['title'] ?? '');
$category = trim($_POST['category'] ?? '');
$description = trim($_POST['description'] ?? '');
$goal_amount = trim($_POST['goal_amount'] ?? '');

// Handle image upload
$image_path = null;
if (isset($_FILES['request_image']) && $_FILES['request_image']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['request_image'];
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $max_size = 5 * 1024 * 1024; // 5MB

    if (!in_array($file['type'], $allowed_types)) {
        header('Location: ../' . $return_url . '?error=invalid_image_type');
        exit();
    }

    if ($file['size'] > $max_size) {
        header('Location: ../' . $return_url . '?error=image_too_large');
        exit();
    }

    // Create uploads directory if it doesn't exist
    $upload_dir = __DIR__ . '/../uploads/requests/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('request_', true) . '.' . $extension;
    $target_path = $upload_dir . $filename;

    if (move_uploaded_file($file['tmp_name'], $target_path)) {
        $image_path = 'uploads/requests/' . $filename;
    } else {
        header('Location: ../' . $return_url . '?error=upload_failed');
        exit();
    }
}

// Basic validation
if (empty($title) || empty($category) || empty($description) || empty($goal_amount)) {
    header('Location: ../' . $return_url . '?error=missing_fields');
    exit();
}

if (!is_numeric($goal_amount) || $goal_amount <= 0) {
    header('Location: ../' . $return_url . '?error=invalid_amount');
    exit();
}

// Insert into requests table (assuming table structure: id, user_id, title, description, category, goal_amount, created_at, status)
$sql = "INSERT INTO requests (user_id, title, description, category, goal_amount, created_at, status) VALUES (?, ?, ?, ?, ?, NOW(), 'active')";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id, $title, $description, $category, $goal_amount]);

    // Redirect back to recipient.php with success
    header('Location: ../' . $return_url . '?success=request_created');
    exit();
} catch (PDOException $e) {
    error_log('new_request.php: ' . $e->getMessage());
    header('Location: ../' . $return_url . '?error=database_error');
    exit();
}
?>
