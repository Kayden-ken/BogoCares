<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}
require_once __DIR__ . '/config/database.php';

$database = new Database();
$pdo = $database->getConnection();

// Prepare simple feedback messages for redirects
$feedback = '';
if (isset($_GET['success'])) {
    $feedback = '<div class="alert success" style="background:#e6ffed;border:1px solid #b6f2c9;padding:10px;border-radius:6px;margin-bottom:12px;color:#1b6a2a">Profile updated successfully.</div>';
} elseif (isset($_GET['error'])) {
    $feedback = '<div class="alert error" style="background:#ffeef0;border:1px solid #f5c2c7;padding:10px;border-radius:6px;margin-bottom:12px;color:#702020">There was an error updating your profile.</div>';
}

// Fetch latest user info from DB in case it's changed
$user = null;
try {
    $stmt = $pdo->prepare('SELECT user_id, full_name, email, phone_number, id_document FROM users WHERE user_id = ? LIMIT 1');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('profile.php: DB error: ' . $e->getMessage());
}

$full = htmlspecialchars($user['full_name'] ?? $_SESSION['full_name'] ?? '');
$email = htmlspecialchars($user['email'] ?? $_SESSION['email'] ?? '');
$phone = htmlspecialchars($user['phone_number'] ?? '');
$id_doc = htmlspecialchars($user['id_document'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Profile - BogoCares</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .profile-container{max-width:780px;margin:40px auto;background:#fff;padding:0;border-radius:10px;box-shadow:0 12px 36px rgba(18,38,63,0.08);overflow:hidden}
        .profile-header{display:flex;align-items:center;gap:16px;padding:22px 24px;background:linear-gradient(90deg,#0f4fa8,#4f7ff8);color:#fff}
        .profile-header .avatar{width:64px;height:64px;border-radius:50%;background:rgba(255,255,255,0.18);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:24px}
        .profile-header h1{margin:0;font-size:1.25rem}
        .profile-body{padding:20px 24px}
        label{display:block;margin-top:12px;font-weight:600;color:#22304a}
        input[type=text], input[type=email], input[type=file], input[type=password]{width:100%;padding:10px;margin-top:8px;border:1px solid #e3e8ee;border-radius:8px;background:#fbfdff}
        .btn{display:inline-block;padding:10px 18px;margin-top:16px;border-radius:8px;background:#0f4fa8;color:#fff;text-decoration:none;border:none;box-shadow:0 8px 20px rgba(15,79,168,0.12)}
        .btn.secondary{background:#f1f5f8;color:#22304a;border:1px solid #e6eef6;margin-left:8px}
    </style>
</head>
<body>
    <div class="profile-container">
        <h1>My Profile</h1>
        <p>Update your profile information below.</p>
        <?php echo $feedback; ?>

        <form action="backend/user_code.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($_SESSION['user_id']); ?>">
            <input type="hidden" name="return_url" value="profile.php">

            <label for="full_name">Full name</label>
            <input type="text" id="full_name" name="full_name" value="<?php echo $full; ?>" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo $email; ?>" required>

            <label for="phone">Phone Number</label>
            <input type="text" id="phone" name="phone" value="<?php echo $phone; ?>">

            <label for="password">New password (leave blank to keep current)</label>
            <input type="password" id="password" name="password">

            <label for="id-upload">Upload ID (optional)</label>
            <input type="file" id="id-upload" name="id-upload" accept=".jpg,.jpeg,.png,.pdf">

            <div style="margin-top:18px;">
                <button type="submit" name="update_btn" class="btn">Save changes</button>
                <a href="logout.php" class="btn" style="background:#dc3545;margin-left:8px">Logout</a>
            </div>
        </form>

        <?php if ($id_doc): ?>
            <p style="margin-top:16px">Current ID document: <a href="<?php echo $id_doc; ?>" target="_blank">View</a></p>
        <?php endif; ?>
    </div>
</body>
</html>
