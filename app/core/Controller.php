<?php
namespace App\Core;

class Controller {
    protected function model($model) {
        // Adjust the namespace as needed
        $modelClass = 'App\\Models\\' . $model;
        return new $modelClass();
    }
    
    protected function view($view, $data = []) {
        // Extract data to make variables available in the view
        if (!empty($data)) {
            extract($data);
        }
        
        // Check if view file exists
        $viewFile = '../app/views/' . $view . '.php';
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            // Handle view not found
            die('View not found: ' . $view);
        }
    }
    
    protected function redirect($url) {
        header('Location: ' . $url);
        exit;
    }
    
    protected function setFlash($type, $message) {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }
    
}


