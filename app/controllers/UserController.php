<?php
namespace App\Controllers;

use App\Core\Controller;

class UserController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = $this->model('User');
    }

    public function profile() {
        // Check if user is logged in
        if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
            $this->redirect('/auth/login');
        }

        $userId = $_SESSION["id"];
        $user = $this->userModel->getUserById($userId);
        
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_POST["update_profile"])) {
                $userData = [
                    'first_name' => trim($_POST["firstName"]),
                    'last_name' => trim($_POST["lastName"]),
                    'email' => trim($_POST["email"]),
                    'phone' => trim($_POST["phone"]),
                    'street_address' => trim($_POST["street_address"]),
                    'barangay' => trim($_POST["barangay"]),
                    'city' => trim($_POST["city"]),
                    'province' => trim($_POST["province"]),
                    'postal_code' => trim($_POST["postal_code"]),
                    'country' => "Philippines"
                ];

                if ($this->userModel->updateProfile($userId, $userData)) {
                    // Update session
                    $_SESSION = array_merge($_SESSION, $userData);
                    $this->setFlash('success', 'Profile updated successfully');
                } else {
                    $this->setFlash('error', 'Failed to update profile');
                }
            } elseif (isset($_POST["change_password"])) {
                $currentPassword = $_POST["currentPassword"];
                $newPassword = $_POST["newPassword"];
                $confirmPassword = $_POST["confirmPassword"];

                if ($newPassword !== $confirmPassword) {
                    $this->setFlash('error', 'New passwords do not match');
                } elseif (strlen($newPassword) < 8) {
                    $this->setFlash('error', 'Password must be at least 8 characters');
                } elseif ($this->userModel->updatePassword($userId, $currentPassword, $newPassword)) {
                    $this->setFlash('success', 'Password updated successfully');
                } else {
                    $this->setFlash('error', 'Current password is incorrect');
                }
            }
        }

        $this->view('user/profile', [
            'user' => $user,
            'title' => 'My Profile'
        ]);
    }
}