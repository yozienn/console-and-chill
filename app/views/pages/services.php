<?php 
// Include the header
include_once __DIR__ . '/../includes/header.php'; 

// Include required controllers for Spa & Relaxation Services
require_once __DIR__ . '/../../controllers/ServiceController.php';

// Create controller instance
$serviceController = new ServiceController(); 

// Get all active services from the database
$services = $serviceController->getAllActiveServices();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amenities & Services | Console and Chill</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1E293B', // Deep slate blue
                        secondary: '#6a5d51', // Warm taupe
                        accent: '#C8B6A6',    // Light taupe
                        background: '#f1f1f1', // Off white
                        dark: '#0F172A',      // Darker slate
                        highlight: '#E0D4C8'   // Light beige highlight
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    },
                    boxShadow: {
                        'subtle': '0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.02)',
                        'elegant': '0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.01)'
                    }
                }
            }
        }
    </script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        /* Custom animations */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        @keyframes pulse-subtle {
            0% { transform: scale(1); }
            50% { transform: scale(1.03); }
            100% { transform: scale(1); }
        }
        
        @keyframes fade-in-up {
            from { 
                opacity: 0;
                transform: translateY(20px);
            }
            to { 
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        
        .animate-pulse-subtle {
            animation: pulse-subtle 3s ease-in-out infinite;
        }
        
        .fade-in-up {
            animation: fade-in-up 0.6s ease-out forwards;
        }
        
        /* Staggered animation delays */
        .stagger > *:nth-child(1) { animation-delay: 0.1s; }
        .stagger > *:nth-child(2) { animation-delay: 0.2s; }
        .stagger > *:nth-child(3) { animation-delay: 0.3s; }
        .stagger > *:nth-child(4) { animation-delay: 0.4s; }
        .stagger > *:nth-child(5) { animation-delay: 0.5s; }
        .stagger > *:nth-child(6) { animation-delay: 0.6s; }
        
        /* Hover effects */
        .amenity-card {
            transition: all 0.4s ease;
            border-bottom: 2px solid transparent;
        }
        
        .amenity-card:hover {
            transform: translateY(-5px);
            border-bottom-color: #9F7E69;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .amenity-icon {
            transition: all 0.3s ease;
        }
        
        .amenity-card:hover .amenity-icon {
            transform: scale(1.1);
            color: #9F7E69;
        }
        
        /* Scroll indicator */
        .scroll-indicator {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 50;
            transition: all 0.3s ease;
            opacity: 0;
            visibility: hidden;
        }
        
        .scroll-indicator.visible {
            opacity: 1;
            visibility: visible;
        }
        
        /* Subtle grid background */
        .subtle-grid {
            background-size: 40px 40px;
            background-image: 
                linear-gradient(to right, rgba(224, 212, 200, 0.1) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(224, 212, 200, 0.1) 1px, transparent 1px);
        }
        
        /* Category tabs */
        .category-tab {
            transition: all 0.3s ease;
            position: relative;
        }
        
        .category-tab::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background-color: #9F7E69;
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.3s ease;
        }
        
        .category-tab:hover::after,
        .category-tab.active::after {
            transform: scaleX(1);
            transform-origin: left;
        }
        
        .category-tab.active {
            color: #9F7E69;
            font-weight: 500;
        }
        
        /* Amenity sections */
        .amenity-section {
            display: none;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.5s ease;
        }
        
        .amenity-section.active {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Image gallery */
        .gallery-container {
            position: relative;
            overflow: hidden;
            border-radius: 0.5rem;
        }
        
        .gallery-image {
            transition: all 0.5s ease;
        }
        
        .gallery-container:hover .gallery-image {
            transform: scale(1.05);
        }
        
        .gallery-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0) 60%);
            opacity: 0;
            transition: all 0.3s ease;
        }
        
        .gallery-container:hover .gallery-overlay {
            opacity: 1;
        }
        
        /* Highlight feature */
        .highlight-feature {
            position: relative;
            overflow: hidden;
            z-index: 1;
        }
        
        .highlight-feature::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(224, 212, 200, 0.3) 0%, rgba(224, 212, 200, 0) 70%);
            z-index: -1;
            opacity: 0;
            transform: scale(0.5);
            transition: all 0.6s ease;
        }
        
        .highlight-feature:hover::before {
            opacity: 1;
            transform: scale(1);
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

    /* Hero section with full screen height */
    .hero-section {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    </style>
</head>
<body class="bg-background">
 
    <!-- Hero Section - Full Screen Height -->
    <section class="hero-section relative px-4 bg-background">
        <div class="max-w-6xl mx-auto">
            <div class="relative z-10">
                <div class="text-center">
                    <span class="inline-block px-4 py-1 rounded-full text-xs font-medium tracking-wider text-secondary border border-secondary/30 mb-4">
                        EXPERIENCE LUXURY & COMFORT
                    </span>
                    
                    <h1 class="text-3xl md:text-5xl font-bold text-secondary mb-4 font-serif">
                        Amenities & Services
                    </h1>
                    <p class="text-lg text-dark max-w-2xl mx-auto">
                        Discover all the premium features and comforts that make Console and Chill your perfect gaming getaway
                    </p>
                </div>
            </div>
            
            <!-- Decorative elements -->
            <div class="absolute top-1/4 left-10 w-40 h-40 rounded-full bg-secondary/10 filter blur-3xl"></div>
            <div class="absolute bottom-1/4 right-10 w-60 h-60 rounded-full bg-accent/10 filter blur-3xl"></div>
        </div>
    </section>
    
    <!-- Featured Amenities -->
    <section class="py-16 px-4 bg-white">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-primary mb-6 font-serif" data-aos="fade-up">
                    Featured Amenity
                </h2>
            </div>
            
            <div class="max-w-3xl mx-auto">
                <!-- Featured Amenity: Pool -->
                <div class="amenity-card bg-background rounded-lg p-8 shadow-subtle fade-in-up" data-aos="fade-up">
                    <div class="flex items-center mb-6">
                        <div class="amenity-icon w-14 h-14 bg-highlight rounded-full flex items-center justify-center mr-5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-semibold text-primary font-serif">Shared Outdoor Pool</h3>
                    </div>
                    <p class="text-gray-600 mb-5 text-lg">
                        Dive into our refreshing outdoor pool, available all year round from 9:00 AM to 2:00 PM. You can purchase your pool access tickets conviniently over the counter.
                    </p>
                    <div class="gallery-container h-64 overflow-hidden rounded-lg">
                        <img src="https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2670&q=80" 
                             alt="Outdoor Pool" 
                             class="w-full h-full object-cover gallery-image">
                        <div class="gallery-overlay flex items-end p-4">
                            <span class="text-white text-sm font-medium">One of the few places in the area with a pool</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Amenities Categories -->
    <section class="py-16 px-4 bg-background subtle-grid">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-primary mb-6 font-serif" data-aos="fade-up">
                    Everything You Need for a Perfect Stay
                </h2>
                <p class="text-gray-600 max-w-2xl mx-auto mb-8" data-aos="fade-up" data-aos-delay="100">
                    Browse through our comprehensive list of amenities designed to make your stay comfortable, convenient, and memorable.
                </p>
                
                <!-- Category Tabs -->
                <div class="flex flex-wrap justify-center gap-2 md:gap-8 mb-12 border-b border-gray-200" data-aos="fade-up" data-aos-delay="200">
                    <button class="category-tab py-3 px-4 text-primary active" data-category="all">
                        All Amenities
                    </button>
                    <button class="category-tab py-3 px-4 text-primary" data-category="entertainment">
                        Entertainment
                    </button>
                    <button class="category-tab py-3 px-4 text-primary" data-category="comfort">
                        Comfort & Essentials
                    </button>
                    <button class="category-tab py-3 px-4 text-primary" data-category="kitchen">
                        Kitchen & Dining
                    </button>
                    <button class="category-tab py-3 px-4 text-primary" data-category="facilities">
                        Facilities & Services
                    </button>
                </div>
            </div>
            
            <!-- All Amenities Section -->
            <div class="amenity-section active" id="all">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Entertainment -->
                    <div class="amenity-card bg-white p-6 rounded-lg shadow-subtle" data-aos="fade-up">
                        <h3 class="text-xl font-semibold text-primary mb-4 font-serif">Entertainment</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">TV with premium channels</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">High-quality sound system</span>
                            </li>
                            <li class="flex items-start highlight-feature">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700 font-medium">PlayStation 4 game console</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">High-speed WiFi</span>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Bathroom -->
                    <div class="amenity-card bg-white p-6 rounded-lg shadow-subtle" data-aos="fade-up" data-aos-delay="100">
                        <h3 class="text-xl font-semibold text-primary mb-4 font-serif">Bathroom</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Dove shampoo & body soap</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Bidet</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Shower gel</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Cleaning products</span>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Bedroom & Laundry -->
                    <div class="amenity-card bg-white p-6 rounded-lg shadow-subtle" data-aos="fade-up" data-aos-delay="200">
                        <h3 class="text-xl font-semibold text-primary mb-4 font-serif">Bedroom & Laundry</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Washer & free dryer</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Extra pillows and blankets</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Room-darkening shades</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Drying rack for clothing</span>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Essentials -->
                    <div class="amenity-card bg-white p-6 rounded-lg shadow-subtle" data-aos="fade-up">
                        <h3 class="text-xl font-semibold text-primary mb-4 font-serif">Essentials</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Towels, bed sheets, and soap</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Toilet paper</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Bed linens</span>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Heating & Cooling -->
                    <div class="amenity-card bg-white p-6 rounded-lg shadow-subtle" data-aos="fade-up" data-aos-delay="100">
                        <h3 class="text-xl font-semibold text-primary mb-4 font-serif">Heating & Cooling</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Air conditioning</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Portable fans</span>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Home Safety -->
                    <div class="amenity-card bg-white p-6 rounded-lg shadow-subtle" data-aos="fade-up" data-aos-delay="200">
                        <h3 class="text-xl font-semibold text-primary mb-4 font-serif">Home Safety</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Smoke alarm</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Fire extinguisher</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">First aid kit</span>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Internet & Office -->
                    <div class="amenity-card bg-white p-6 rounded-lg shadow-subtle" data-aos="fade-up">
                        <h3 class="text-xl font-semibold text-primary mb-4 font-serif">Internet & Office</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start highlight-feature">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700 font-medium">High-speed WiFi</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Dedicated workspace</span>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Kitchen & Dining -->
                    <div class="amenity-card bg-white p-6 rounded-lg shadow-subtle" data-aos="fade-up" data-aos-delay="100">
                        <h3 class="text-xl font-semibold text-primary mb-4 font-serif">Kitchen & Dining</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Full kitchen with cooking space</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Panasonic refrigerator & freezer</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Xiaomi induction stove</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Dishwasher & hot water kettle</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Dishes, silverware & cooking basics</span>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Location Features -->
                    <div class="amenity-card bg-white p-6 rounded-lg shadow-subtle" data-aos="fade-up" data-aos-delay="200">
                        <h3 class="text-xl font-semibold text-primary mb-4 font-serif">Location Features</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Private entrance</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Laundromat nearby</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Private patio or balcony</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Bikes available</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Entertainment Section -->
            <div class="amenity-section" id="entertainment">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="amenity-card bg-white p-6 rounded-lg shadow-subtle" data-aos="fade-up">
                        <h3 class="text-xl font-semibold text-primary mb-4 font-serif">Gaming & Media</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">TV with premium channels</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">High-quality sound system</span>
                            </li>
                            <li class="flex items-start highlight-feature">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700 font-medium">PlayStation 4 game console</span>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="gallery-container h-64 overflow-hidden rounded-lg" data-aos="fade-up" data-aos-delay="100">
                        <img src="https://images.unsplash.com/photo-1593305841991-05c297ba4575?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2574&q=80" 
                             alt="Gaming Setup" 
                             class="w-full h-full object-cover gallery-image">
                        <div class="gallery-overlay flex items-end p-4">
                            <span class="text-white text-sm font-medium">Premium entertainment system for your enjoyment</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Comfort & Essentials Section -->
            <div class="amenity-section" id="comfort">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="amenity-card bg-white p-6 rounded-lg shadow-subtle" data-aos="fade-up">
                        <h3 class="text-xl font-semibold text-primary mb-4 font-serif">Bedroom Comforts</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Extra pillows and blankets</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Room-darkening shades</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Bed linens</span>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="amenity-card bg-white p-6 rounded-lg shadow-subtle" data-aos="fade-up" data-aos-delay="100">
                        <h3 class="text-xl font-semibold text-primary mb-4 font-serif">Bathroom Essentials</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Dove shampoo & body soap</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Bidet</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Shower gel</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Towels & toilet paper</span>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="amenity-card bg-white p-6 rounded-lg shadow-subtle" data-aos="fade-up" data-aos-delay="200">
                        <h3 class="text-xl font-semibold text-primary mb-4 font-serif">Climate Control</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Air conditioning</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Portable fans</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Kitchen & Dining Section -->
            <div class="amenity-section" id="kitchen">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="amenity-card bg-white p-6 rounded-lg shadow-subtle" data-aos="fade-up">
                        <h3 class="text-xl font-semibold text-primary mb-4 font-serif">Kitchen Appliances</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Panasonic refrigerator & freezer</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Xiaomi induction stove</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Dishwasher</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Hot water kettle</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Mini fridge</span>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="amenity-card bg-white p-6 rounded-lg shadow-subtle" data-aos="fade-up" data-aos-delay="100">
                        <h3 class="text-xl font-semibold text-primary mb-4 font-serif">Cooking & Dining</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Cooking basics (pots, pans, oil, salt, pepper)</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Dishes and silverware (bowls, chopsticks, plates, cups)</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Wine glasses</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Dining table</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Coffee</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Facilities & Services Section -->
            <div class="amenity-section" id="facilities">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="amenity-card bg-white p-6 rounded-lg shadow-subtle" data-aos="fade-up">
                        <h3 class="text-xl font-semibold text-primary mb-4 font-serif">Outdoor & Facilities</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start highlight-feature">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700 font-medium">Shared outdoor pool (9:00 AM to 2:00 PM)</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Private patio or balcony</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Bikes available</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Elevator</span>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="amenity-card bg-white p-6 rounded-lg shadow-subtle" data-aos="fade-up" data-aos-delay="100">
                        <h3 class="text-xl font-semibold text-primary mb-4 font-serif">Services</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Pets allowed (assistance animals always welcome)</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Luggage dropoff allowed</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Long term stays allowed (28+ days)</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Self check-in with lockbox</span>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="amenity-card bg-white p-6 rounded-lg shadow-subtle" data-aos="fade-up" data-aos-delay="200">
                        <h3 class="text-xl font-semibold text-primary mb-4 font-serif">Parking & Access</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                      fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Paid parking lot on premises (1 space)</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Private entrance</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">Elevator (52+ inches deep, 32+ inch doorway)</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Spa & Relaxation Services Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <span class="inline-block px-4 py-1 rounded-full text-xs font-medium tracking-wider text-secondary border border-secondary/30 mb-4 animate-fade-in">
                    CHILL SERVICES
                </span>
                <h2 class="text-3xl md:text-4xl font-bold text-primary mb-4 animate-fade-in" style="font-family: 'TAN Nimbus';">
                    Spa & Relaxation Services
                </h2>
                <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto animate-fade-in" style="animation-delay: 0.2s;">
                    Take a break from gaming and indulge in our premium relaxation services.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 stagger-animation">
                <?php if (!empty($services)): ?>
                    <?php foreach ($services as $service): ?>
                        <div class="bg-background p-6 rounded-2xl shadow-md animate-fade-in">
                            <div class="w-12 h-12 bg-secondary/10 rounded-full flex items-center justify-center mb-4">
                                <?php if (!empty($service['icon'])): ?>
                                    <i class="fas fa-<?php echo htmlspecialchars($service['icon']); ?> text-secondary text-xl"></i>
                                <?php else: ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                <?php endif; ?>
                            </div>
                            <h3 class="text-lg font-semibold text-primary mb-2"><?php echo htmlspecialchars($service['name']); ?></h3>
                            <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($service['description']); ?></p>
                            <div class="flex justify-between items-center">
                                <span class="text-secondary font-bold">₱<?php echo number_format($service['price'], 2); ?></span>
                                <?php if (!empty($service['duration'])): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                        <i class="fas fa-clock mr-1"></i> <?php echo htmlspecialchars($service['duration']); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-3 text-center py-8">
                        <p class="text-gray-500">No services available at this time.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    
    <!-- Special Features Section -->
    <section class="py-16 px-4 bg-background subtle-grid">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-dark mb-4 font-serif" data-aos="fade-up">
                    Special Features
                </h2>
                <p class="text-secondary text-xl  max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                    Discover what makes Console and Chill a unique and exceptional staycation experience.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Special Feature 1 -->
                <div class="bg-bacground backdrop-blur-md rounded-xl p-6 border-2 border-dark animate-float" data-aos="fade-up">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-secondary/20 rounded-full flex items-center justify-center mr-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-dark font-serif">Unbeatable Location</h3>
                    </div>
                    <p class="text-dark mb-4">
                        100% of guests in the past year gave this location a 5-star rating. Perfectly situated for both relaxation and exploration.
                    </p>
                    <div class="flex items-center">
                        <div class="flex">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                            </svg>
                        </div>
                        <span class="ml-2 text-dark">5.0 (Location Rating)</span>
                    </div>
                </div>
                
                <!-- Special Feature 2 -->
                <div class="bg-background backdrop-blur-md rounded-xl p-6 border-2 border-dark animate-float" style="animation-delay: 0.3s;" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-secondary/20 rounded-full flex items-center justify-center mr-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-dark font-serif">Dive Right In</h3>
                    </div>
                    <p class="text-dark mb-4">
                        This is one of the few places in the area with a pool. Enjoy a refreshing swim during your stay.
                    </p>
                    <div class="gallery-container h-40 overflow-hidden rounded-lg">
                        <img src="https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2670&q=80" 
                             alt="Pool" 
                             class="w-full h-full object-cover gallery-image">
                        <div class="gallery-overlay flex items-end p-4">
                            <span class="text-white text-sm font-medium">Available from 9:00 AM to 2:00 PM</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="py-16 px-4 bg-background">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-3xl font-bold text-primary mb-6 font-serif" data-aos="fade-up">
                Ready to Experience Console and Chill?
            </h2>
            <p class="text-gray-600 mb-8 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                Book your stay now and enjoy all these amazing amenities in our perfectly located gaming staycation.
            </p>
            <a href="<?php echo $baseUrl; ?>/public/index.php" class="inline-flex items-center px-8 py-3 bg-secondary text-white rounded-md font-medium hover:bg-secondary/90 transition-all duration-300 shadow-subtle animate-pulse-subtle" data-aos="fade-up" data-aos-delay="200">
                <span>Check Availability</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </a>
        </div>
    </section>
    
    <?php require_once APPROOT . '/views/includes/footer.php'; ?>

   
    
    <!-- AOS Animation Library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize AOS animations
            AOS.init({
                duration: 800,
                easing: 'ease-out',
                once: true
            });
            
            // Category tabs functionality
            const categoryTabs = document.querySelectorAll('.category-tab');
            const amenitySections = document.querySelectorAll('.amenity-section');
            
            categoryTabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    // Remove active class from all tabs
                    categoryTabs.forEach(t => t.classList.remove('active'));
                    
                    // Add active class to clicked tab
                    this.classList.add('active');
                    
                    // Hide all sections
                    amenitySections.forEach(section => {
                        section.classList.remove('active');
                    });
                    
                    // Show the selected section
                    const category = this.dataset.category;
                    if (category === 'all') {
                        document.getElementById('all').classList.add('active');
                    } else if (category === 'entertainment') {
                        document.getElementById('entertainment').classList.add('active');
                    } else if (category === 'comfort') {
                        document.getElementById('comfort').classList.add('active');
                    } else if (category === 'kitchen') {
                        document.getElementById('kitchen').classList.add('active');
                    } else if (category === 'facilities') {
                        document.getElementById('facilities').classList.add('active');
                    }
                });
            });
            
            // Scroll to top functionality
            const scrollToTopBtn = document.getElementById('scroll-to-top');
            
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    scrollToTopBtn.classList.add('visible');
                } else {
                    scrollToTopBtn.classList.remove('visible');
                }
            });
            
            scrollToTopBtn.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
            
            // Highlight features on scroll
            const highlightFeatures = document.querySelectorAll('.highlight-feature');
            
            const highlightObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-pulse-subtle');
                        setTimeout(() => {
                            entry.target.classList.remove('animate-pulse-subtle');
                        }, 2000);
                    }
                });
            }, { threshold: 0.8 });
            
            highlightFeatures.forEach(feature => {
                highlightObserver.observe(feature);
            });
        });
    </script>
</body>
</html>