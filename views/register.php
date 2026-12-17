<?php
session_start();
require_once __DIR__ . '/../controllers/AuthController.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$error = '';
$oldName  = '';
$oldEmail = '';
$oldPhone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldName  = trim($_POST['name'] ?? '');
    $oldEmail = trim($_POST['email'] ?? '');
    $oldPhone = trim($_POST['phone'] ?? '');

    $authController = new AuthController();

    // Validate form inputs then register traveler
    if ($authController->validateInputs($_POST)) {
        $registered = $authController->registerTraveler(
            $oldName,
            $oldEmail,
            $_POST['password'],
            $oldPhone
        );

        if ($registered) {
            // Redirect to Login page with success notification
            header("Location: login.php?registered=1");
            exit;
        }
    }

    $error = $authController->getLastError();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Online Travel Services System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="card">
            <div class="card-header">
                <h1>Online Travel Services</h1>
                <p>Create your traveler account</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="register.php" novalidate>
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name"
                           value="<?php echo htmlspecialchars($oldName); ?>"
                           placeholder="e.g., Asmaa Mansour" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email"
                           value="<?php echo htmlspecialchars($oldEmail); ?>"
                           placeholder="traveler@example.com" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone"
                           value="<?php echo htmlspecialchars($oldPhone); ?>"
                           placeholder="+970 59 000 0000" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"
                           placeholder="At least 6 characters" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password"
                           placeholder="Re-enter your password" required>
                </div>

                <button type="submit" class="btn btn-primary">Register Account</button>
            </form>

            <div class="auth-footer">
                Already have an account? <a href="login.php">Login here</a>
            </div>
        </div>
    </div>
</body>
</html>