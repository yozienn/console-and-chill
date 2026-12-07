<?php
// Include database connection
require_once __DIR__ . '/../../config/db_connect.php';

// Include User model and AuthController
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../controllers/AuthController.php';

// Start the session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("Location: " . $config['base_url'] . "/app/views/auth/login.php");
    exit;
}

// Create AuthController instance
$authController = new AuthController($conn);

// Get user data
$userModel = new User($conn);
$user = $userModel->getUserById($_SESSION["id"]);

// Initialize variables
$successMessage = "";
$errors = [];

// Check if we're coming from a booking page
$fromBooking = false;
$bookingParams = [];

// Check for room_id in GET parameters (direct access)
if (isset($_GET['room_id'])) {
    $fromBooking = true;
    // Collect all booking parameters
    $bookingParams = [
        'room_id' => $_GET['room_id'] ?? '',
        'check_in' => $_GET['check_in'] ?? '',
        'check_out' => $_GET['check_out'] ?? '',
        'adults' => $_GET['adults'] ?? '1',
        'children' => $_GET['children'] ?? '0',
        'infants' => $_GET['infants'] ?? '0',
        'pets' => $_GET['pets'] ?? '0'
    ];
}

// Check for room_id in POST parameters (form submission)
if (isset($_POST['room_id'])) {
    $fromBooking = true;
    // Collect all booking parameters
    $bookingParams = [
        'room_id' => $_POST['room_id'] ?? '',
        'check_in' => $_POST['check_in'] ?? '',
        'check_out' => $_POST['check_out'] ?? '',
        'adults' => $_POST['adults'] ?? '1',
        'children' => $_POST['children'] ?? '0',
        'infants' => $_POST['infants'] ?? '0',
        'pets' => $_POST['pets'] ?? '0'
    ];
}

// Store booking parameters in session to persist across form submissions
if ($fromBooking) {
    $_SESSION['booking_params'] = $bookingParams;
} elseif (isset($_SESSION['booking_params'])) {
    // Retrieve from session if available
    $fromBooking = true;
    $bookingParams = $_SESSION['booking_params'];
}

// Handle profile update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_profile"])) {
    // Get form data
    $profileData = [
        'first_name' => $_POST['first_name'] ?? $user['first_name'],
        'last_name' => $_POST['last_name'] ?? $user['last_name'],
        'email' => $_POST['email'] ?? $user['email'],
        'phone' => $_POST['phone'] ?? $user['phone'],
        'street_address' => $_POST['street_address'] ?? $user['street_address'],
        'barangay' => $_POST['barangay'] ?? $user['barangay'],
        'city' => $_POST['city'] ?? $user['city'],
        'province' => $_POST['province'] ?? $user['province'],
        'postal_code' => $_POST['postal_code'] ?? $user['postal_code'],
        'country' => 'Philippines' // Always set to Philippines
    ];
    
    // Check if any changes were made
    $changes_made = false;
    foreach ($profileData as $key => $value) {
        if ($key !== 'country' && $value != $user[$key]) {
            $changes_made = true;
            break;
        }
    }
    
    // Only process update if changes were made
    if ($changes_made) {
        // Process profile update
        $result = $authController->updateProfile($_SESSION["id"], $profileData);
        
        // Set variables based on result
        if ($result['success']) {
            $successMessage = $result['message'];
            // Refresh user data
            $user = $userModel->getUserById($_SESSION["id"]);
            
            // Redirect after successful update
            if ($fromBooking && !empty($bookingParams['room_id'])) {
                // Redirect to booking page with parameters
                header("Location: " . $config['base_url'] . "/app/views/booking/create.php?" . http_build_query($bookingParams));
                exit;
            } else {
                // Redirect to branch page if no booking in progress
                header("Location: " . $config['base_url'] . "/app/views/branches/branch-page.php");
                exit;
            }
        } else {
            $errors = $result['errors'];
        }
    } else {
        // No changes were made, but still redirect
        if ($fromBooking && !empty($bookingParams['room_id'])) {
            // Redirect to booking page with parameters
            header("Location: " . $config['base_url'] . "/app/views/booking/create.php?" . http_build_query($bookingParams));
            exit;
        } else {
            // Redirect to branch page if no booking in progress
            header("Location: " . $config['base_url'] . "/app/views/branches/branch-page.php");
            exit;
        }
    }
}

// Handle password change
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["change_password"])) {
    // Get form data
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // Process password change
    $result = $authController->changePassword($_SESSION["id"], $currentPassword, $newPassword, $confirmPassword);
    
    // Set variables based on result
    if ($result['success']) {
        $successMessage = $result['message'];
    } else {
        $errors = $result['errors'];
    }
}

