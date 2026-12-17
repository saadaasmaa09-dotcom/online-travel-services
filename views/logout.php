<?php
require_once __DIR__ . '/../controllers/AuthController.php';

$authController = new AuthController();
$authController->logoutUser();

header("Location: login.php?logged_out=1");
exit;