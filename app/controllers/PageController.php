<?php
namespace App\Controllers;

use App\Core\Controller;

class PageController extends Controller {
    
    public function about() {
        // Load the about page view
        $this->view('views/pages/about.php');
    }
    
    public function contact() {
        // Load the contact page view
        $this->view('pages/contact');
    }
    
    public function services() {
        // Load the services page view
        $this->view('pages/services');
    }
    
    public function privacy() {
        // Load the privacy page view
        $this->view('pages/privacy');
    }
    
    public function terms() {
        // Load the terms page view
        $this->view('pages/terms');
    }
}