// Include the header
include __DIR__ . '/../includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Console and Chill</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#341f0e', // Text color
                        secondary: '#6a5d51', // Button color
                        background: '#f1f1f1', // Background color
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    borderRadius: {
                        'xl': '1rem',
                        '2xl': '1.5rem',
                    }
                }
            }
        }
    </script>
    
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f8f7f5;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%236a5d51' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        
        .form-container {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
        
        .input-field {
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
        }
        
        .input-field:focus {
            border-color: #6a5d51;
            box-shadow: 0 0 0 3px rgba(106, 93, 81, 0.2);
        }
        
        .btn-primary {
            background-color: #6a5d51;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: #341f0e;
            transform: translateY(-2px);
        }
        
        .tab-active {
            border-bottom: 2px solid #6a5d51;
            color: #341f0e;
        }
        
        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-fade-in {
            animation: fadeIn 0.6s ease-out forwards;
        }
        
        .form-container {
            animation: fadeIn 0.6s ease-out forwards;
        }
        
        .required-asterisk {
            color: #e53e3e;
            margin-left: 2px;
        }
        
        .readonly-field {
            background-color: #f3f4f6;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <div class="min-h-screen pt-32 pb-16 px-4">
        <div class="container mx-auto max-w-5xl">
            <h1 class="text-3xl font-bold text-primary mb-8">My Account</h1>
            
            <!-- Success Message (if any) -->
            <?php if (!empty($successMessage)): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                    <p><?php echo $successMessage; ?></p>
                </div>
            <?php endif; ?>
            
            <!-- Tabs -->
            <div class="mb-8 border-b border-gray-200">
                <ul class="flex flex-wrap -mb-px text-sm font-medium text-center">
                    <li class="mr-2">
                        <a href="#profile" class="inline-block p-4 tab-active" id="profile-tab">
                            Profile Information
                        </a>
                    </li>
                    <li class="mr-2">
                        <a href="#password" class="inline-block p-4 text-gray-500 hover:text-primary" id="password-tab">
                            Change Password
                        </a>
                    </li>
                    <li class="mr-2">
                        <a href="#orders" class="inline-block p-4 text-gray-500 hover:text-primary" id="orders-tab">
                            My Bookings
                        </a>
                    </li>
                    <li class="mr-2">
                        <a href="#cancellation" class="inline-block p-4 text-gray-500 hover:text-primary" id="cancellation-tab">
                            Cancellation Policy
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Tab Content -->
            <div class="form-container rounded-2xl shadow-xl p-8 md:p-10">
                <!-- Profile Information Tab -->
                <div id="profile-content" class="tab-content">
                    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"] . ($fromBooking ? '?' . http_build_query($bookingParams) : '')); ?>" class="space-y-6">
                        <input type="hidden" name="update_profile" value="1">
                        <?php if ($fromBooking): ?>
                            <?php foreach ($bookingParams as $key => $value): ?>
                                <input type="hidden" name="<?php echo $key; ?>" value="<?php echo htmlspecialchars($value); ?>">
                            <?php endforeach; ?>
                        <?php endif; ?>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- First Name -->
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">
                                    First Name<span class="required-asterisk">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    id="first_name" 
                                    name="first_name" 
                                    value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>"
                                    class="input-field w-full px-4 py-3 rounded-xl focus:outline-none"
                                    required
                                >
                                <?php if (isset($errors["first_name"])): ?>
                                    <p class="text-red-500 text-xs mt-1"><?php echo $errors["first_name"]; ?></p>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Last Name -->
                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">
                                    Last Name<span class="required-asterisk">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    id="last_name" 
                                    name="last_name" 
                                    value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>"
                                    class="input-field w-full px-4 py-3 rounded-xl focus:outline-none"
                                    required
                                >
                                <?php if (isset($errors["last_name"])): ?>
                                    <p class="text-red-500 text-xs mt-1"><?php echo $errors["last_name"]; ?></p>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                    Email Address<span class="required-asterisk">*</span>
                                </label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>"
                                    class="input-field w-full px-4 py-3 rounded-xl focus:outline-none"
                                    required
                                >
                                <?php if (isset($errors["email"])): ?>
                                    <p class="text-red-500 text-xs mt-1"><?php echo $errors["email"]; ?></p>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Phone -->
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                                    Phone Number<span class="required-asterisk">*</span>
                                </label>
                                <input 
                                    type="tel" 
                                    id="phone" 
                                    name="phone" 
                                    value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"
                                    class="input-field w-full px-4 py-3 rounded-xl focus:outline-none"
                                    placeholder="+63 (XX) YYY ZZZZ"
                                    required
                                >
                                <p class="text-xs text-gray-500 mt-1">Format: +63 followed by 10 digits</p>
                                <?php if (isset($errors["phone"])): ?>
                                    <p class="text-red-500 text-xs mt-1"><?php echo $errors["phone"]; ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <h3 class="text-lg font-semibold text-primary mt-6 mb-4">Address Information</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Street Address -->
                            <div class="md:col-span-2">
                                <label for="street_address" class="block text-sm font-medium text-gray-700 mb-1">
                                    Street Address<span class="required-asterisk">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    id="street_address" 
                                    name="street_address" 
                                    value="<?php echo htmlspecialchars($user['street_address'] ?? ''); ?>"
                                    class="input-field w-full px-4 py-3 rounded-xl focus:outline-none"
                                    required
                                >
                            </div>
                            
                            <!-- Barangay -->
                            <div>
                                <label for="barangay" class="block text-sm font-medium text-gray-700 mb-1">
                                    Barangay<span class="required-asterisk">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    id="barangay" 
                                    name="barangay" 
                                    value="<?php echo htmlspecialchars($user['barangay'] ?? ''); ?>"
                                    class="input-field w-full px-4 py-3 rounded-xl focus:outline-none"
                                    required
                                >
                            </div>
                            
                            <!-- City -->
                            <div>
                                <label for="city" class="block text-sm font-medium text-gray-700 mb-1">
                                    City<span class="required-asterisk">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    id="city" 
                                    name="city" 
                                    value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>"
                                    class="input-field w-full px-4 py-3 rounded-xl focus:outline-none"
                                    required
                                >
                            </div>
                            
                            <!-- Province -->
                            <div>
                                <label for="province" class="block text-sm font-medium text-gray-700 mb-1">
                                    Province<span class="required-asterisk">*</span>
                                </label>
                                <select 
                                    id="province" 
                                    name="province" 
                                    class="input-field w-full px-4 py-3 rounded-xl focus:outline-none"
                                    required
                                >
                                    <option value="" disabled <?php echo empty($user['province']) ? 'selected' : ''; ?>>Select Province</option>
                                    <option value="Abra" <?php echo ($user['province'] == 'Abra') ? 'selected' : ''; ?>>Abra</option>
                                    <option value="Agusan del Norte" <?php echo ($user['province'] == 'Agusan del Norte') ? 'selected' : ''; ?>>Agusan del Norte</option>
                                    <option value="Agusan del Sur" <?php echo ($user['province'] == 'Agusan del Sur') ? 'selected' : ''; ?>>Agusan del Sur</option>
                                    <option value="Aklan" <?php echo ($user['province'] == 'Aklan') ? 'selected' : ''; ?>>Aklan</option>
                                    <option value="Albay" <?php echo ($user['province'] == 'Albay') ? 'selected' : ''; ?>>Albay</option>
                                    <option value="Antique" <?php echo ($user['province'] == 'Antique') ? 'selected' : ''; ?>>Antique</option>
                                    <option value="Apayao" <?php echo ($user['province'] == 'Apayao') ? 'selected' : ''; ?>>Apayao</option>
                                    <option value="Aurora" <?php echo ($user['province'] == 'Aurora') ? 'selected' : ''; ?>>Aurora</option>
                                    <option value="Basilan" <?php echo ($user['province'] == 'Basilan') ? 'selected' : ''; ?>>Basilan</option>
                                    <option value="Bataan" <?php echo ($user['province'] == 'Bataan') ? 'selected' : ''; ?>>Bataan</option>
                                    <option value="Batanes" <?php echo ($user['province'] == 'Batanes') ? 'selected' : ''; ?>>Batanes</option>
                                    <option value="Batangas" <?php echo ($user['province'] == 'Batangas') ? 'selected' : ''; ?>>Batangas</option>
                                    <option value="Benguet" <?php echo ($user['province'] == 'Benguet') ? 'selected' : ''; ?>>Benguet</option>
                                    <option value="Biliran" <?php echo ($user['province'] == 'Biliran') ? 'selected' : ''; ?>>Biliran</option>
                                    <option value="Bohol" <?php echo ($user['province'] == 'Bohol') ? 'selected' : ''; ?>>Bohol</option>
                                    <option value="Bukidnon" <?php echo ($user['province'] == 'Bukidnon') ? 'selected' : ''; ?>>Bukidnon</option>
                                    <option value="Bulacan" <?php echo ($user['province'] == 'Bulacan') ? 'selected' : ''; ?>>Bulacan</option>
                                    <option value="Cagayan" <?php echo ($user['province'] == 'Cagayan') ? 'selected' : ''; ?>>Cagayan</option>
                                    <option value="Camarines Norte" <?php echo ($user['province'] == 'Camarines Norte') ? 'selected' : ''; ?>>Camarines Norte</option>
                                    <option value="Camarines Sur" <?php echo ($user['province'] == 'Camarines Sur') ? 'selected' : ''; ?>>Camarines Sur</option>
                                    <option value="Camiguin" <?php echo ($user['province'] == 'Camiguin') ? 'selected' : ''; ?>>Camiguin</option>
                                    <option value="Capiz" <?php echo ($user['province'] == 'Capiz') ? 'selected' : ''; ?>>Capiz</option>
                                    <option value="Catanduanes" <?php echo ($user['province'] == 'Catanduanes') ? 'selected' : ''; ?>>Catanduanes</option>
                                    <option value="Cavite" <?php echo ($user['province'] == 'Cavite') ? 'selected' : ''; ?>>Cavite</option>
                                    <option value="Cebu" <?php echo ($user['province'] == 'Cebu') ? 'selected' : ''; ?>>Cebu</option>
                                    <option value="Cotabato" <?php echo ($user['province'] == 'Cotabato') ? 'selected' : ''; ?>>Cotabato</option>
                                    <option value="Davao de Oro" <?php echo ($user['province'] == 'Davao de Oro') ? 'selected' : ''; ?>>Davao de Oro</option>
                                    <option value="Davao del Norte" <?php echo ($user['province'] == 'Davao del Norte') ? 'selected' : ''; ?>>Davao del Norte</option>
                                    <option value="Davao del Sur" <?php echo ($user['province'] == 'Davao del Sur') ? 'selected' : ''; ?>>Davao del Sur</option>
                                    <option value="Davao Occidental" <?php echo ($user['province'] == 'Davao Occidental') ? 'selected' : ''; ?>>Davao Occidental</option>
                                    <option value="Davao Oriental" <?php echo ($user['province'] == 'Davao Oriental') ? 'selected' : ''; ?>>Davao Oriental</option>
                                    <option value="Dinagat Islands" <?php echo ($user['province'] == 'Dinagat Islands') ? 'selected' : ''; ?>>Dinagat Islands</option>
                                    <option value="Eastern Samar" <?php echo ($user['province'] == 'Eastern Samar') ? 'selected' : ''; ?>>Eastern Samar</option>
                                    <option value="Guimaras" <?php echo ($user['province'] == 'Guimaras') ? 'selected' : ''; ?>>Guimaras</option>
                                    <option value="Ifugao" <?php echo ($user['province'] == 'Ifugao') ? 'selected' : ''; ?>>Ifugao</option>
                                    <option value="Ilocos Norte" <?php echo ($user['province'] == 'Ilocos Norte') ? 'selected' : ''; ?>>Ilocos Norte</option>
                                    <option value="Ilocos Sur" <?php echo ($user['province'] == 'Ilocos Sur') ? 'selected' : ''; ?>>Ilocos Sur</option>
                                    <option value="Iloilo" <?php echo ($user['province'] == 'Iloilo') ? 'selected' : ''; ?>>Iloilo</option>
                                    <option value="Isabela" <?php echo ($user['province'] == 'Isabela') ? 'selected' : ''; ?>>Isabela</option>
                                    <option value="Kalinga" <?php echo ($user['province'] == 'Kalinga') ? 'selected' : ''; ?>>Kalinga</option>
                                    <option value="La Union" <?php echo ($user['province'] == 'La Union') ? 'selected' : ''; ?>>La Union</option>
                                    <option value="Laguna" <?php echo ($user['province'] == 'Laguna') ? 'selected' : ''; ?>>Laguna</option>
                                    <option value="Lanao del Norte" <?php echo ($user['province'] == 'Lanao del Norte') ? 'selected' : ''; ?>>Lanao del Norte</option>
                                    <option value="Lanao del Sur" <?php echo ($user['province'] == 'Lanao del Sur') ? 'selected' : ''; ?>>Lanao del Sur</option>
                                    <option value="Leyte" <?php echo ($user['province'] == 'Leyte') ? 'selected' : ''; ?>>Leyte</option>
                                    <option value="Maguindanao" <?php echo ($user['province'] == 'Maguindanao') ? 'selected' : ''; ?>>Maguindanao</option>
                                    <option value="Marinduque" <?php echo ($user['province'] == 'Marinduque') ? 'selected' : ''; ?>>Marinduque</option>
                                    <option value="Masbate" <?php echo ($user['province'] == 'Masbate') ? 'selected' : ''; ?>>Masbate</option>
                                    <option value="Metro Manila" <?php echo ($user['province'] == 'Metro Manila') ? 'selected' : ''; ?>>Metro Manila</option>
                                    <option value="Misamis Occidental" <?php echo ($user['province'] == 'Misamis Occidental') ? 'selected' : ''; ?>>Misamis Occidental</option>
                                    <option value="Misamis Oriental" <?php echo ($user['province'] == 'Misamis Oriental') ? 'selected' : ''; ?>>Misamis Oriental</option>
                                    <option value="Mountain Province" <?php echo ($user['province'] == 'Mountain Province') ? 'selected' : ''; ?>>Mountain Province</option>
                                    <option value="Negros Occidental" <?php echo ($user['province'] == 'Negros Occidental') ? 'selected' : ''; ?>>Negros Occidental</option>
                                    <option value="Negros Oriental" <?php echo ($user['province'] == 'Negros Oriental') ? 'selected' : ''; ?>>Negros Oriental</option>
                                    <option value="Northern Samar" <?php echo ($user['province'] == 'Northern Samar') ? 'selected' : ''; ?>>Northern Samar</option>
                                    <option value="Nueva Ecija" <?php echo ($user['province'] == 'Nueva Ecija') ? 'selected' : ''; ?>>Nueva Ecija</option>
                                    <option value="Nueva Vizcaya" <?php echo ($user['province'] == 'Nueva Vizcaya') ? 'selected' : ''; ?>>Nueva Vizcaya</option>
                                    <option value="Occidental Mindoro" <?php echo ($user['province'] == 'Occidental Mindoro') ? 'selected' : ''; ?>>Occidental Mindoro</option>
                                    <option value="Oriental Mindoro" <?php echo ($user['province'] == 'Oriental Mindoro') ? 'selected' : ''; ?>>Oriental Mindoro</option>
                                    <option value="Palawan" <?php echo ($user['province'] == 'Palawan') ? 'selected' : ''; ?>>Palawan</option>
                                    <option value="Pampanga" <?php echo ($user['province'] == 'Pampanga') ? 'selected' : ''; ?>>Pampanga</option>
                                    <option value="Pangasinan" <?php echo ($user['province'] == 'Pangasinan') ? 'selected' : ''; ?>>Pangasinan</option>
                                    <option value="Quezon" <?php echo ($user['province'] == 'Quezon') ? 'selected' : ''; ?>>Quezon</option>
                                    <option value="Quirino" <?php echo ($user['province'] == 'Quirino') ? 'selected' : ''; ?>>Quirino</option>
                                    <option value="Rizal" <?php echo ($user['province'] == 'Rizal') ? 'selected' : ''; ?>>Rizal</option>
                                    <option value="Romblon" <?php echo ($user['province'] == 'Romblon') ? 'selected' : ''; ?>>Romblon</option>
                                    <option value="Samar" <?php echo ($user['province'] == 'Samar') ? 'selected' : ''; ?>>Samar</option>
                                    <option value="Sarangani" <?php echo ($user['province'] == 'Sarangani') ? 'selected' : ''; ?>>Sarangani</option>
                                    <option value="Siquijor" <?php echo ($user['province'] == 'Siquijor') ? 'selected' : ''; ?>>Siquijor</option>
                                    <option value="Sorsogon" <?php echo ($user['province'] == 'Sorsogon') ? 'selected' : ''; ?>>Sorsogon</option>
                                    <option value="South Cotabato" <?php echo ($user['province'] == 'South Cotabato') ? 'selected' : ''; ?>>South Cotabato</option>
                                    <option value="Southern Leyte" <?php echo ($user['province'] == 'Southern Leyte') ? 'selected' : ''; ?>>Southern Leyte</option>
                                    <option value="Sultan Kudarat" <?php echo ($user['province'] == 'Sultan Kudarat') ? 'selected' : ''; ?>>Sultan Kudarat</option>
                                    <option value="Sulu" <?php echo ($user['province'] == 'Sulu') ? 'selected' : ''; ?>>Sulu</option>
                                    <option value="Surigao del Norte" <?php echo ($user['province'] == 'Surigao del Norte') ? 'selected' : ''; ?>>Surigao del Norte</option>
                                    <option value="Surigao del Sur" <?php echo ($user['province'] == 'Surigao del Sur') ? 'selected' : ''; ?>>Surigao del Sur</option>
                                    <option value="Tarlac" <?php echo ($user['province'] == 'Tarlac') ? 'selected' : ''; ?>>Tarlac</option>
                                    <option value="Tawi-Tawi" <?php echo ($user['province'] == 'Tawi-Tawi') ? 'selected' : ''; ?>>Tawi-Tawi</option>
                                    <option value="Zambales" <?php echo ($user['province'] == 'Zambales') ? 'selected' : ''; ?>>Zambales</option>
                                    <option value="Zamboanga del Norte" <?php echo ($user['province'] == 'Zamboanga del Norte') ? 'selected' : ''; ?>>Zamboanga del Norte</option>
                                    <option value="Zamboanga del Sur" <?php echo ($user['province'] == 'Zamboanga del Sur') ? 'selected' : ''; ?>>Zamboanga del Sur</option>
                                    <option value="Zamboanga Sibugay" <?php echo ($user['province'] == 'Zamboanga Sibugay') ? 'selected' : ''; ?>>Zamboanga Sibugay</option>
                                </select>
                            </div>
                            
                            <!-- Postal Code -->
                            <div>
                                <label for="postal_code" class="block text-sm font-medium text-gray-700 mb-1">
                                    Postal Code<span class="required-asterisk">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    id="postal_code" 
                                    name="postal_code" 
                                    value="<?php echo htmlspecialchars($user['postal_code'] ?? ''); ?>"
                                    class="input-field w-full px-4 py-3 rounded-xl focus:outline-none"
                                    maxlength="4"
                                    pattern="[0-9]{4}"
                                    title="Postal code must be exactly 4 digits"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').substring(0, 4);"
                                    required
                                >
                                <p class="text-xs text-gray-500 mt-1">Enter a 4-digit postal code</p>
                            </div>
                            
                            <!-- Country (Read-only) -->
                            <div>
                                <label for="country" class="block text-sm font-medium text-gray-700 mb-1">
                                    Country<span class="required-asterisk"></span>
                                </label>
                                <input 
                                    type="text" 
                                    id="country" 
                                    name="country" 
                                    value="Philippines"
                                    class="input-field readonly-field w-full px-4 py-3 rounded-xl focus:outline-none"
                                    readonly
                                >
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <div class="mt-8 flex flex-col md:flex-row gap-4">
                            <button 
                                type="submit" 
                                class="btn-primary py-3 px-4 rounded-xl text-white font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-secondary flex-1"
                            >
                                Update Profile
                            </button>
                            
                            <?php if ($fromBooking): ?>
                            <a 
                                href="<?php echo $config['base_url']; ?>/app/views/booking/create.php?<?php echo http_build_query($bookingParams); ?>" 
                                class="border-2 border-secondary text-secondary py-3 px-4 rounded-xl font-medium text-center hover:bg-secondary/5 transition-all duration-300 flex items-center justify-center flex-1"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                Back to Booking
                            </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
                
                <!-- Change Password Tab -->
                <div id="password-content" class="tab-content hidden">
                    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"] . ($fromBooking ? '?' . http_build_query($bookingParams) : '')); ?>" class="space-y-6">
                        <input type="hidden" name="change_password" value="1">
                        <?php if ($fromBooking): ?>
                            <?php foreach ($bookingParams as $key => $value): ?>
                                <input type="hidden" name="<?php echo $key; ?>" value="<?php echo htmlspecialchars($value); ?>">
                            <?php endforeach; ?>
                        <?php endif; ?>
                        
                        <!-- Current Password -->
                        <div>
                            <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1">
                                Current Password<span class="required-asterisk">*</span>
                            </label>
                            <div class="relative">
                                <input 
                                    type="password" 
                                    id="current_password" 
                                    name="current_password" 
                                    class="input-field w-full px-4 py-3 rounded-xl focus:outline-none"
                                    placeholder="••••••••"
                                    required
                                >
                                <button 
                                    type="button" 
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 focus:outline-none"
                                    onclick="togglePasswordVisibility('current_password')"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                            <?php if (isset($errors["currentPassword"])): ?>
                                <p class="text-red-500 text-xs mt-1"><?php echo $errors["currentPassword"]; ?></p>
                            <?php endif; ?>
                        </div>
                        
                        <!-- New Password -->
                        <div>
                            <label for="new_password" class="block text-sm font-medium text-gray-700 mb-1">
                                New Password<span class="required-asterisk">*</span>
                            </label>
                            <div class="relative">
                                <input 
                                    type="password" 
                                    id="new_password" 
                                    name="new_password" 
                                    class="input-field w-full px-4 py-3 rounded-xl focus:outline-none"
                                    placeholder="••••••••"
                                    required
                                >
                                <button 
                                    type="button" 
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 focus:outline-none"
                                    onclick="togglePasswordVisibility('new_password')"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                            <div id="passwordRequirements" class="mt-2 text-xs">
                                <p>Password must:</p>
                                <p>- Be at least 8 characters long</p>
                                <p>- Contain at least 1 special character</p>
                            </div>
                            <?php if (isset($errors["newPassword"])): ?>
                                <p class="text-red-500 text-xs mt-1"><?php echo $errors["newPassword"]; ?></p>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Confirm New Password -->
                        <div>
                            <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-1">
                                Confirm New Password<span class="required-asterisk">*</span>
                            </label>
                            <div class="relative">
                                <input 
                                    type="password" 
                                    id="confirm_password" 
                                    name="confirm_password" 
                                    class="input-field w-full px-4 py-3 rounded-xl focus:outline-none"
                                    placeholder="••••••••"
                                    required
                                >
                                <button 
                                    type="button" 
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 focus:outline-none"
                                    onclick="togglePasswordVisibility('confirm_password')"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                            <?php if (isset($errors["confirmPassword"])): ?>
                                <p class="text-red-500 text-xs mt-1"><?php echo $errors["confirmPassword"]; ?></p>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Submit Button -->
                        <div class="mt-8">
                            <button 
                                type="submit" 
                                class="btn-primary w-full py-3 px-4 rounded-xl text-white font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-secondary"
                            >
                                <?php echo $fromBooking ? 'Update Profile & Continue Booking' : 'Update Profile'; ?>
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- My Bookings Tab -->
                <div id="orders-content" class="tab-content hidden">
                    <?php
                    // Include Booking model
                    require_once __DIR__ . '/../../models/Booking.php';
                    
                    // Create Booking instance
                    $bookingModel = new Booking($conn);
                    
                    // Get user's bookings
                    $bookings = $bookingModel->getUserBookings($_SESSION["id"]);
                    
                    if (empty($bookings)):
                    ?>
                    <div class="text-center py-8">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-700 mb-2">No Bookings Yet</h3>
                        <p class="text-gray-500 mb-6">You haven't made any bookings yet. Start exploring our gaming rooms!</p>
                        <a href="<?php echo $config['base_url']; ?>/public/rooms.php" class="btn-primary inline-block py-2 px-6 rounded-xl text-white font-medium">
                            Browse Rooms
                        </a>
                    </div>
                    <?php else: ?>
                    <div class="space-y-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Your Bookings</h3>
                        
                        <?php foreach ($bookings as $booking): ?>
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm">
                            <div class="p-4 sm:p-6">
                                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4">
                                    <div>
                                        <h4 class="font-semibold text-primary"><?php echo htmlspecialchars($booking['room_name']); ?></h4>
                                        <p class="text-sm text-gray-600"><?php echo htmlspecialchars($booking['branch_name']); ?></p>
                                    </div>
                                    <div class="mt-2 sm:mt-0">
                                        <?php
                                        $statusClass = '';
                                        $statusText = '';
                                        
                                        switch($booking['status']) {
                                            case 'pending':
                                                $statusClass = 'bg-yellow-100 text-yellow-800';
                                                $statusText = 'Pending';
                                                break;
                                            case 'confirmed':
                                                $statusClass = 'bg-green-100 text-green-800';
                                                $statusText = 'Confirmed';
                                                break;
                                            case 'cancelled':
                                                $statusClass = 'bg-red-100 text-red-800';
                                                $statusText = 'Cancelled';
                                                break;
                                            case 'completed':
                                                $statusClass = 'bg-blue-100 text-blue-800';
                                                $statusText = 'Completed';
                                                break;
                                            default:
                                                $statusClass = 'bg-gray-100 text-gray-800';
                                                $statusText = ucfirst($booking['status']);
                                        }
                                        ?>
                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-medium <?php echo $statusClass; ?>">
                                            <?php echo $statusText; ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <p class="text-xs text-gray-500">Booking Reference</p>
                                        <p class="text-sm font-medium"><?php echo isset($booking['booking_reference']) ? htmlspecialchars($booking['booking_reference']) : 'N/A'; ?></p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500">Dates</p>
                                        <p class="text-sm">
                                            <?php 
                                            $checkIn = isset($booking['check_in']) ? $booking['check_in'] : (isset($booking['start_date']) ? $booking['start_date'] : null);
                                            $checkOut = isset($booking['check_out']) ? $booking['check_out'] : (isset($booking['end_date']) ? $booking['end_date'] : null);
                                            
                                            if ($checkIn && $checkOut) {
                                                echo date('M j', strtotime($checkIn)) . ' - ' . date('M j, Y', strtotime($checkOut));
                                            } else {
                                                echo 'N/A';
                                            }
                                            ?>
                                        </p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500">Payment Status</p>
                                        <?php
                                        $paymentStatusClass = '';
                                        $paymentStatusText = '';
                                        
                                        $paymentStatus = isset($booking['payment_status']) ? $booking['payment_status'] : 'pending';
                                        
                                        switch($paymentStatus) {
                                            case 'pending':
                                                $paymentStatusClass = 'bg-yellow-100 text-yellow-800';
                                                $paymentStatusText = 'Pending';
                                                break;
                                            case 'completed':
                                                $paymentStatusClass = 'bg-green-100 text-green-800';
                                                $paymentStatusText = 'Paid';
                                                break;
                                            case 'failed':
                                                $paymentStatusClass = 'bg-red-100 text-red-800';
                                                $paymentStatusText = 'Failed';
                                                break;
                                            default:
                                                $paymentStatusClass = 'bg-gray-100 text-gray-800';
                                                $paymentStatusText = ucfirst($paymentStatus);
                                        }
                                        ?>
                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-medium <?php echo $paymentStatusClass; ?>">
                                            <?php echo $paymentStatusText; ?>
                                        </span>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500">Total Amount</p>
                                        <p class="text-sm font-medium">₱<?php echo number_format($booking['total_price'], 2); ?></p>
                                    </div>
                                </div>
                                
                                <div class="flex flex-wrap gap-2 pt-3 border-t border-gray-100">
                                    <a href="<?php echo $baseUrl; ?>/app/views/booking/confirmation.php?id=<?php echo $booking['id']; ?>" class="text-sm text-secondary hover:underline">
                                        View Details
                                    </a>
                                    <!---
                                    <?php if ($booking['status'] == 'pending' && $booking['payment_status'] == 'pending'): ?>
                                    <a href="<?php echo $baseUrl; ?>/app/views/booking/payment.php?id=<?php echo $booking['id']; ?>" class="text-sm text-secondary hover:underline">
                                        Complete Payment
                                    </a>
                                    <?php endif; ?>
                                    -->
                                    <?php if ($booking['status'] != 'cancelled' && $booking['status'] != 'completed' && $booking['status'] != 'failed' && $booking['status'] != 'confirmed'): ?>
                                        <a href="<?php echo $baseUrl; ?>/app/views/user/cancel-booking.php?id=<?php echo $booking['id']; ?>" class="text-sm text-red-600 hover:underline">
                                        Cancel Booking
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <!-- Cancellation Policy Tab -->
                <div id="cancellation-content" class="tab-content hidden">
                    <div class="space-y-6">
                        <h3 class="text-xl font-semibold text-primary mb-4">Cancellation Policy</h3>
                        
                        <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6">
                            <h4 class="text-lg font-medium text-primary mb-3">General Policy</h4>
                            <p class="text-gray-700 mb-4">
                                Free cancellation until 48 hours before check-in. After that, the first night is non-refundable. 
                                If you cancel within 24 hours of check-in, 50% of the total booking amount will be charged.
                            </p>
                            
                            <div class="mt-4 bg-yellow-50 border-l-4 border-yellow-400 p-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm text-yellow-700">
                                            Please note that cancellation policies may vary depending on the booking platform and special promotions.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Platform-specific policies -->
                            <div class="bg-white border border-gray-200 rounded-xl p-6">
                                <h4 class="text-lg font-medium text-primary mb-3">Cancellation Timeline</h4>
                                
                                <div class="space-y-4">
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0 h-5 w-5 relative mt-1">
                                            <div class="absolute h-full w-0.5 bg-gray-200 left-1/2 transform -translate-x-1/2"></div>
                                            <div class="absolute h-5 w-5 rounded-full border-2 border-secondary bg-white"></div>
                                        </div>
                                        <div class="ml-4">
                                            <h5 class="font-medium text-gray-800">More than 48 hours before check-in</h5>
                                            <p class="text-sm text-gray-600">Full refund available</p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0 h-5 w-5 relative mt-1">
                                            <div class="absolute h-full w-0.5 bg-gray-200 left-1/2 transform -translate-x-1/2"></div>
                                            <div class="absolute h-5 w-5 rounded-full border-2 border-yellow-500 bg-white"></div>
                                        </div>
                                        <div class="ml-4">
                                            <h5 class="font-medium text-gray-800">24-48 hours before check-in</h5>
                                            <p class="text-sm text-gray-600">First night is non-refundable</p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0 h-5 w-5 relative mt-1">
                                            <div class="absolute h-0 w-0.5 bg-gray-200 left-1/2 transform -translate-x-1/2"></div>
                                            <div class="absolute h-5 w-5 rounded-full border-2 border-red-500 bg-white"></div>
                                        </div>
                                        <div class="ml-4">
                                            <h5 class="font-medium text-gray-800">Less than 24 hours before check-in</h5>
                                            <p class="text-sm text-gray-600">50% of total booking amount is non-refundable</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white border border-gray-200 rounded-xl p-6">
                            <h4 class="text-lg font-medium text-primary mb-3">How to Cancel a Booking</h4>
                            
                            <ol class="list-decimal list-inside space-y-2 text-gray-700">
                                <li>Go to the "My Bookings" tab in your profile</li>
                                <li>Find the booking you wish to cancel</li>
                                <li>Click the "Cancel Booking" button</li>
                                <li>Confirm your cancellation</li>
                                <li>You will receive an email confirmation of your cancellation</li>
                            </ol>
                            
                            <div class="mt-4 bg-blue-50 border-l-4 border-blue-400 p-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm text-blue-700">
                                            If you have any questions about cancellations or need assistance, please contact our support team at <a href="mailto:contact@example.com" class="underline">contact@example.com</a> or call us at <a href="tel:+639123456789" class="underline">+63 912 345 6789</a>.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
 
    <!-- Include the footer -->
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    
    <script>
        // Tab switching functionality
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('[id$="-tab"]');
            const contents = document.querySelectorAll('.tab-content');
            
            // Function to switch tabs
            function switchTab(tabId) {
                // Hide all tab contents
                contents.forEach(content => {
                    content.classList.add('hidden');
                });
                
                // Remove active class from all tabs
                tabs.forEach(tab => {
                    tab.classList.remove('tab-active');
                    tab.classList.add('text-gray-500');
                });
                
                // Show the selected tab content
                const contentId = tabId.replace('-tab', '-content');
                document.getElementById(contentId).classList.remove('hidden');
                
                // Add active class to the selected tab
                document.getElementById(tabId).classList.add('tab-active');
                document.getElementById(tabId).classList.remove('text-gray-500');
            }
            
            // Add click event to tabs
            tabs.forEach(tab => {
                tab.addEventListener('click', function(e) {
                    e.preventDefault();
                    switchTab(this.id);
                });
            });
            
            // Check if URL has a hash
            if (window.location.hash) {
                const tabId = window.location.hash.substring(1) + '-tab';
                if (document.getElementById(tabId)) {
                    switchTab(tabId);
                }
            }
        });
        
        // Toggle password visibility
        function togglePasswordVisibility(inputId) {
            const input = document.getElementById(inputId);
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            
            // Toggle icon (optional enhancement)
            const button = input.nextElementSibling;
            const svg = button.querySelector('svg');
            
            if (type === 'text') {
                svg.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                `;
            } else {
                svg.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                `;
            }
        }
        
        // Password validation
        document.addEventListener('DOMContentLoaded', function() {
            const newPasswordInput = document.getElementById('new_password');
            const passwordFeedback = document.getElementById('passwordRequirements');
            const confirmPasswordInput = document.getElementById('confirm_password');
            
            if (newPasswordInput && passwordFeedback) {
                newPasswordInput.addEventListener('input', function() {
                    const password = this.value;
                    let feedback = '<p>Password must:</p>';
                    let isValid = true;
                    
                    // Check length
                    if (password.length < 8) {
                        feedback += '<p class="text-red-500">✗ Be at least 8 characters long</p>';
                        isValid = false;
                    } else {
                        feedback += '<p class="text-green-500">✓ Be at least 8 characters long</p>';
                    }
                    
                    // Check for special character
                    if (!/[^a-zA-Z0-9]/.test(password)) {
                        feedback += '<p class="text-red-500">✗ Contain at least 1 special character</p>';
                        isValid = false;
                    } else {
                        feedback += '<p class="text-green-500">✓ Contain at least 1 special character</p>';
                    }
                    
                    passwordFeedback.innerHTML = feedback;
                    
                    // Update visual feedback on the input
                    if (password.length > 0) {
                        if (isValid) {
                            newPasswordInput.classList.remove('border-red-500');
                            newPasswordInput.classList.add('border-green-500');
                        } else {
                            newPasswordInput.classList.remove('border-green-500');
                            newPasswordInput.classList.add('border-red-500');
                        }
                    } else {
                        newPasswordInput.classList.remove('border-red-500', 'border-green-500');
                    }
                });
            }
            
            // Check password match
            if (confirmPasswordInput && newPasswordInput) {
                confirmPasswordInput.addEventListener('input', function() {
                    if (this.value === newPasswordInput.value) {
                        this.classList.remove('border-red-500');
                        this.classList.add('border-green-500');
                    } else {
                        this.classList.remove('border-green-500');
                        this.classList.add('border-red-500');
                    }
                });
            }
            
            // Phone number formatting
            const phoneInput = document.getElementById('phone');
            if (phoneInput) {
                // Format phone number on input
                phoneInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, ''); // Remove non-digits
                    
                    // Ensure it starts with 63
                    if (!value.startsWith('63')) {
                        if (value.length > 0) {
                            value = '63' + value;
                        }
                    }
                    
                    // Add the + sign
                    if (value.length > 0) {
                        value = '+' + value;
                    }
                    
                    // Limit to +63 followed by 10 digits
                    if (value.length > 13) {
                        value = value.substring(0, 13);
                    }
                    
                    e.target.value = value;
                });
            }
        });

        // Show failure message modal
        function showFailureMessage(message) {
            document.getElementById('failureMessageText').textContent = message;
            document.getElementById('failureMessageModal').classList.remove('hidden');
        }

        // Show refund proof modal
        function showRefundProof(imagePath) {
            const baseUrl = '<?php echo $baseUrl; ?>';
            const fullPath = baseUrl + '/../' + imagePath;
            document.getElementById('refundProofImage').src = fullPath;
            document.getElementById('viewFullImageLink').href = fullPath;
            document.getElementById('refundProofModal').classList.remove('hidden');
        }

        // Close modal
        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
        }
    </script>
</body>
</html>
