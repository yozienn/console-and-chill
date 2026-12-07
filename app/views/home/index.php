<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Initialize autoloader
require_once dirname(__DIR__, 3) . '/app/core/Autoloader.php';
Autoloader::register();

// Define the base path
define('BASE_PATH', dirname(__DIR__, 3));

// Include the header
require_once dirname(__DIR__) . '/includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Console and Chill - Gaming Staycation Experience</title>
    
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
    @font-face {
        font-family: 'TAN Nimbus';
        src: url('path-to-your-font/TANNimbus.woff2') format('woff2'),
             url('path-to-your-font/TANNimbus.woff') format('woff');
        font-weight: normal;
        font-style: normal;
    }
    
    /* Animation keyframes */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes slideIn {
        from { transform: translateX(-20px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }
    
    @keyframes glow {
        0% { box-shadow: 0 0 5px rgba(106, 93, 81, 0.3); }
        50% { box-shadow: 0 0 20px rgba(106, 93, 81, 0.5); }
        100% { box-shadow: 0 0 5px rgba(106, 93, 81, 0.3); }
    }
    
    /* Apply animations */
    .animate-fade-in {
        animation: fadeIn 0.8s ease-out forwards;
    }
    
    .animate-slide-in {
        animation: slideIn 0.6s ease-out forwards;
    }
    
    .animate-pulse {
        animation: pulse 2s infinite;
    }
    
    .animate-float {
        animation: float 6s ease-in-out infinite;
    }
    
    .animate-glow {
        animation: glow 3s infinite;
    }
    
    /* Stagger animations for children */
    .stagger-animation > * {
        opacity: 0;
    }
    
    .stagger-animation > *:nth-child(1) { animation-delay: 0.1s; }
    .stagger-animation > *:nth-child(2) { animation-delay: 0.2s; }
    .stagger-animation > *:nth-child(3) { animation-delay: 0.3s; }
    .stagger-animation > *:nth-child(4) { animation-delay: 0.4s; }
    .stagger-animation > *:nth-child(5) { animation-delay: 0.5s; }
    .stagger-animation > *:nth-child(6) { animation-delay: 0.6s; }
    
    /* Room card hover effects */
    .room-card {
        transition: all 0.4s ease;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }
    
    .room-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    .room-card .room-image {
        transition: all 0.6s ease;
        overflow: hidden;
    }
    
    .room-card:hover .room-image img {
        transform: scale(1.1);
    }
    
    .room-card .room-details {
        transition: all 0.3s ease;
    }
    
    .room-card:hover .room-details {
        background-color: rgba(26, 6, 68, 0.05);
    }
    
    .room-card .view-btn {
        transition: all 0.3s ease;
        overflow: hidden;
        position: relative;
    }
    
    .room-card .view-btn:after {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: -100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: all 0.6s ease;
    }
    
    .room-card:hover .view-btn:after {
        left: 100%;
    }
    
    /* Feature card effects */
    .feature-card {
        transition: all 0.4s ease;
        overflow: hidden;
    }
    
    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }
    
    .feature-icon {
        transition: all 0.4s ease;
    }
    
    .feature-card:hover .feature-icon {
        transform: scale(1.1);
        color: #b38b59;
    }
    
    /* Testimonial card effects */
    .testimonial-card {
        transition: all 0.4s ease;
    }
    
    .testimonial-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    
    ::-webkit-scrollbar-thumb {
        background:rgb(106, 81, 81);
        border-radius: 4px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
    
    /* Date picker styling */
    input[type="date"] {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        padding-right: 2.5rem;
    }
    
    input[type="date"]::-webkit-calendar-picker-indicator {
        opacity: 0;
        position: absolute;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }
    
    /* Guest dropdown styling */
    .guest-dropdown {
        transition: all 0.3s ease;
        transform-origin: top center;
        transform: scaleY(0);
        opacity: 0;
        z-index: 1000;
    }
    
    .guest-dropdown.active {
        transform: scaleY(1);
        opacity: 1;
    }
    
    /* Availability form styling */
    .availability-form {
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        background-color: rgba(255, 255, 255, 0.8);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    /* Scroll indicator */
    .scroll-indicator {
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        animation: bounce 2s infinite;
    }
    
    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% {
            transform: translateY(0) translateX(-50%);
        }
        40% {
            transform: translateY(-20px) translateX(-50%);
        }
        60% {
            transform: translateY(-10px) translateX(-50%);
        }
    }
    
    /* Background pattern */
    .bg-pattern {
        background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%236a5d51' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    
    /* Controller icon animation */
    .controller-icon {
        transition: all 0.3s ease;
    }
    
    .controller-icon:hover {
        transform: rotate(10deg);
        color: #b38b59;
    }
  </style>
</head>
<body class="bg-background">
   

        
     
      
        
   <!-- Hero Section with Video Background -->
<main class="relative min-h-screen flex items-center justify-center overflow-hidden elegant-pattern">
    <!-- Hero Content -->
    <div class="relative z-20 max-w-6xl mx-auto px-4 py-16">
        <!-- Decorative elements -->
        <div class="absolute -left-10 top-20 w-40 h-40 rounded-full bg-accent/10 filter blur-3xl animate-float"></div>
        <div class="absolute -right-20 bottom-20 w-60 h-60 rounded-full bg-secondary/10 filter blur-3xl animate-float"></div>
        
        <div class="text-center mb-12">
            <span class="inline-block px-4 py-1 rounded-full text-xs font-medium tracking-wider text-secondary border border-secondary/30 mb-4">
                LUXURY STAYCATION EXPERIENCE
            </span>
            
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold text-primary mb-6 leading-tight animate-fade-in font-serif">
                Welcome to <span class="text-secondary">Console & Chill</span>
            </h1>
            <p class="text-xl md:text-2xl text-gray-600 mb-10 max-w-3xl mx-auto animate-fade-in" style="animation-delay: 0.2s;">
                Your Ultimate Gaming Staycation Experience
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4 sm:gap-6 animate-fade-in" style="animation-delay: 0.4s;">
                <a href="#rooms" class="px-8 py-3 border-2 border-secondary bg-secondary text-white rounded-md font-medium hover:bg-transparent hover:text-secondary transition-all duration-300 uppercase text-sm md:text-base shadow-subtle">
                    Explore Rooms
                </a>
                <a href="#about" class="px-8 py-3 border-2 border-secondary text-secondary rounded-md font-medium hover:bg-secondary hover:text-white transition-all duration-300 uppercase text-sm md:text-base">
                    Learn More
                </a>
            </div>
        </div>
    </div>
</main>
    <div>

    </div>

    <!-- About Us Section -->
    <section id="about" class="py-24 px-4 bg-white" >
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-col md:flex-row items-center gap-12">
                <div class="md:w-1/2">
                    <div class="relative">
                        <img src="../images/scs.png" 
                             alt="Console and Chill Gaming Room" 
                             class="rounded-2xl shadow-xl w-full h-auto object-cover  relative "
                             data-aos="fade-right" style="z-index: 1;">
                        <div class="absolute -bottom-4 -right-4 w-32 h-32 bg-secondary/10 rounded-2xl -z-10"></div>
                        <div class="absolute -top-4 -left-4 w-32 h-32 bg-secondary/10 rounded-2xl -z-10"></div>
                    </div>
                </div>
                <div class="md:w-1/2" data-aos="fade-left">
                    <div class="inline-flex items-center px-3 py-1 rounded-full bg-secondary/10 text-secondary text-sm font-medium mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        Gaming Paradise
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold text-primary mb-6" style="font-family: 'TAN Nimbus';">About Console and Chill</h2>
                    <p class="text-gray-700 mb-6">
                        Welcome to our urban retreat at Console & Chill! Enjoy unlimited WiFi and a karaoke setup for entertainment. Savor home-cooked meals with a complete kitchen, and relax in a cozy bedroom for a restful sleep. Our condo is ideal for solo travelers, couples, or small groups. Experience comfort and convenience in the heart of the city. Book your stay for a perfect blend of relaxation and excitement!
                    </p>
                    
                    <div class="grid grid-cols-2 gap-4 mb-8">
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-700">Latest Consoles</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-700">50+ Games</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-700">High-Speed WiFi</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-700">Comfortable Beds</span>
                        </div>
                    </div>
                   
                <a href="<?php echo $baseUrl; ?>/app/views/pages/about.php" class="inline-flex items-center px-8 py-3 border-2 border-secondary text-secondary rounded-full font-medium hover:bg-secondary hover:text-white transition-all duration-300 uppercase text-sm md:text-base group">
                    <span>Learn More About Us</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
          
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Rooms Section with Animation -->
    <section id="rooms" class="py-24 px-4 bg-background">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-16">
                <div class="inline-flex items-center px-3 py-1 rounded-full bg-secondary/10 text-secondary text-sm font-medium mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" />
                    </svg>
                    Premium Experiences
                </div>
                <h2 class="text-3xl md:text-4xl font-bold text-primary mb-4" style="font-family: 'TAN Nimbus';">Our Featured Gaming Rooms</h2>
                <p class="text-gray-700 max-w-2xl mx-auto">
                    Choose from our selection of gaming-themed rooms, each equipped with the latest consoles and games for your ultimate gaming experience.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 stagger-animation">
                <?php
                // Enhanced room data with more details
                $rooms = [
                    [
                        'title' => 'Console & Chill Spa Suite',
                        'price' => '₱2,899',
                        'image' => '../images/ccss.png',
                        'description' => 'Our signature room featuring premium console gaming and in-room spa services for the ultimate relaxa...',
                        'features' => ['2 Guests', 'Premium Consoles', 'Spa Services', 'Jacuzzi']
                    ],
                    [
                        'title' => 'Scenic Gaming Suite',
                        'price' => '₱2,499',
                        'image' => '../images/room1.svg',
                        'description' => 'Luxury gaming room with panoramic views, featuring PS5 and Xbox Series X with premium surround sound...',
                        'features' => ['2 Guests', 'Premium Consoles', '4K TV', 'Panoramic View']
                    ],
                    [
                        'title' => 'PlayStation Paradise',
                        'price' => '₱1,999',
                        'image' => '../images/scs.png',
                        'description' => 'Immerse yourself in the PlayStation universe with PS4 and PS5 consoles and a library of the latest g...',
                        'features' => ['2 Guests', 'Gaming PCs', 'RGB Setup', 'Steam Library']
                    ]
                ];

                foreach ($rooms as $room) {
                    echo '
                    <div class="room-card bg-white rounded-2xl overflow-hidden animate-fade-in">
                        <div class="room-image h-56 overflow-hidden">
                            <img src="' . $room['image'] . '" alt="' . $room['title'] . '" class="w-full h-full object-cover transition-all duration-700">
                        </div>
                        <div class="room-details p-6">
                            <div class="flex justify-between items-center mb-3">
                                <h3 class="text-xl font-semibold text-primary">' . $room['title'] . '</h3>
                                <span class="text-secondary font-bold">' . $room['price'] . '/night</span>
                            </div>
                            <p class="text-gray-600 mb-4">' . $room['description'] . '</p>
                            <div class="flex flex-wrap gap-2 mb-4">';
                            
                            foreach ($room['features'] as $feature) {
                                echo '<span class="text-xs bg-secondary/10 text-secondary px-2 py-1 rounded-full">' . $feature . '</span>';
                            }
                            
                            echo '
                            </div>
                            <a href="../app/views/branches/branch-page.php" class="view-btn inline-block w-full text-center px-4 py-3 bg-secondary text-white rounded-xl text-sm font-medium hover:bg-secondary/90 transition-all duration-300">
                                View Details
                            </a>
                        </div>
                    </div>
                    ';
                }
                ?>
            </div>
            
            <div class="text-center mt-12">
                <a href="<?php echo $baseUrl; ?>/app/views/branches/branch-page.php" class="inline-flex items-center px-8 py-3 border-2 border-secondary text-secondary rounded-full font-medium hover:bg-secondary hover:text-white transition-all duration-300 uppercase text-sm md:text-base group">
                    <span>View All Rooms</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-24 px-4 bg-white">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-16">
                <div class="inline-flex items-center px-3 py-1 rounded-full bg-secondary/10 text-secondary text-sm font-medium mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Why Choose Us
                </div>
                <h2 class="text-3xl md:text-4xl font-bold text-primary mb-4" style="font-family: 'TAN Nimbus';">Why Choose Console and Chill?</h2>
                <p class="text-gray-700 max-w-2xl mx-auto">
                    We've created the perfect gaming getaway with everything you need for an unforgettable experience.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="feature-card bg-white p-6 rounded-2xl shadow-md text-center">
                    <div class="feature-icon w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-primary mb-3">Latest Gaming Consoles</h3>
                    <p class="text-gray-600">Access to PlayStation 5, Xbox Series X, Nintendo Switch, and high-end gaming PCs with a library of 50+ popular titles.</p>
                </div>
                
                <div class="feature-card bg-white p-6 rounded-2xl shadow-md text-center">
                    <div class="feature-icon w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-primary mb-3">Comfortable Accommodations</h3>
                    <p class="text-gray-600">Premium beds, gaming chairs, and amenities for the perfect balance of gaming and relaxation. Enjoy 4K TVs with surround sound.</p>
                </div>
                
                <div class="feature-card bg-white p-6 rounded-2xl shadow-md text-center">
                    <div class="feature-icon w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-primary mb-3">Affordable Packages</h3>
                    <p class="text-gray-600">Competitive pricing starting at ₱1,999/night with special deals for extended stays and groups. 10% discount for return guests.</p>
                </div>
            </div>
        </div>
    </section>

    

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Set default dates
        const today = new Date();
        const tomorrow = new Date(today);
        tomorrow.setDate(tomorrow.getDate() + 1);
        
        // Format dates for input
        const formatDate = (date) => {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        };
        
        // Set default values
        document.getElementById('check-in-date').value = formatDate(today);
        document.getElementById('check-out-date').value = formatDate(tomorrow);
        
        // Guest selector functionality
        const guestSelectorBtn = document.getElementById('guest-selector-btn');
        const guestDropdown = document.getElementById('guest-dropdown');
        const applyGuestsBtn = document.getElementById('apply-guests');
        const guestSummary = document.getElementById('guest-summary');
        
        // Guest counts
        const guestCounts = {
            adults: 1,
            children: 0,
            infants: 0,
            pets: 0
        };
        
        // Toggle guest dropdown
        guestSelectorBtn.addEventListener('click', function() {
            guestDropdown.classList.toggle('active');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (!guestSelectorBtn.contains(event.target) && !guestDropdown.contains(event.target)) {
                guestDropdown.classList.remove('active');
            }
        });
        
        // Increment and decrement buttons
        const incrementButtons = document.querySelectorAll('.guest-increment');
        const decrementButtons = document.querySelectorAll('.guest-decrement');
        
        incrementButtons.forEach(button => {
            button.addEventListener('click', function() {
                const type = this.dataset.type;
                const countElement = document.querySelector(`.guest-count[data-type="${type}"]`);
                
                // Calculate total guests (excluding pets)
                const totalGuests = guestCounts.adults + guestCounts.children + guestCounts.infants;
                
                // Apply limits
                if (type === 'adults' && guestCounts.adults < 5 && totalGuests < 5) {
                    guestCounts.adults++;
                } else if (type === 'children' && guestCounts.children < 4 && totalGuests < 5) {
                    guestCounts.children++;
                } else if (type === 'infants' && guestCounts.infants < 2 && totalGuests < 5) {
                    guestCounts.infants++;
                } else if (type === 'pets' && guestCounts.pets < 2) {
                    guestCounts.pets++;
                }
                
                // Update display
                countElement.textContent = guestCounts[type];
                
                // Disable buttons if needed
                updateButtonStates();
            });
        });
        
        decrementButtons.forEach(button => {
            button.addEventListener('click', function() {
                const type = this.dataset.type;
                const countElement = document.querySelector(`.guest-count[data-type="${type}"]`);
                
                // Apply minimum limits
                if (type === 'adults' && guestCounts.adults > 1) {
                    guestCounts.adults--;
                } else if (type === 'children' && guestCounts.children > 0) {
                    guestCounts.children--;
                } else if (type === 'infants' && guestCounts.infants > 0) {
                    guestCounts.infants--;
                } else if (type === 'pets' && guestCounts.pets > 0) {
                    guestCounts.pets--;
                }
                
                // Update display
                countElement.textContent = guestCounts[type];
                
                // Enable buttons if needed
                updateButtonStates();
            });
        });
        
        // Update button states based on current counts
        function updateButtonStates() {
            const totalGuests = guestCounts.adults + guestCounts.children + guestCounts.infants;
            
            // Disable increment buttons if at max
            incrementButtons.forEach(button => {
                const type = button.dataset.type;
                
                if (type !== 'pets' && totalGuests >= 5) {
                    button.disabled = true;
                    button.classList.add('opacity-50', 'cursor-not-allowed');
                } else if ((type === 'adults' && guestCounts.adults >= 5) || 
                          (type === 'children' && guestCounts.children >= 4) || 
                          (type === 'infants' && guestCounts.infants >= 2) || 
                          (type === 'pets' && guestCounts.pets >= 2)) {
                    button.disabled = true;
                    button.classList.add('opacity-50', 'cursor-not-allowed');
                } else {
                    button.disabled = false;
                    button.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            });
            
            // Disable decrement buttons if at min
            decrementButtons.forEach(button => {
                const type = button.dataset.type;
                
                if ((type === 'adults' && guestCounts.adults <= 1) || 
                    (type === 'children' && guestCounts.children <= 0) || 
                    (type === 'infants' && guestCounts.infants <= 0) || 
                    (type === 'pets' && guestCounts.pets <= 0)) {
                    button.disabled = true;
                    button.classList.add('opacity-50', 'cursor-not-allowed');
                } else {
                    button.disabled = false;
                    button.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            });
        }
        
        // Initialize button states
        updateButtonStates();
        
        // Apply button
        applyGuestsBtn.addEventListener('click', function() {
            // Update summary text
            let summary = [];
            
            if (guestCounts.adults > 0) {
                summary.push(`${guestCounts.adults} Adult${guestCounts.adults !== 1 ? 's' : ''}`);
            }
            
            if (guestCounts.children > 0) {
                summary.push(`${guestCounts.children} Child${guestCounts.children !== 1 ? 'ren' : ''}`);
            }
            
            if (guestCounts.infants > 0) {
                summary.push(`${guestCounts.infants} Infant${guestCounts.infants !== 1 ? 's' : ''}`);
            }
            
            if (guestCounts.pets > 0) {
                summary.push(`${guestCounts.pets} Pet${guestCounts.pets !== 1 ? 's' : ''}`);
            }
            
            guestSummary.textContent = summary.join(', ');
            
            // Hide dropdown
            guestDropdown.classList.remove('active');
        });
        
        
        // Animate elements when they come into view
        const animateOnScroll = function() {
            const elements = document.querySelectorAll('.stagger-animation > *');
            
            elements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const elementBottom = element.getBoundingClientRect().bottom;
                
                if (elementTop < window.innerHeight && elementBottom > 0) {
                    element.classList.add('animate-fade-in');
                }
            });
        };
        
        // Run once on load
        animateOnScroll();
        
        // Run on scroll
        window.addEventListener('scroll', animateOnScroll);
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Room card animations on hover
        const roomCards = document.querySelectorAll('.room-card');
        roomCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.querySelector('.view-btn').classList.add('animate-pulse');
            });
            
            card.addEventListener('mouseleave', function() {
                this.querySelector('.view-btn').classList.remove('animate-pulse');
            });
        });
    });

    // Check availability button
    const checkAvailabilityBtn = document.getElementById('check-availability-btn');

