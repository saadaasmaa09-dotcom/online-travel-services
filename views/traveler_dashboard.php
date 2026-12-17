<?php
session_start();
require_once __DIR__ . '/../config/DBConnection.php';

// Protect page: only authenticated travelers may access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'traveler') {
    header("Location: login.php");
    exit;
}

// Fetch available travel listings for display
$db = DBConnection::getInstance()->getConnection();
$stmt = $db->query("SELECT title, category, destination, base_price, capacity FROM travel_services ORDER BY id ASC");
$services = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traveler Dashboard - Online Travel Services</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">Online Travel Services</div>
        <div class="nav-user">
            <span>Welcome, <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong> (Traveler)</span>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </nav>

    <main class="dashboard-container">
        <div class="welcome-banner">
            <h2>Traveler Portal</h2>
            <p>You are signed in as <strong><?php echo htmlspecialchars($_SESSION['email']); ?></strong>. Browse available flights, hotels, and holiday packages below.</p>
        </div>

        <section class="panel">
            <h3>Available Travel Services</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Service Title</th>
                        <th>Category</th>
                        <th>Destination</th>
                        <th>Price (USD)</th>
                        <th>Available Seats/Rooms</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($services as $service): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($service['title']); ?></td>
                            <td><span class="badge"><?php echo htmlspecialchars(ucfirst($service['category'])); ?></span></td>
                            <td><?php echo htmlspecialchars($service['destination']); ?></td>
                            <td>$<?php echo number_format((float)$service['base_price'], 2); ?></td>
                            <td><?php echo (int)$service['capacity']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>