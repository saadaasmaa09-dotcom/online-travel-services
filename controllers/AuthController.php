<?php
require_once __DIR__ . '/../config/DBConnection.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Traveler.php';

/**
 * AuthController Class
 * Handles UC1 (Register Account), UC2 (User Login), and Session Management.
 * Package: Business Logic (Control)
 */
class AuthController
{
    private PDO $db;
    private string $lastError = '';

    public function __construct()
    {
        $this->db = DBConnection::getInstance()->getConnection();
    }

    // Returns the latest validation or authentication error message
    public function getLastError(): string
    {
        return $this->lastError;
    }

    /**
     * Validates registration inputs before database operations.
     */
    public function validateInputs(array $data): bool
    {
        $name            = trim($data['name'] ?? '');
        $email           = trim($data['email'] ?? '');
        $password        = $data['password'] ?? '';
        $confirmPassword = $data['confirm_password'] ?? '';
        $phone           = trim($data['phone'] ?? '');

        // Alternative Flow 1: Missing or invalid fields
        if (empty($name) || empty($email) || empty($password) || empty($phone) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->lastError = "Please provide a valid email and fill in all required fields.";
            return false;
        }

        // Password strength check
        if (strlen($password) < 6) {
            $this->lastError = "Password must be at least 6 characters long.";
            return false;
        }

        // Alternative Flow 3: Password mismatch
        if ($password !== $confirmPassword) {
            $this->lastError = "Passwords do not match.";
            return false;
        }

        return true;
    }

    /**
     * Hashes a plain-text password securely using bcrypt.
     */
    public function hashPassword(string $pass): string
    {
        return password_hash($pass, PASSWORD_BCRYPT);
    }

    /**
     * UC1: Register Account
     * Checks email uniqueness, creates Traveler entity, and inserts into MySQL.
     */
    public function registerTraveler(string $name, string $email, string $pass, string $phone): bool
    {
        $name  = trim($name);
        $email = strtolower(trim($email));
        $phone = trim($phone);

        // Step 5: Check if email already exists (Alternative Flow 2)
        $checkSql = "SELECT id FROM users WHERE email = :email LIMIT 1";
        $checkStmt = $this->db->prepare($checkSql);
        $checkStmt->execute([':email' => $email]);

        if ($checkStmt->fetch()) {
            $this->lastError = "Email address is already registered.";
            return false;
        }

        // Step 6: Hash the password
        $hashedPassword = $this->hashPassword($pass);

        // Step 7: Instantiate Traveler entity and save to database
        $traveler = new Traveler($name, $email, $hashedPassword, $phone);

        $insertSql = "INSERT INTO users (name, email, password_hash, phone, role)
                      VALUES (:name, :email, :password_hash, :phone, :role)";
        $insertStmt = $this->db->prepare($insertSql);

        $saved = $insertStmt->execute([
            ':name'          => $traveler->getName(),
            ':email'         => $traveler->getEmail(),
            ':password_hash' => $traveler->getPasswordHash(),
            ':phone'         => $traveler->getPhone(),
            ':role'          => $traveler->getRole(),
        ]);

        if (!$saved) {
            $this->lastError = "Registration failed. Please try again.";
            return false;
        }

        return true;
    }

    /**
     * UC2: User Login
     * Verifies credentials and creates a secure PHP session.
     */
    public function loginUser(string $email, string $pass): array
    {
        $email = strtolower(trim($email));

        // Alternative Flow 2: Empty inputs
        if (empty($email) || empty($pass)) {
            return [
                'success' => false,
                'message' => 'Please enter both email and password.'
            ];
        }

        // Step 5 & 6: Query user by email
        $sql = "SELECT id, name, email, password_hash, role FROM users WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        // Step 7: Verify password hash (Alternative Flow 1)
        if (!$user || !password_verify($pass, $user['password_hash'])) {
            return [
                'success' => false,
                'message' => 'Invalid email or password.'
            ];
        }

        // Step 8: Initialize secure PHP session
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name']    = $user['name'];
        $_SESSION['email']   = $user['email'];
        $_SESSION['role']    = $user['role'];

        return [
            'success' => true,
            'role'    => $user['role'],
            'message' => 'Login successful.'
        ];
    }

    /**
     * Terminates the current user session safely.
     */
    public function logoutUser(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];
        session_destroy();
    }
}