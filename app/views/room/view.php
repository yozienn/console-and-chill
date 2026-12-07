<?php
// Include database connection
require_once __DIR__ . '/../../config/db_connect.php';

// Include required controllers
require_once __DIR__ . '/../../controllers/RoomController.php';
require_once __DIR__ . '/../../controllers/BranchController.php';
require_once __DIR__ . '/../../controllers/BookingController.php'; // Added BookingController

// Start the session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
$isLoggedIn = isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true;

// Check if user has completed their profile (address information)
$hasCompleteProfile = false;
if ($isLoggedIn) {
    require_once __DIR__ . '/../../models/User.php';
    $userModel = new User($conn);
    $user = $userModel->getUserById($_SESSION["id"]);
    $hasCompleteProfile = !empty($user['city']) && !empty($user['province']);
}

// Get room ID from URL parameter
$room_id = isset($_GET['id']) ? $_GET['id'] : null;

// Check if user has a confirmed booking for this room
$canReview = false;
if ($isLoggedIn && $room_id) {
    $stmt = $conn->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ? AND room_id = ? AND LOWER(status) = 'confirmed'");
    $stmt->execute([$_SESSION["id"], $room_id]);
    $canReview = $stmt->fetchColumn() > 0;
}

// Handle review form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review_submit'])) {
    // Only allow if user is logged in and has a confirmed booking
    if (!$isLoggedIn || !$canReview) {
        $review_message = '<div class="text-red-600 mb-2">You can only comment if you have a confirmed booking for this room.</div>';
    } else {
        $review_comment = trim($_POST['review_comment']);
        $user_id = $_SESSION["id"];
        $review_name = $user['first_name'] . ' ' . $user['last_name'];
        if ($review_name && $review_comment) {
            $stmt = $conn->prepare("INSERT INTO reviews (room_id, user_id, name, comment, created_at) VALUES (?, ?, ?, ?, NOW())");
            $stmt->execute([$room_id, $user_id, $review_name, $review_comment]);
            $review_message = '<div class="text-green-600 mb-2">Thank you for your review!</div>';
        } else {
            $review_message = '<div class="text-red-600 mb-2">Please enter your comment.</div>';
        }
    }
}

// If no room ID is provided, redirect to rooms page
if (!$room_id) {
    header("Location: " . $config['base_url'] . "/app/views/branch-page.php");
    exit;
}

// Create controller instances
$roomController = new RoomController();
$branchController = new BranchController();
$bookingController = new BookingController(); // Added BookingController instance

// Get room details
$room = $roomController->getRoom($room_id);

// If room doesn't exist, redirect to rooms page
if (!$room) {
    header("Location: " . $config['base_url'] . "/app/views/branch-page.php");
    exit;
}

// Get branch details
$branch = $branchController->getBranch($room['branch_id']);

// Include the header
include_once __DIR__ . '/../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review_submit'])) {
    // ... code to insert review ...
}

