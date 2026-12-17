<?php
session_start();
require_once __DIR__ . '/../config/DBConnection.php';

// Protect page: only authenticated administrators may access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$db = DBConnection::getInstance()->getConnection();
$usersStmt = $db->query("SELECT id, name, email, phone, role, created_at FROM users ORDER BY created_at DESC");
$users = $usersStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Online Travel Services</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">Online Travel Services — Admin</div>
        <div class="nav-user">
            <span>Admin: <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong></span>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </nav>

    <main class="dashboard-container">
        <div class="welcome-banner">
            <h2>Administrator Dashboard</h2>
            <p>Total Registered Accounts: <strong><?php echo count($users); ?></strong></p>
        </div>

        <section class="panel">
            <h3>Registered Users</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Registered At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?php echo (int)$u['id']; ?></td>
                            <td><?php echo htmlspecialchars($u['name']); ?></td>
                            <td><?php echo htmlspecialchars($u['email']); ?></td>
                            <td><?php echo htmlspecialchars($u['phone']); ?></td>
                            <td><span class="badge"><?php echo htmlspecialchars(ucfirst($u['role'])); ?></span></td>
                            <td><?php echo htmlspecialchars($u['created_at']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>