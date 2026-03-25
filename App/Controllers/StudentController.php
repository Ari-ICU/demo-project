<?php
/**
 * The Controller (C in MVC)
 * The Controller is the 'Brain'. It:
 * 1. Takes the user's input ($POST).
 * 2. Asks the Model to do work (get or save data).
 * 3. Decides which View (HTML) to show.
 */
namespace App\Controllers;

use App\Models\Student;

class StudentController {
    private $studentModel;

    public function __construct() {
        // We initialize our Model at the start
        $this->studentModel = new Student();
    }

    /**
     * Handling actions
     * This 'index' function is like the default home page for students.
     */
    public function index() {
        $msg = "";
        
        // Handle Delete action
        if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
            if ($this->studentModel->delete($_GET['id'])) {
                $msg = "<div class='alert ok'>🗑️ Student deleted successfully!</div>";
            }
        }

        // Handle post request: This is business logic
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
            $name = trim($_POST['name']);
            $major = $_POST['major'] ?? "General";

            if (empty($name)) {
                $msg = "<div class='alert err'>❌ Error: Name is required!</div>";
            } else {
                // Controller tells the Model what to do
                if ($this->studentModel->create($name, $major)) {
                    $msg = "<div class='alert ok'>✅ Student saved successfully!</div>";
                } else {
                    $msg = "<div class='alert err'>❌ Error: Failed to save!</div>";
                }
            }
        }

        // Controller fetches data from Model
        $students = $this->studentModel->getAll();

        // Pass variables to the View
        // Any variable defined here (like $title, $students, $msg) 
        // will be accessible inside the required file.
        $title = "Student Register";
        require_once __DIR__ . '/../Views/student_list.php';
    }
}
