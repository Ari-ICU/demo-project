<?php
/**
 * The Entry Point
 * In MVC, all requests go through index.php. This is called the 'Front Controller' pattern.
 */

/**
 * Autoloading
 * Instead of manually including every file, we use an autoloader that finds 
 * files based on their namespace. This is modern PHP practice (PSR-4).
 */
spl_autoload_register(function ($class) {
    $baseDir = __DIR__;
    
    // Map namespaces to file paths (e.g., App\Models\Student -> App/Models/Student.php)
    $path = $baseDir . '/' . str_replace('\\', '/', $class) . '.php';

    if (file_exists($path)) {
        require_once $path;
    }
});

/**
 * Routing
 * In a real app, this would use a Router. For this demo, we manually 
 * trigger our StudentController to handle the request.
 */
use App\Controllers\StudentController;

$controller = new StudentController();
$controller->index();