// Form submission
checkAvailabilityBtn.addEventListener('click', function() {
    const checkInDate = document.getElementById('check-in-date').value;
    const checkOutDate = document.getElementById('check-out-date').value;
    const selectedLocation = document.getElementById('location-selector').value;
    
    // Validate dates
    if (!checkInDate || !checkOutDate) {
        alert('Please select both check-in and check-out dates.');
        return;
    }
    
    // Check if check-out date is after check-in date
    if (new Date(checkOutDate) <= new Date(checkInDate)) {
        alert('Check-out date must be after check-in date.');
        return;
    }
    
    // Show loading state
    checkAvailabilityBtn.innerHTML = '<span class="relative z-10">Checking availability...</span>';
    checkAvailabilityBtn.disabled = true;
    
    // Prepare form data
    const formData = new FormData();
    formData.append('location', selectedLocation);
    formData.append('checkIn', checkInDate);
    formData.append('checkOut', checkOutDate);
    formData.append('adults', guestCounts.adults);
    formData.append('children', guestCounts.children);
    formData.append('infants', guestCounts.infants);
    formData.append('pets', guestCounts.pets);
    
    // Send AJAX request to check availability
    fetch('/CAC/app/api/check-availability.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        // Reset button state
        checkAvailabilityBtn.innerHTML = '<span class="relative z-10">Check Availability</span>';
        checkAvailabilityBtn.disabled = false;
        
        if (data.success) {
            if (data.availableRooms.length > 0) {
                // Rooms are available - redirect to rooms page with query parameters
                const params = new URLSearchParams({
                    location: selectedLocation,
                    checkin: checkInDate,
                    checkout: checkOutDate,
                    adults: guestCounts.adults,
                    children: guestCounts.children,
                    infants: guestCounts.infants,
                    pets: guestCounts.pets
                });
                
                window.location.href = `/CAC/app/views/room/rooms.php?${params.toString()}`;
            } else {
                // No rooms available for the selected dates
                alert('Sorry, no rooms are available for the selected dates. Please try different dates.');
            }
        } else {
            // Error occurred
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        checkAvailabilityBtn.innerHTML = '<span class="relative z-10">Check Availability</span>';
        checkAvailabilityBtn.disabled = false;
        alert('An error occurred while checking availability. Please try again.');
    });
});
    </script>
</body>
</html>

<?php
// Include the footer
require_once dirname(__DIR__, 3) . '/app/views/includes/footer.php';
?>

