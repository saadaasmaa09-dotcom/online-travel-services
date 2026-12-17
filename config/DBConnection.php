<?php
/**
 * DBConnection Class (Singleton Pattern)
 * Manages the single shared PDO connection to the MySQL database.
 * Package: Business Logic (Control)
 */
class DBConnection
{
    private static ?DBConnection $instance = null;
    private string $host = 'localhost';
    private string $dbName = 'travel_services_db';
    private string $username = 'root';
    private string $password = '';
    private PDO $connection;

    // Private constructor prevents direct instantiation
    private function __construct()
    {
        $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset=utf8mb4";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->connection = new PDO($dsn, $this->username, $this->password, $options);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    // Returns the single instance of DBConnection
    public static function getInstance(): DBConnection
    {
        if (self::$instance === null) {
            self::$instance = new DBConnection();
        }
        return self::$instance;
    }

    // Exposes the active PDO connection object
    public function getConnection(): PDO
    {
        return $this->connection;
    }
}