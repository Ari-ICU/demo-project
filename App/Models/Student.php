<?php
/**
 * The Model (M in MVC)
 * The Model's only job is to interact with the database.
 * No logic, no HTML, just CRUD (Create, Read, Update, Delete).
 */
namespace App\Models;

use Core\Database;

class Student {
    protected $db;

    public function __construct() {
        // We get our database connection here
        $this->db = Database::getInstance();
    }

    /**
     * FETCHING DATA (READ)
     * We use SQL here, keeping it hidden from the Controller.
     */
    public function getAll() {
        return $this->db->query("SELECT * FROM students ORDER BY id DESC")->fetchAll();
    }

    public function create($name, $major) {
        $stmt = $this->db->prepare("INSERT INTO students (name, major) VALUES (?, ?)");
        return $stmt->execute([$name, $major]);
    }

    /**
     * DELETING DATA (DELETE)
     * We use a unique ID to find and remove a specific student.
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM students WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
