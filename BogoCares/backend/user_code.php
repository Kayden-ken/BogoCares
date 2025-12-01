<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}
# load Database class and create a PDO connection
require_once __DIR__ . '/../config/database.php';

$database = new Database();
$pdo = $database->getConnection();

$user_id = $_SESSION['user_id'];
// return_url allows caller to request where to redirect after save
$return_url = trim($_POST['return_url'] ?? '');
$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';

// Handle ID upload
$id_path = '';
if (isset($_FILES['id-upload']) && $_FILES['id-upload']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = '../uploads/id_documents/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    $ext = pathinfo($_FILES['id-upload']['name'], PATHINFO_EXTENSION);
    $filename = 'id_' . $user_id . '_' . time() . '.' . $ext;
    $target = $upload_dir . $filename;
    if (move_uploaded_file($_FILES['id-upload']['tmp_name'], $target)) {
        $id_path = 'uploads/id_documents/' . $filename;
    }
}

// Build SQL
$fields = [
    'full_name' => $full_name,
    'email' => $email,
    'phone_number' => $phone
];
if ($id_path) {
    $fields['id_document'] = $id_path;
}
if ($password) {
    $fields['password'] = password_hash($password, PASSWORD_DEFAULT);
}

// Prepare SQL
$set = [];
$params = [];
foreach ($fields as $col => $val) {
    $set[] = "$col = ?";
    $params[] = $val;
}
$params[] = $user_id;
$sql = "UPDATE users SET " . implode(', ', $set) . " WHERE user_id = ?";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $_SESSION['full_name'] = $full_name;
    $_SESSION['email'] = $email;

    // Sanitize return_url - allow only local pages in whitelist
    $allowed = ['profile.php', 'recipient.php', 'donor.php', 'admin-dashboard.php'];
    $redirect = '../profile.php';
    if ($return_url) {
        // get basename to prevent directory traversal
        $base = basename($return_url);
        if (in_array($base, $allowed, true)) {
            // if allowed page is profile.php, redirect to ../profile.php (same as before)
            $redirect = '../' . $base;
        }
    }

    header('Location: ' . $redirect . '?success=1');
    exit();
} catch (PDOException $e) {
    error_log('user_code.php: ' . $e->getMessage());
    // On error, redirect back (if allowed) or to profile.php
    $allowed = ['profile.php', 'recipient.php', 'donor.php', 'admin-dashboard.php'];
    $redirect = '../profile.php';
    if ($return_url) {
        $base = basename($return_url);
        if (in_array($base, $allowed, true)) {
            $redirect = '../' . $base;
        }
    }
    header('Location: ' . $redirect . '?error=1');
    exit();
}
// end of file
