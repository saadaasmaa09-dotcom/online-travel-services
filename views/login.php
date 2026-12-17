<?php
session_start();
require_once __DIR__ . '/../controllers/AuthController.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$error = '';
$success = '';
$oldEmail = '';

if (isset($_GET['registered']) && $_GET['registered'] === '1') {
    $success = "Account registered successfully! Please log in with your credentials.";
}

if (isset($_GET['logged_out']) && $_GET['logged_out'] === '1') {
    $success = "You have been logged out successfully.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldEmail = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $authController = new AuthController();
    $result = $authController->loginUser($oldEmail, $password);

    if ($result['success']) {
        // Redirect user according to role
        if ($result['role'] === 'admin') {
            header("Location: admin_dashboard.php");
            exit;
        }
        header("Location: traveler_dashboard.php");
        exit;
    } else {
        $error = $result['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Online Travel Services System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="card">
            <div class="card-header">
                <h1>Online Travel Services</h1>
                <p>Sign in to manage your trips</p>
            </div>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php" novalidate>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email"
                           value="<?php echo htmlspecialchars($oldEmail); ?>"
                           placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"
                           placeholder="Enter your password" required>
                </div>

                <button type="submit" class="btn btn-primary">Login</button>
            </form>

            <div class="auth-footer">
                New traveler? <a href="register.php">Create an account</a>
            </div>
        </div>
    </div>
</body>
</html>