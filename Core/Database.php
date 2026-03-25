<?php
/**
 * The Singleton Pattern
 * This class ensures only ONE database connection exists at a time.
 * This saves memory and prevents 'Too Many Connections' errors.
 */
namespace Core;

use PDO;
use PDOException;

class Database {
    private static $instance = null;
    private $pdo;

    // Private constructor: Outsiders cannot 'new' this class.
    private function __construct() {
        try {
            $this->pdo = new PDO("sqlite:" . __DIR__ . "/../database.db");
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            
            // Auto Schema Management
            // In modern PHP, we would use Migrations. This is a simple alternative.
            $this->pdo->exec("CREATE TABLE IF NOT EXISTS students (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                major TEXT DEFAULT 'General'
            )");
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    // Static function to get the single instance
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance->pdo;
    }
}
