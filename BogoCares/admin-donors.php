<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin-login.php");
    exit();
}

require_once 'config/database.php';
require_once 'models/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

// Handle actions
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        $user_id = $_POST['user_id'];
        if ($_POST['action'] == 'delete') {
            if ($user->deleteUser($user_id)) {
                $message = "User deleted successfully.";
            } else {
                $message = "Failed to delete user.";
            }
        } elseif ($_POST['action'] == 'verify') {
            if ($user->verifyUser($user_id)) {
                $message = "User verified successfully.";
            } else {
                $message = "Failed to verify user.";
            }
        }
    }
}

$users = $user->getAllUsers();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - BogoCares Admin</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="overlay"></div>

    <div class="d-flex">
       <!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <img src="images/logo.png" alt="BogoCares Logo" class="logo me-2">
        <span class="brand-text">
            <span class="brand-name-white">BogoCares</span>
        </span>
        <span class="admin-text">Admin</span>
    </div>

    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link" href="admin-dashboard.php">
                <i class="bi bi-speedometer2"></i>Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" href="admin-donors.php">
                <i class="bi bi-people"></i>Donors
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="admin-donations.php">
                <i class="bi bi-cash-coin"></i>Donations
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="admin-analytics.php">
                <i class="bi bi-bar-chart"></i>Analytics
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="admin-settings.php">
                <i class="bi bi-gear"></i>Settings
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="admin-help.php">
                <i class="bi bi-question-circle"></i>Help
            </a>
        </li>
    </ul>
</div>

        <!-- Main Content -->
        <div class="main-content flex-grow-1" style="margin-left: 0;">
            <!-- Top Navbar -->
            <nav class="navbar navbar-expand-lg">
                <div class="container-fluid">
                    <button class="mobile-menu-btn" id="mobileMenuBtn">
                        <i class="bi bi-list"></i>
                    </button>
                    <a class="navbar-brand ms-2" href="#">
                        <img src="images/logo.png" alt="BogoCares Logo" class="logo me-2">
                        <span class="bogo">Bogo</span><span class="cares">Cares</span>
                    </a>

                    <div class="d-flex align-items-center">
                        <div class="dropdown me-3">
                            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="notificationsDropdown" data-bs-toggle="dropdown">
                                <i class="bi bi-bell fs-5 text-muted"></i>
                                <span class="badge bg-danger rounded-pill position-absolute translate-middle">3</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#">New donation received</a></li>
                                <li><a class="dropdown-item" href="#">Monthly report ready</a></li>
                                <li><a class="dropdown-item" href="#">System update available</a></li>
                            </ul>
                        </div>

                        <div class="dropdown">
                            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown">
                                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['admin_name']); ?>&background=random" alt="Admin" class="rounded-circle me-2" width="32" height="32">
                                <span class="d-none d-md-inline"><?php echo htmlspecialchars($_SESSION['admin_name']); ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
                                <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Settings</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="admin-logout.php"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <div class="container-fluid py-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 mb-0 text-gray-800">Manage Users</h1>
                    <a href="admin-dashboard.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
                    </a>
                </div>

                <?php if ($message): ?>
                <div class="alert alert-info"><?php echo $message; ?></div>
                <?php endif; ?>

                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-white">All Users</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Status</th>
                                        <th>Admin</th>
                                        <th>Joined</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $u): ?>
                                    <tr>
                                        <td><?php echo $u['user_id']; ?></td>
                                        <td><?php echo htmlspecialchars($u['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($u['email']); ?></td>
                                        <td><?php echo htmlspecialchars($u['phone_number']); ?></td>
                                        <td>
                                            <?php if ($u['is_verified']): ?>
                                                <span class="badge bg-success">Verified</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning">Pending</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($u['is_admin']): ?>
                                                <span class="badge bg-info">Admin</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">User</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo date('M j, Y', strtotime($u['created_at'])); ?></td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <?php if (!$u['is_verified']): ?>
                                                <form method="post" style="display: inline;">
                                                    <input type="hidden" name="user_id" value="<?php echo $u['user_id']; ?>">
                                                    <input type="hidden" name="action" value="verify">
                                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Verify this user?')">
                                                        <i class="bi bi-check-circle"></i> Verify
                                                    </button>
                                                </form>
                                                <?php endif; ?>
                                                <form method="post" style="display: inline;">
                                                    <input type="hidden" name="user_id" value="<?php echo $u['user_id']; ?>">
                                                    <input type="hidden" name="action" value="delete">
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?')">
                                                        <i class="bi bi-trash"></i> Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="admin.js"></script>
</body>
</html>