// After getting $room, add:
$stmt = $conn->prepare("SELECT name, comment, created_at FROM reviews WHERE room_id = ? ORDER BY created_at DESC");
$reviews = [];
if ($stmt->execute([$room_id])) {
    $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $room['name']; ?> - Console and Chill</title>
    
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
                        accent: '#6a5d51',    // Accent color
                        background: '#f1f1f1', // Background color
                        dark: '#1f1f1f',      // Dark color for contrast
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                        serif: ['Montserrat', 'serif'],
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
        /* Animation keyframes */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Apply animations */
        .animate-fade-in {
            opacity: 0;
            animation: fadeIn 0.8s ease-out forwards;
        }
        
        /* Stagger animations for children */
        .stagger-animation > * {
            opacity: 0;
            animation: fadeIn 0.8s ease-out forwards;
        }
        
        .stagger-animation > *:nth-child(1) { animation-delay: 0.1s; }
        .stagger-animation > *:nth-child(2) { animation-delay: 0.2s; }
        .stagger-animation > *:nth-child(3) { animation-delay: 0.3s; }
        .stagger-animation > *:nth-child(4) { animation-delay: 0.4s; }
        .stagger-animation > *:nth-child(5) { animation-delay: 0.5s; }
        
        /* Guest counter styles */
        .guest-counter {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .counter-btn {
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            border: 1px solid #e5e7eb;
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .counter-btn:hover:not(:disabled) {
            background-color: #f9fafb;
            border-color: #d1d5db;
        }
        
        .counter-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .counter-value {
            font-size: 1rem;
            font-weight: 500;
            width: 2rem;
            text-align: center;
        }
        
        /* Background pattern */
        .bg-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%236a5d51' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        
        /* Image gallery */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-template-rows: repeat(2, 200px);
            gap: 0.5rem;
        }
        
        .gallery-grid > div {
            cursor: pointer;
            overflow: hidden;
        }
        
        .gallery-grid > div img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .gallery-grid > div:hover img {
            transform: scale(1.05);
        }
        
        .gallery-main {
            grid-column: span 2;
            grid-row: span 2;
        }
        
        /* Tab styles */
        .tab-button {
            position: relative;
            padding-bottom: 0.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .tab-button:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: #6a5d51;
            transition: width 0.3s ease;
        }
        
        .tab-button.active {
            color: #6a5d51;
        }
        
        .tab-button.active:after {
            width: 100%;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        /* Image Modal Styles */
        .image-modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.9);
            overflow: auto;
        }
        
        .modal-content {
            margin: auto;
            display: block;
            width: 80%;
            max-width: 1200px;
            max-height: 80vh;
            object-fit: contain;
            animation: zoom 0.3s;
        }
        
        @keyframes zoom {
            from {transform: scale(0.1)}
            to {transform: scale(1)}
        }
        
        .modal-close {
            position: absolute;
            top: 20px;
            right: 35px;
            color: white;
            font-size: 40px;
            font-weight: bold;
            transition: 0.3s;
            cursor: pointer;
            z-index: 10000;
        }
        
        .modal-close:hover {
            color: #ccc;
        }
        
        .modal-prev,
        .modal-next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            color: white;
            font-size: 30px;
            font-weight: bold;
            padding: 16px;
            background-color: rgba(0,0,0,0.5);
            border-radius: 50%;
            cursor: pointer;
            transition: 0.3s;
            z-index: 10000;
        }
        
        .modal-prev {
            left: 20px;
        }
        
        .modal-next {
            right: 20px;
        }
        
        .modal-prev:hover,
        .modal-next:hover {
            background-color: rgba(0,0,0,0.8);
        }
        
        .modal-caption {
            margin: auto;
            display: block;
            width: 80%;
            max-width: 700px;
            text-align: center;
            color: white;
            padding: 10px 0;
            height: 50px;
        }
        
        .modal-thumbnails {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
            overflow-x: auto;
            padding: 10px;
        }
        
        .modal-thumbnail {
            width: 80px;
            height: 60px;
            object-fit: cover;
            cursor: pointer;
            opacity: 0.6;
            transition: 0.3s;
            border: 2px solid transparent;
        }
        
        .modal-thumbnail.active {
            opacity: 1;
            border-color: white;
        }
        
        .modal-thumbnail:hover {
            opacity: 1;
        }
        
        .modal-counter {
            position: absolute;
            top: 20px;
            left: 35px;
            color: white;
            font-size: 16px;
            z-index: 10000;
        }

        /* Availability feedback styles */
        .availability-feedback {
            padding: 0.75rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .availability-feedback.available {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .availability-feedback.unavailable {
            background-color: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .availability-feedback.checking {
            background-color: #f3f4f6;
            color: #4b5563;
            border: 1px solid #e5e7eb;
        }

        /* Date picker disabled dates */
        input[type="date"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
        }

        /* Disable dates in datepicker */
        input[type="date"].disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Style for disabled dates in the calendar */
        .flatpickr-day.flatpickr-disabled,
        .flatpickr-day.flatpickr-disabled:hover {
            color: rgba(72, 72, 72, 0.5);
            border-color: rgba(72, 72, 72, 0.15);
            background: none;
            cursor: not-allowed;
        }

        /* Disabled date styles */
        input[type="date"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
        }

        /* Custom styles for disabled dates */
        .date-disabled {
            color: #ccc;
            text-decoration: line-through;
            pointer-events: none;
        }

        /* Calendar popup styles */
        .calendar-popup {
            position: absolute;
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            z-index: 1000;
            padding: 12px;
            display: none;
        }

        .calendar-popup.active {
            display: block;
        }

        .calendar-popup .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .calendar-popup .calendar-days {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 4px;
        }

        .calendar-popup .calendar-day {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border-radius: 50%;
        }

        .calendar-popup .calendar-day:hover:not(.disabled) {
            background-color: #f3f4f6;
        }

        .calendar-popup .calendar-day.disabled {
            color: #ccc;
            text-decoration: line-through;
            cursor: not-allowed;
        }

        .calendar-popup .calendar-day.selected {
            background-color: #6a5d51;
            color: white;
        }
         /* Room details section */
         .room-details {
            background: #fff;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .room-details h2 {
            color: #333;
            margin-bottom: 15px;
            border-bottom: 2px solid #eee;
            padding-bottom: 5px;
        }

        .room-details img {
            width: 100%;
            height: auto;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .room-details p {
            margin-bottom: 10px;
            color: #666;
        }

        /* Booking form styles */
        .booking-form {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .booking-form h3 {
            color: #333;
            margin-bottom: 15px;
            border-bottom: 2px solid #eee;
            padding-bottom: 5px;
        }

        .booking-form label {
            display: block;
            margin-bottom: 5px;
            color: #333;
        }

        .booking-form input[type="date"],
        .booking-form input[type="number"],
        .booking-form button {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box; /* Ensures padding doesn't affect width */
        }

        .booking-form button {
            background-color: #5cb85c;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .booking-form button:hover {
            background-color: #4cae4c;
        }

        /* Responsiveness */
        @media (max-width: 768px) {
            .container {
                width: 95%;
            }
        }

        /* Availability feedback */
        .availability-feedback {
            margin-top: 10px;
            padding: 10px;
            border-radius: 4px;
            text-align: center;
        }

        .availability-feedback.available {
            background-color: #dff0d8;
            color: #3c763d;
            border: 1px solid #d6e9c6;
        }

        .availability-feedback.unavailable {
            background-color: #f2dede;
            color: #a94442;
            border: 1px solid #ebccd1;
        }

        .availability-feedback.checking {
            background-color: #fcf8e3;
            color: #8a6d3b;
            border: 1px solid #faebcc;
        }

        .hidden {
            display: none;
        }

        /* Price breakdown styles */
        .price-breakdown {
            margin-top: 20px;
            padding: 15px;
            background-color: #f9f9f9;
            border: 1px solid #eee;
            border-radius: 4px;
        }

        .price-breakdown h4 {
            margin-bottom: 10px;
            color: #333;
        }

        .price-breakdown p {
            margin-bottom: 5px;
            color: #666;
        }

        /* Disabled date styles with cross-out effect */
        .date-disabled {
            color: #ccc !important;
            text-decoration: line-through !important;
            pointer-events: none !important;
            position: relative !important;
        }

        /* Cross line for booked dates */
        .cross-line {
            position: absolute;
            width: 100%;
            height: 1px;
            background-color: #ef4444;
            top: 50%;
            left: 0;
            transform: rotate(45deg);
            z-index: 10;
        }

        /* Calendar popup styles for booked dates */
        .flatpickr-day.flatpickr-disabled,
        .flatpickr-day.flatpickr-disabled:hover {
            color: rgba(72, 72, 72, 0.5);
            border-color: rgba(72, 72, 72, 0.15);
            background: none;
            cursor: not-allowed;
            text-decoration: line-through;
        }

        /* Max nights message */
        .max-nights-message {
            background-color: #fffbeb;
            border: 1px solid #fbbf24;
            color: #92400e;
            padding: 0.75rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
    </style>
</head>
<body class="bg-pattern">
    <div class="min-h-screen pt-32 pb-16">
        <!-- Room Gallery -->
        <div class="container mx-auto px-4 mb-12">
            <div class="gallery-grid rounded-2xl overflow-hidden shadow-lg animate-fade-in">
                <?php
                // Get room gallery images
                $galleryImages = $room['gallery_images'];
                
                // Create an array to store all images (main + gallery)
                $allImages = [];
                
                // Add the main room image as the first image if it exists
                if (!empty($room['image'])) {
                    $mainImage = [
                        'id' => 0,
                        'room_id' => $room_id,
                        'image_path' => $room['image'],
                        'alt_text' => $room['name'] . ' - Main Image',
                        'description' => '',
                        'is_main' => 1,
                        'display_order' => 0
                    ];
                    $allImages[] = $mainImage;
                }
                
                // Add gallery images if they exist
                if (!empty($galleryImages)) {
                    foreach ($galleryImages as $image) {
                        $allImages[] = $image;
                    }
                }
                
                // Check if we have any images
                if (!empty($allImages)) {
                    // Display the main image (first in the array)
                    echo '<div class="gallery-main cursor-pointer" onclick="openModal(0)">';
                    echo '<img src="../../../' . htmlspecialchars($allImages[0]['image_path']) . '" alt="' . htmlspecialchars($allImages[0]['alt_text']) . '" class="w-full h-full object-cover transition-transform duration-300 hover:scale-105">';
                    echo '<div class="absolute top-4 left-4 bg-white bg-opacity-80 px-3 py-1 rounded-full">';
                    echo '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary inline-block mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">';
                    echo '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />';
                    echo '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />';
                    echo '</svg>';
                    echo '<span class="font-medium">1/' . count($allImages) . '</span>';
                    echo '</div>';
                    echo '</div>';
                    
                    // Display the rest of the images (skip the main one)
                    for ($i = 1; $i < count($allImages) && $i < 5; $i++) {
                        echo '<div class="cursor-pointer" onclick="openModal(' . $i . ')">';
                        echo '<img src="../../../' . htmlspecialchars($allImages[$i]['image_path']) . '" alt="' . htmlspecialchars($allImages[$i]['alt_text']) . '" class="w-full h-full object-cover transition-transform duration-300 hover:scale-105">';
                        echo '</div>';
                    }
                } else {
                    // Fallback if no images are found
                    echo '<div class="gallery-main">';
                    echo '<img src="../../../images/room3.jpg" alt="' . $room['name'] . '" class="w-full h-full object-cover">';
                    echo '</div>';
                    
                    // Add placeholder images if no gallery images
                    for ($i = 0; $i < 4; $i++) {
                        echo '<div>';
                        echo '<img src="../../../images/room-placeholder.jpg" alt="Room Image" class="w-full h-full object-cover">';
                        echo '</div>';
                    }
                }
                ?>
            </div>
        </div>
        
        <!-- Image Modal -->
        <div id="imageModal" class="image-modal">
            <span class="modal-close" onclick="closeModal()">&times;</span>
            <span class="modal-counter" id="modalCounter">1/5</span>
            <span class="modal-prev" onclick="changeImage(-1)">&#10094;</span>
            <span class="modal-next" onclick="changeImage(1)">&#10095;</span>
            <img class="modal-content" id="modalImage">
            <div class="modal-caption" id="modalCaption"></div>
            <div class="modal-thumbnails" id="modalThumbnails"></div>
        </div>
        
        <!-- Room Details -->
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Left Column - Room Information -->
                <div class="lg:w-2/3">
                    <!-- Room Header -->
                    <div class="mb-8 animate-fade-in">
                        <h1 class="text-3xl font-bold text-primary mb-2"><?php echo $room['name']; ?></h1>
                        <p class="text-gray-600 mb-4"><?php echo $branch['name']; ?> Branch</p>
                        
                        <div class="flex flex-wrap gap-4">
                            <div class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span class="text-gray-600"><?php echo $branch['location']; ?></span>
                            </div>
                            
                            <div class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <span class="text-gray-600">Up to <?php echo $room['capacity']; ?> guests</span>
                            </div>
                            
                            <div class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <span class="text-gray-600">Premium Gaming Setup</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tabs Navigation -->
                    <div class="border-b border-gray-200 mb-6 animate-fade-in" style="animation-delay: 0.2s;">
                        <div class="flex space-x-8">
                            <button class="tab-button active" data-tab="description">Description</button>
                           
                            <button class="tab-button" data-tab="games">Game Library</button>
                            <button class="tab-button" data-tab="reviews">Reviews</button>
                        </div>
                    </div>
                    
                    <!-- Tab Contents -->
                    <div class="animate-fade-in" style="animation-delay: 0.3s;">
                        <!-- Description Tab -->
                        <div id="description" class="tab-content active">
                            <div class="prose max-w-none">
                                <p class="text-gray-600 mb-4">
                                    Experience gaming like never before in our premium <?php echo $room['name']; ?> at the <?php echo $branch['name']; ?> branch. This state-of-the-art gaming room is designed for ultimate comfort and immersive gameplay, featuring high-end gaming PCs, the latest consoles, and a curated selection of popular games.
                                </p>
                                
                                <p class="text-gray-600 mb-4">
                                    Whether you're looking to host a gaming party with friends, enjoy a solo gaming session, or experience VR gaming, our room provides everything you need for an unforgettable gaming experience. The room comfortably accommodates up to <?php echo $room['capacity']; ?> gamers, with additional space for spectators.
                                </p>
                                
                                <p class="text-gray-600 mb-4">
                                    Our <?php echo $room['name']; ?> features:
                                </p>
                                
                                <ul class="list-disc pl-5 text-gray-600 mb-4 space-y-2">
                                    <li>High-performance gaming PCs with RTX 3080 graphics cards</li>
                                    <li>PlayStation 5 and Xbox Series X consoles</li>
                                    <li>Nintendo Switch with popular party games</li>
                                    <li>VR gaming setup with Oculus Quest 2</li>
                                    <li>Ultra-wide curved gaming monitors</li>
                                    <li>Mechanical gaming keyboards and precision mice</li>
                                    <li>Comfortable gaming chairs for extended sessions</li>
                                    <li>High-speed fiber internet connection</li>
                                    <li>Surround sound system for immersive audio</li>
                                    <li>Snack and beverage service available</li>
                                </ul>
                                
                                <p class="text-gray-600">
                                    Book your gaming session today and elevate your gaming experience with Console and Chill!
                                </p>
                            </div>
                        </div>
                        
                       
                        <!-- Games Tab -->
                        <div id="games" class="tab-content">
                            <div class="mb-6">
                                <h3 class="text-lg font-semibold text-primary mb-4">Available Games</h3>
                                <p class="text-gray-600 mb-4">Our game library is constantly updated with the latest titles. Here's a selection of games available in this room:</p>
                            </div>
                            
                            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                <!-- Game Cards -->
                                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                                    <img src="<?php echo $baseUrl; ?>/images/cod.svg" alt="Call of Duty" class="w-full h-40 object-cover">
                                    <div class="p-3">
                                        <h4 class="font-medium text-gray-800">Call of Duty: Modern Warfare</h4>
                                        <p class="text-xs text-gray-500">PC, PS5, Xbox</p>
                                    </div>
                                </div>
                                
                                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                                    <img src="<?php echo $baseUrl; ?>/images/fifa.svg" alt="FIFA" class="w-full h-40 object-cover">
                                    <div class="p-3">
                                        <h4 class="font-medium text-gray-800">FIFA 23</h4>
                                        <p class="text-xs text-gray-500">PC, PS5, Xbox</p>
                                    </div>
                                </div>
                                
                                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                                    <img src="<?php echo $baseUrl; ?>/images/fortnite.svg" alt="Fortnite" class="w-full h-40 object-cover">
                                    <div class="p-3">
                                        <h4 class="font-medium text-gray-800">Fortnite</h4>
                                        <p class="text-xs text-gray-500">PC, PS5, Xbox, Switch</p>
                                    </div>
                                </div>
                                
                                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                                    <img src="<?php echo $baseUrl; ?>/images/mario.svg" alt="Mario Kart" class="w-full h-40 object-cover">
                                    <div class="p-3">
                                        <h4 class="font-medium text-gray-800">Mario Kart 8 Deluxe</h4>
                                        <p class="text-xs text-gray-500">Nintendo Switch</p>
                                    </div>
                                </div>
                                
                                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                                    <img src="<?php echo $baseUrl; ?>/images/minecraft.svg" alt="Minecraft" class="w-full h-40 object-cover">
                                    <div class="p-3">
                                        <h4 class="font-medium text-gray-800">Minecraft</h4>
                                        <p class="text-xs text-gray-500">PC, PS5, Xbox, Switch</p>
                                    </div>
                                </div>
                                
                                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                                    <img src="<?php echo $baseUrl; ?>/images/gta.svg" alt="GTA V" class="w-full h-40 object-cover">
                                    <div class="p-3">
                                        <h4 class="font-medium text-gray-800">Grand Theft Auto V</h4>
                                        <p class="text-xs text-gray-500">PC, PS5, Xbox</p>
                                    </div>
                                </div>
                                
                                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                                    <img src="<?php echo $baseUrl; ?>/images/saber.svg" alt="Beat Saber" class="w-full h-40 object-cover">
                                    <div class="p-3">
                                        <h4 class="font-medium text-gray-800">Beat Saber</h4>
                                        <p class="text-xs text-gray-500">VR (Oculus Quest 2)</p>
                                    </div>
                                </div>
                                
                                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                                    <img src="<?php echo $baseUrl; ?>/images/super.svg" alt="Super Smash Bros" class="w-full h-40 object-cover">
                                    <div class="p-3">
                                        <h4 class="font-medium text-gray-800">Super Smash Bros. Ultimate</h4>
                                        <p class="text-xs text-gray-500">Nintendo Switch</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-6 text-center">
                                <p class="text-gray-600">Don't see your favorite game? Let us know and we'll try to add it to our library!</p>
                            </div>
                        </div>
                        
                        <!-- Reviews Tab -->
                        <div id="reviews" class="tab-content">
                            <div class="mb-6">
                                <h3 class="text-lg font-semibold text-primary mb-4">Customer Reviews</h3>
                                <!-- You can add your average rating logic here if needed -->
                            </div>
                            <div class="space-y-6">
                                <?php if (empty($reviews)): ?>
                                    <div class="text-gray-500">No reviews yet. Be the first to review!</div>
                                <?php else: ?>
                                    <?php foreach ($reviews as $review): ?>
                                        <div class="bg-white rounded-xl p-4 shadow-sm">
                                            <div class="flex justify-between items-start mb-3">
                                                <div class="flex items-center gap-3">
                                                    <!-- Profile Initials -->
                                                    <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-bold">
                                                        <?php
                                                            if (!empty($review['first_name']) && !empty($review['last_name'])) {
                                                                echo strtoupper($review['first_name'][0] . $review['last_name'][0]);
                                                            } else {
                                                                $name = trim($review['name']);
                                                                $parts = explode(' ', $name);
                                                                $initials = '';
                                                                if (count($parts) > 1) {
                                                                    $initials = strtoupper($parts[0][0] . $parts[count($parts)-1][0]);
                                                                } elseif (strlen($name) > 1) {
                                                                    $initials = strtoupper($name[0] . $name[strlen($name)-1]);
                                                                } elseif (strlen($name) == 1) {
                                                                    $initials = strtoupper($name[0]);
                                                                }
                                                                echo htmlspecialchars($initials);
                                                            }
                                                        ?>
                                                    </div>
                                                    <div>
                                                        <h4 class="font-medium text-gray-800">
                                                            <?php
                                                                if (!empty($review['first_name']) && !empty($review['last_name'])) {
                                                                    echo htmlspecialchars($review['first_name'] . ' ' . $review['last_name']);
                                                                } else {
                                                                    echo htmlspecialchars($review['name']);
                                                                }
                                                            ?>
                                                        </h4>
                                                        <p class="text-xs text-gray-500">
                                                            <?php
                                                                $date = date('F j, Y, g:i a', strtotime($review['created_at']));
                                                                echo "Commented on $date";
                                                            ?>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <p class="text-gray-600">
                                                <?php echo nl2br(htmlspecialchars($review['comment'])); ?>
                                            </p>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                            <!-- Add Review Form -->
                            <div class="mt-8">
                                <h4 class="text-md font-semibold text-primary mb-2">Add a Comment</h4>
                                <?php if (isset($review_message)) echo $review_message; ?>
                                <?php if (!$isLoggedIn): ?>
                                    <div class="text-red-600 mb-2">You must be logged in to comment.</div>
                                <?php elseif (!$canReview): ?>
                                    <div class="text-red-600 mb-2">You can only comment if you have a confirmed booking for this room.</div>
                                <?php else: ?>
                                    <form method="POST" class="space-y-4">
                                        <div>
                                            <label for="review_comment" class="block text-sm font-medium text-gray-700">Your Comment</label>
                                            <textarea id="review_comment" name="review_comment" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required></textarea>
                                        </div>
                                        <button type="submit" name="review_submit" class="px-4 py-2 bg-secondary text-white rounded hover:bg-secondary/90">Submit</button>
                                    </form>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>
                </div>
                
                <!-- Right Column - Booking Card -->
                <div class="lg:w-1/3">
                    <div class="sticky top-24">
                        <div class="bg-white rounded-2xl shadow-lg overflow-hidden animate-fade-in" style="animation-delay: 0.4s;">
                            <div class="p-6">
                                <h2 class="text-2xl font-bold text-primary mb-2">₱<?php echo number_format($room['price'], 0); ?> <span class="text-sm font-normal text-gray-500">per night</span></h2>
                                
                                <div class="flex items-center gap-2 mb-6">
                                    <div class="flex">
                                        <?php for ($i = 0; $i < 5; $i++): ?>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 <?php echo $i < 4 ? 'text-yellow-400' : 'text-gray-300'; ?>" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                        <?php endfor; ?>
                                    </div>
                                    <span class="text-sm text-gray-600">4.0 (23 reviews)</span>
                                </div>

                                <!-- Loading indicator for dates -->
                                <div id="loading-dates" class="flex items-center justify-center p-3 mb-4 bg-gray-100 rounded-lg text-gray-600">
                                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Loading available dates...
                                </div>
                                
                                <form id="bookingForm" action="<?php echo $baseUrl; ?>/app/views/booking/create.php" method="GET">
                                    <input type="hidden" name="room_id" value="<?php echo $room_id; ?>">
                                    
                                    <!-- Availability Feedback -->
                                    <div id="availability-feedback" class="hidden mb-4"></div>
                                    
                                    <!-- Date Selection -->
                                    <div class="grid grid-cols-2 gap-3 mb-4">
                                        <div>
                                            <label for="check_in" class="block text-sm font-medium text-gray-600 mb-1">Check-in</label>
                                            <input type="date" id="check_in" name="check_in" 
                                                   class="w-full px-4 py-2 rounded-lg border border-gray-200 focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition-all duration-300"
                                                   min="<?php echo date('Y-m-d'); ?>">
                                        </div>
                                        
                                        <div>
                                            <label for="check_out" class="block text-sm font-medium text-gray-600 mb-1">Check-out</label>
                                            <input type="date" id="check_out" name="check_out" 
                                                   class="w-full px-4 py-2 rounded-lg border border-gray-200 focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition-all duration-300"
                                                   min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                                        </div>
                                    </div>

                                    <!-- Add loading message -->
                                    <div id="loading-dates" class="text-center text-gray-500 text-sm italic mb-2"></div>
                                    
                                    <!-- Guest Selection (Hidden) -->
                                    <div class="mb-6 hidden">
                                        <label for="guestDropdown" class="block text-sm font-medium text-gray-600 mb-1">Guests</label>
                                        <div class="relative">
                                            <button type="button" id="guestDropdown" class="w-full px-4 py-2 rounded-lg border border-gray-200 bg-white flex justify-between items-center">
                                                <span id="guestSummary">1 guest</span>
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                            
                                            <div id="guestDropdownMenu" class="hidden absolute z-10 mt-1 w-full bg-white rounded-lg shadow-lg border border-gray-200 p-4">
                                                <!-- Adults -->
                                                <div class="flex justify-between items-center mb-4">
                                                    <div>
                                                        <h4 class="font-medium text-gray-800">Adults</h4>
                                                        <p class="text-xs text-gray-500">Ages 13+</p>
                                                    </div>
                                                    <div class="guest-counter">
                                                        <button type="button" class="counter-btn" id="adultsDecrement">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                                            </svg>
                                                        </button>
                                                        <span class="counter-value" id="adultsCount">1</span>
                                                        <button type="button" class="counter-btn" id="adultsIncrement">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                                
                                                <!-- Children -->
                                                <div class="flex justify-between items-center mb-4">
                                                    <div>
                                                        <h4 class="font-medium text-gray-800">Children</h4>
                                                        <p class="text-xs text-gray-500">Ages 2-12</p>
                                                    </div>
                                                    <div class="guest-counter">
                                                        <button type="button" class="counter-btn" id="childrenDecrement">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                                            </svg>
                                                        </button>
                                                        <span class="counter-value" id="childrenCount">0</span>
                                                        <button type="button" class="counter-btn" id="childrenIncrement">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                                
                                                <!-- Infants -->
                                                <div class="flex justify-between items-center mb-4">
                                                    <div>
                                                        <h4 class="font-medium text-gray-800">Infants</h4>
                                                        <p class="text-xs text-gray-500">Under 2</p>
                                                    </div>
                                                    <div class="guest-counter">
                                                        <button type="button" class="counter-btn" id="infantsDecrement">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                                            </svg>
                                                        </button>
                                                        <span class="counter-value" id="infantsCount">0</span>
                                                        <button type="button" class="counter-btn" id="infantsIncrement">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                                
                                                <!-- Pets -->
                                                <div class="flex justify-between items-center">
                                                    <div>
                                                        <h4 class="font-medium text-gray-800">Pets</h4>
                                                        <p class="text-xs text-gray-500">Service animals always allowed</p>
                                                    </div>
                                                    <div class="guest-counter">
                                                        <button type="button" class="counter-btn" id="petsDecrement">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                                            </svg>
                                                        </button>
                                                        <span class="counter-value" id="petsCount">0</span>
                                                        <button type="button" class="counter-btn" id="petsIncrement">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                                
                                                <input type="hidden" name="adults" id="adultsInput" value="1">
                                                <input type="hidden" name="children" id="childrenInput" value="0">
                                                <input type="hidden" name="infants" id="infantsInput" value="0">
                                                <input type="hidden" name="pets" id="petsInput" value="0">
                                                
                                                <div class="text-sm text-gray-600 mt-4 pt-4 border-t border-gray-100">
                                                    This property can accommodate a maximum of <?php echo $room['capacity'] + 2; ?> guests and 2 pets.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Price Breakdown -->
                                    <div id="priceBreakdown" class="mb-6 border-t border-gray-100 pt-4 hidden">
                                        <div class="space-y-2 mb-3">
                                            <div class="flex justify-between">
                                                <span class="text-gray-600">₱<?php echo number_format($room['price'], 0); ?> × <span id="nightsCount">0</span> night<span id="nightsPlural">s</span></span>
                                                <span class="text-gray-800" id="roomPriceTotal">₱0</span>
                                            </div>
                                            
                                            <div class="flex justify-between" id="extraGuestFeeRow" style="display: none;">
                                                <span class="text-gray-600">Extra guest fee</span>
                                                <span class="text-gray-800" id="extraGuestFee">₱0</span>
                                            </div>
                                            
                                            <div class="flex justify-between" id="petFeeRow" style="display: none;">
                                                <span class="text-gray-600">Pet fee</span>
                                                <span class="text-gray-800" id="petFee">₱0</span>
                                            </div>
                                            
                                            <div class="flex justify-between">
                                                <span class="text-gray-600">Cleaning fee</span>
                                                <span class="text-gray-800">Included</span>
                                            </div>
                                            
                                            <div class="flex justify-between">
                                                <span class="text-gray-600">Service fee</span>
                                                <span class="text-gray-800">₱200</span>
                                            </div>
                                        </div>
                                        
                                        <div class="border-t border-gray-200 pt-3 flex justify-between font-bold">
                                            <span class="text-gray-800">Total</span>
                                            <span class="text-primary" id="totalPrice">₱0</span>
                                        </div>
                                    </div>
                                    
                                    <!-- Booking Button -->
                                    <button type="button" id="checkAvailabilityBtn" class="w-full py-3 bg-secondary text-white rounded-lg hover:bg-secondary/90 transition-colors">
                                        Continue Booking
                                    </button>
                                    
                                    <button type="submit" id="bookingButton" class="w-full py-3 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors mt-3 hidden">
                                        Book/Reserve
                                    </button>
                                    
                                    <?php if (!$isLoggedIn): ?>
                                    <div class="text-center mt-4 text-sm text-gray-600">
                                        <p>You need to <a href="<?php echo $baseUrl; ?>/app/views/auth/login.php" class="text-secondary font-medium hover:underline">log in</a> to book a room.</p>
                                    </div>
                                    <?php elseif (!$hasCompleteProfile): ?>
                                    <div class="text-center mt-4 text-sm text-gray-600">
                                        <p>Please <a href="<?php echo $baseUrl; ?>/app/views/user/profile.php" class="text-secondary font-medium hover:underline">complete your profile</a> before booking.</p>
                                    </div>
                                    <?php endif; ?>
                                </form>
                            </div>
                        </div>
                        
                        <!-- Room Policies -->
                        <div class="bg-white rounded-2xl shadow-lg overflow-hidden mt-6 animate-fade-in" style="animation-delay: 0.5s;">
                            <div class="p-6">
                                <h3 class="font-semibold text-primary mb-4">Room Policies</h3>
                                
                                <ul class="space-y-3 text-sm text-gray-600">
                                    <li class="flex items-start gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>Check-in: 2:00 PM - 10:00 PM</span>
                                    </li>
                                    <li class="flex items-start gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>Check-out: 12:00 PM</span>
                                    </li>
                                    <li class="flex items-start gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                        <span>Cancellation policy: If you cancel within 24 hours of check-in, 50% of the total booking amount will be charged.</span>
                                    </li>
                                    <li class="flex items-start gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                        </svg>
                                        <span>No smoking</span>
                                    </li>
                                    <li class="flex items-start gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                        <span>No parties or events</span>
                                    </li>
                                </ul>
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
        // Function to fetch booked dates for the room
        function fetchBookedDates(roomId) {
    return new Promise((resolve, reject) => {
        // Create form data
        const formData = new FormData();
        formData.append('action', 'get_booked_dates');
        formData.append('room_id', roomId);
        
        // Send AJAX request
        fetch('<?php echo $baseUrl; ?>/app/controllers/BookingController.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                console.error('Error fetching booked dates:', data.error);
                reject(data.error);
                return;
            }
            
            resolve(data.bookedDates || []);
        })
        .catch(error => {
            console.error('Error:', error);
            reject(error);
        });
    });
}

// Function to disable booked dates in the date picker
function disableBookedDates() {
    const loadingElement = document.getElementById('loading-dates');
    if (loadingElement) {
        loadingElement.textContent = 'Loading available dates...';
    }
    
    fetchBookedDates(<?php echo $room_id; ?>)
        .then(bookedDates => {
            if (loadingElement) {
                loadingElement.style.display = 'none';
            }
            
            // Convert dates to a set for faster lookup
            const bookedDatesSet = new Set(bookedDates);
            
            // Override the default date picker to disable booked dates
            const checkInInput = document.getElementById('check_in');
            const checkOutInput = document.getElementById('check_out');
            
            if (checkInInput && checkOutInput) {
                // Create a function to check if a date is disabled
                const isDateDisabled = dateStr => {
                    return bookedDatesSet.has(dateStr);
                };
                
                // Apply the date constraints to the input elements
                const today = new Date();
                const todayStr = today.toISOString().split('T')[0];
                
                // Set min attribute to today
                checkInInput.min = todayStr;
                
                // Add event listener to check-in date to update check-out min date
                checkInInput.addEventListener('change', function() {
                    if (this.value) {
                        const nextDay = new Date(this.value);
                        nextDay.setDate(nextDay.getDate() + 1);
                        const nextDayStr = nextDay.toISOString().split('T')[0];
                        checkOutInput.min = nextDayStr;

                        // Set max check-out date to 3 nights later
                        const maxCheckOutDate = new Date(this.value);
                        maxCheckOutDate.setDate(maxCheckOutDate.getDate() + 3);
                        checkOutInput.max = maxCheckOutDate.toISOString().split('T')[0];

                        // If check-out date is before new minimum, update it
                        if (checkOutInput.value && new Date(checkOutInput.value) < nextDay) {
                            checkOutInput.value = nextDayStr;
                        }
                        
                        updatePriceBreakdown();
                    }
                });
                
                // Add event listener for date selection
                checkInInput.addEventListener('input', function() {
                    validateDateSelection();
                });
                
                checkOutInput.addEventListener('input', function() {
                    validateDateSelection();
                });
                
                // Create a MutationObserver to watch for dynamically added calendar elements
                const observer = new MutationObserver(mutations => {
                    mutations.forEach(mutation => {
                        if (mutation.addedNodes.length) {
                            // Look for calendar days
                            const calendarDays = document.querySelectorAll('[data-date]');
                            if (calendarDays.length) {
                                calendarDays.forEach(day => {
                                    const dateStr = day.getAttribute('data-date');
                                    if (isDateDisabled(dateStr)) {
                                        day.classList.add('disabled');
                                        day.setAttribute('disabled', 'disabled');
                                        day.style.pointerEvents = 'none';
                                        day.style.opacity = '0.5';
                                        day.style.textDecoration = 'line-through'; // Cross out booked dates
                                    }
                                });
                            }
                        }
                    });
                });
                
                // Start observing the document body for added nodes
                observer.observe(document.body, { childList: true, subtree: true });
            }
        })
        .catch(error => {
            console.error('Failed to load booked dates:', error);
            if (loadingElement) {
                loadingElement.textContent = 'Failed to load dates. Please refresh.';
            }
        });
}

// Add this function to validate date selection
function validateDateSelection() {
    const checkInDate = document.getElementById('check_in').value;
    const checkOutDate = document.getElementById('check_out').value;
    
    if (checkInDate && checkOutDate) {
        updatePriceBreakdown();
    }
}

// Replace the DOMContentLoaded event listener with this:
document.addEventListener('DOMContentLoaded', function() {
    disableBookedDates();
});
        // Tab functionality
        const tabButtons = document.querySelectorAll('.tab-button');
        const tabContents = document.querySelectorAll('.tab-content');
        
        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                // Remove active class from all buttons and contents
                tabButtons.forEach(btn => btn.classList.remove('active'));
                tabContents.forEach(content => content.classList.remove('active'));
                
                // Add active class to clicked button and corresponding content
                button.classList.add('active');
                const tabId = button.getAttribute('data-tab');
                document.getElementById(tabId).classList.add('active');
            });
        });
        
        // Guest dropdown functionality
        const guestDropdown = document.getElementById('guestDropdown');
        const guestDropdownMenu = document.getElementById('guestDropdownMenu');
        
        if (guestDropdown && guestDropdownMenu) {
            guestDropdown.addEventListener('click', () => {
                guestDropdownMenu.classList.toggle('hidden');
            });
            
            // Close dropdown when clicking outside
            document.addEventListener('click', (e) => {
                if (!guestDropdown.contains(e.target) && !guestDropdownMenu.contains(e.target)) {
                    guestDropdownMenu.classList.add('hidden');
                }
            });
        }
        
        // Guest counter functionality
        function setupCounter(incrementId, decrementId, countId, inputId, min, max) {
            const increment = document.getElementById(incrementId);
            const decrement = document.getElementById(decrementId);
            const count = document.getElementById(countId);
            const input = document.getElementById(inputId);
            
            if (!increment || !decrement || !count || !input) return;
            
            let value = parseInt(count.textContent);
            
            // Update counter display and hidden input
            function updateCounter() {
                count.textContent = value;
                input.value = value;
                
                // Disable decrement button if at minimum
                if (value <= min) {
                    decrement.disabled = true;
                } else {
                    decrement.disabled = false;
                }
                
                // Disable increment button if at maximum
                if (value >= max) {
                    increment.disabled = true;
                } else {
                    increment.disabled = false;
                }
                
                // Update guest summary
                updateGuestSummary();
            }
            
            // Initialize counter
            updateCounter();
            
            // Add event listeners
            increment.addEventListener('click', function() {
                if (value < max) {
                    value++;
                    updateCounter();
                }
            });
            
            decrement.addEventListener('click', function() {
                if (value > min) {
                    value--;
                    updateCounter();
                }
            });
        }
        
        // Setup all counters
        setupCounter('adultsIncrement', 'adultsDecrement', 'adultsCount', 'adultsInput', 1, <?php echo $room['capacity']; ?>);
        setupCounter('childrenIncrement', 'childrenDecrement', 'childrenCount', 'childrenInput', 0, <?php echo $room['capacity']; ?>);
        setupCounter('infantsIncrement', 'infantsDecrement', 'infantsCount', 'infantsInput', 0, 4);
        setupCounter('petsIncrement', 'petsDecrement', 'petsCount', 'petsInput', 0, 2);
        
        // Update guest summary
        function updateGuestSummary() {
            const adultsCount = parseInt(document.getElementById('adultsCount').textContent);
            const childrenCount = parseInt(document.getElementById('childrenCount').textContent);
            const infantsCount = parseInt(document.getElementById('infantsCount').textContent);
            const petsCount = parseInt(document.getElementById('petsCount').textContent);
            
            const totalGuests = adultsCount + childrenCount;
            
            let guestText = `${totalGuests} guest${totalGuests !== 1 ? 's' : ''}`;
            
            if (infantsCount > 0) {
                guestText += `, ${infantsCount} infant${infantsCount !== 1 ? 's' : ''}`;
            }
            
            if (petsCount > 0) {
                guestText += `, ${petsCount} pet${petsCount !== 1 ? 's' : ''}`;
            }
            
            document.getElementById('guestSummary').textContent = guestText;
        }
        
        // Date selection functionality
        const checkInInput = document.getElementById('check_in');
        const checkOutInput = document.getElementById('check_out');
        const priceBreakdown = document.getElementById('priceBreakdown');
        const checkAvailabilityBtn = document.getElementById('checkAvailabilityBtn');
        const bookingButton = document.getElementById('bookingButton');
        const availabilityFeedback = document.getElementById('availability-feedback');
        
        if (checkInInput && checkOutInput) {
            // Set minimum check-out date based on check-in date
            checkInInput.addEventListener('change', function() {
                const checkInDate = new Date(this.value);
                const nextDay = new Date(checkInDate);
                nextDay.setDate(nextDay.getDate() + 1);
                
                // Format date as YYYY-MM-DD
                const year = nextDay.getFullYear();
                const month = String(nextDay.getMonth() + 1).padStart(2, '0');
                const day = String(nextDay.getDate()).padStart(2, '0');
                
                checkOutInput.min = `${year}-${month}-${day}`;
                
                // If check-out date is before new minimum, update it
                if (checkOutInput.value && new Date(checkOutInput.value) < nextDay) {
                    checkOutInput.value = `${year}-${month}-${day}`;
                }
                
                updatePriceBreakdown();
                
                // Reset availability feedback
                availabilityFeedback.classList.add('hidden');
                bookingButton.classList.add('hidden');
            });
            
            checkOutInput.addEventListener('change', function() {
                updatePriceBreakdown();
                
                // Reset availability feedback
                availabilityFeedback.classList.add('hidden');
                bookingButton.classList.add('hidden');
            });
        }
        
        // Update price breakdown
        function updatePriceBreakdown() {
            const checkInDate = document.getElementById('check_in').value;
            const checkOutDate = document.getElementById('check_out').value;
            const adultsCount = parseInt(document.getElementById('adultsCount').textContent);
            const childrenCount = parseInt(document.getElementById('childrenCount').textContent);
            const infantsCount = parseInt(document.getElementById('infantsCount').textContent);
            const petsCount = parseInt(document.getElementById('petsCount').textContent);
            
            if (checkInDate && checkOutDate) {
                // Show price breakdown
                priceBreakdown.classList.remove('hidden');
                
                const checkIn = new Date(checkInDate);
                const checkOut = new Date(checkOutDate);
                
                // Calculate number of nights
                const nights = Math.round((checkOut - checkIn) / (1000 * 60 * 60 * 24));
                document.getElementById('nightsCount').textContent = nights;
                document.getElementById('nightsPlural').textContent = nights === 1 ? '' : 's';
                
                // Calculate room price total
                const roomPrice = <?php echo $room['price']; ?>;
                const roomPriceTotal = roomPrice * nights;
                document.getElementById('roomPriceTotal').textContent = `₱${roomPriceTotal.toLocaleString()}`;
                
                // Calculate extra guest fee
                const baseCapacity = <?php echo $room['capacity']; ?>;
                const totalGuests = adultsCount + childrenCount;
                const extraGuests = Math.max(0, totalGuests - baseCapacity);
                const extraGuestFee = extraGuests * 250;
                
                const extraGuestFeeRow = document.getElementById('extraGuestFeeRow');
                const extraGuestFeeElement = document.getElementById('extraGuestFee');
                
                if (extraGuests > 0) {
                    extraGuestFeeRow.style.display = 'flex';
                    extraGuestFeeElement.textContent = `₱${extraGuestFee.toLocaleString()}`;
                } else {
                    extraGuestFeeRow.style.display = 'none';
                }
                
                // Calculate pet fee
                const petFee = petsCount * 300;
                
                const petFeeRow = document.getElementById('petFeeRow');
                const petFeeElement = document.getElementById('petFee');
                
                if (petsCount > 0) {
                    petFeeRow.style.display = 'flex';
                    petFeeElement.textContent = `₱${petFee.toLocaleString()}`;
                } else {
                    petFeeRow.style.display = 'none';
                }
                
                // Calculate total price
                const serviceFee = 200;
                const totalPrice = roomPriceTotal + extraGuestFee + petFee + serviceFee;
                
                document.getElementById('totalPrice').textContent = `₱${totalPrice.toLocaleString()}`;
            } else {
                // Hide price breakdown
                priceBreakdown.classList.add('hidden');
            }
        }
        
        // Add these lines after the setupCounter function calls
        document.getElementById('adultsIncrement').addEventListener('click', updatePriceBreakdown);
        document.getElementById('adultsDecrement').addEventListener('click', updatePriceBreakdown);
        document.getElementById('childrenIncrement').addEventListener('click', updatePriceBreakdown);
        document.getElementById('childrenDecrement').addEventListener('click', updatePriceBreakdown);
        document.getElementById('infantsIncrement').addEventListener('click', updatePriceBreakdown);
        document.getElementById('infantsDecrement').addEventListener('click', updatePriceBreakdown);
        document.getElementById('petsIncrement').addEventListener('click', updatePriceBreakdown);
        document.getElementById('petsDecrement').addEventListener('click', updatePriceBreakdown);

        // Check availability functionality
        checkAvailabilityBtn.addEventListener('click', function() {
            const checkInDate = document.getElementById('check_in').value;
            const checkOutDate = document.getElementById('check_out').value;
            
            if (!checkInDate || !checkOutDate) {
                alert('Please select both check-in and check-out dates before continuing.');
                return;
            }
            
            // Show checking status
            availabilityFeedback.innerHTML = `
                <div class="flex items-center">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Checking availability...</span>
                </div>
            `;
            availabilityFeedback.className = 'availability-feedback checking';
            availabilityFeedback.classList.remove('hidden');
            
            // Disable button while checking
            checkAvailabilityBtn.disabled = true;
            
            // Create form data
            const formData = new FormData();
            formData.append('action', 'check_availability');
            formData.append('room_id', <?php echo $room_id; ?>);
            formData.append('check_in', checkInDate);
            formData.append('check_out', checkOutDate);
            
            // Send AJAX request
            fetch('<?php echo $baseUrl; ?>/app/controllers/BookingController.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                // Re-enable button
                checkAvailabilityBtn.disabled = false;
                
                if (data.available) {
                    // Room is available
                    availabilityFeedback.innerHTML = `
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>This room is available for the selected dates!</span>
                    `;
                    availabilityFeedback.className = 'availability-feedback available';
                    
                    // Show booking button
                    bookingButton.classList.remove('hidden');
                    
                    // Hide check availability button
                    checkAvailabilityBtn.classList.add('hidden');
                    
                    // Set default values for guest inputs
                    document.getElementById('adultsInput').value = 1;
                    document.getElementById('childrenInput').value = 0;
                    document.getElementById('infantsInput').value = 0;
                    document.getElementById('petsInput').value = 0;
                } else {
                    // Room is not available
                    availabilityFeedback.innerHTML = `
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span>Sorry, this room is already booked for the selected dates. Please choose different dates.</span>
                    `;
                    availabilityFeedback.className = 'availability-feedback unavailable';
                    
                    // Hide booking button
                    bookingButton.classList.add('hidden');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                checkAvailabilityBtn.disabled = false;
                
                // Show error message
                availabilityFeedback.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>Error checking availability. Please try again.</span>
                `;
                availabilityFeedback.className = 'availability-feedback unavailable';
                
                // Hide booking button
                bookingButton.classList.add('hidden');
            });
        });
        
        // Image Gallery Modal Functionality
        let currentImageIndex = 0;
        const allImages = <?php echo json_encode($allImages ?? []); ?>;
        
        function openModal(index) {
            currentImageIndex = index;
            const modal = document.getElementById('imageModal');
            const modalImage = document.getElementById('modalImage');
            const modalCaption = document.getElementById('modalCaption');
            const modalCounter = document.getElementById('modalCounter');
            const modalThumbnails = document.getElementById('modalThumbnails');
            
            // Set the image source
            if (allImages && allImages.length > 0) {
                modalImage.src = '../../../' + allImages[index].image_path;
                modalCaption.textContent = allImages[index].alt_text;
                modalCounter.textContent = `${index + 1}/${allImages.length}`;
                
                // Create thumbnails
                modalThumbnails.innerHTML = '';
                allImages.forEach((image, i) => {
                    const thumbnail = document.createElement('img');
                    thumbnail.src = '../../../' + image.image_path;
                    thumbnail.alt = image.alt_text;
                    thumbnail.className = 'modal-thumbnail' + (i === index ? ' active' : '');
                    thumbnail.onclick = function() {
                        currentImageIndex = i;
                        updateModalImage();
                    };
                    modalThumbnails.appendChild(thumbnail);
                });
            }
            
            // Show the modal
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden'; // Prevent scrolling
        }
        
        function closeModal() {
            document.getElementById('imageModal').style.display = 'none';
            document.body.style.overflow = 'auto'; // Re-enable scrolling
        }
        
        function changeImage(direction) {
            if (!allImages || allImages.length === 0) return;
            
            currentImageIndex = (currentImageIndex + direction + allImages.length) % allImages.length;
            updateModalImage();
        }
        
        function updateModalImage() {
            const modalImage = document.getElementById('modalImage');
            const modalCaption = document.getElementById('modalCaption');
            const modalCounter = document.getElementById('modalCounter');
            const thumbnails = document.querySelectorAll('.modal-thumbnail');
            
            modalImage.src = '../../../' + allImages[currentImageIndex].image_path;
            modalCaption.textContent = allImages[currentImageIndex].alt_text;
            modalCounter.textContent = `${currentImageIndex + 1}/${allImages.length}`;
            
            // Update active thumbnail
            thumbnails.forEach((thumbnail, i) => {
                if (i === currentImageIndex) {
                    thumbnail.classList.add('active');
                } else {
                    thumbnail.classList.remove('active');
                }
            });
        }
        
        // Close modal when clicking outside the image
        window.addEventListener('click', function(event) {
            const modal = document.getElementById('imageModal');
            if (event.target === modal) {
                closeModal();
            }
        });
        
        // Keyboard navigation
        document.addEventListener('keydown', function(event) {
            if (document.getElementById('imageModal').style.display === 'block') {
                if (event.key === 'Escape') {
                    closeModal();
                } else if (event.key === 'ArrowLeft') {
                    changeImage(-1);
                } else if (event.key === 'ArrowRight') {
                    changeImage(1);
                }
            }
        });
    </script>
</body>
</html>
