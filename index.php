<?php
session_start();

// Redirect authenticated users to their role-specific dashboard
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: views/admin_dashboard.php");
        exit;
    }
    header("Location: views/traveler_dashboard.php");
    exit;
}

// Default entry point is the Login page
header("Location: views/login.php");
exit;