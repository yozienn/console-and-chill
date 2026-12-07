<?php
namespace App\Controllers;

class HomeController {
    public function index() {
        // Load the home view
        require_once APP_PATH . 'views/home/index.php';
    }
} 