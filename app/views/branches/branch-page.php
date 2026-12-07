<?php 
// Include the header
include_once __DIR__ . '/../includes/header.php';

// Include required controllers
require_once __DIR__ . '/../../controllers/BranchController.php';
require_once __DIR__ . '/../../controllers/RoomController.php';
require_once __DIR__ . '/../../controllers/AmenityController.php';
require_once __DIR__ . '/../../controllers/ServiceController.php';

// Create controller instances
$branchController = new BranchController();
$roomController = new RoomController();
$amenityController = new AmenityController();
$serviceController = new ServiceController(); 

// Get all branches
$branches = $branchController->getAllBranches();

// Get featured room
$featuredRooms = $roomController->getFeaturedRooms();
$featuredRoom = !empty($featuredRooms) ? $featuredRooms[0] : null;

// Get all active services from the database
$services = $serviceController->getAllActiveServices();

// Get standard amenities (limited to 8)
$standardAmenities = $amenityController->getStandardAmenities(8);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Rooms | Console and Chill - Gaming Staycation Experience</title>
    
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
    .stagger-animation > *:nth-child(7) { animation-delay: 0.7s; }
    .stagger-animation > *:nth-child(8) { animation-delay: 0.8s; }
    .stagger-animation > *:nth-child(9) { animation-delay: 0.9s; }
    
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
    
    /* Filter buttons */
    .filter-btn {
        transition: all 0.3s ease;
    }
    
    .filter-btn.active {
        background-color: #6a5d51;
        color: white;
    }
    
    /* Amenity tags */
    .amenity-tag {
        transition: all 0.3s ease;
    }
    
    .amenity-tag:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }
    
    /* Background pattern */
    .bg-pattern {
        background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%236a5d51' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    
    /* Room detail modal */
    .modal {
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }
    
    .modal.active {
        opacity: 1;
        visibility: visible;
    }
    
    .modal-content {
        transform: translateY(20px);
        transition: all 0.3s ease;
    }
    
    .modal.active .modal-content {
        transform: translateY(0);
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
        background: #6a5d51;
        border-radius: 4px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
    </style>
</head>
<body class="bg-background">
    
    <!-- Page Hero Section -->
    <section class="relative pt-32 pb-20 bg-pattern">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center">
                <span class="inline-block px-4 py-1 rounded-full text-xs font-medium tracking-wider text-secondary border border-secondary/30 mb-4 animate-fade-in">
                    CONSOLE GAMING STAYCATION
                </span>
                
                <h1 class="text-4xl md:text-5xl font-bold text-primary mb-6 leading-tight animate-fade-in" style="font-family: 'TAN Nimbus';">
                    Our Gaming Rooms
                </h1>
                
                <p class="text-lg text-gray-600 mb-8 animate-fade-in" style="animation-delay: 0.2s;">
                    Choose from our selection of premium console gaming rooms across multiple locations, each designed to provide the ultimate gaming and relaxation experience.
                </p>
            </div>
        </div>
    </section>

    <!-- Branch Filter Section -->
    <section class="py-8 bg-white">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap justify-center gap-4">
                <button class="filter-btn active px-6 py-2 rounded-full border-2 border-secondary text-secondary hover:bg-secondary hover:text-white transition-all duration-300" data-filter="all">
                    All Locations
                </button>
                <?php foreach ($branches as $branch): ?>
                <button class="filter-btn px-6 py-2 rounded-full border-2 border-secondary/30 text-secondary hover:bg-secondary hover:text-white transition-all duration-300" data-filter="<?php echo $branch['id']; ?>">
                    <?php echo $branch['name']; ?>
                </button>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php foreach ($branches as $branch): 
        // Get rooms for this branch
        $branchRooms = $roomController->getRoomsByBranch($branch['id']);
        $branchId = strtolower(str_replace(' ', '-', $branch['name']));
    ?>
    <!-- <?php echo $branch['name']; ?> Branch Section -->
    <section class="py-16 <?php echo ($branch['id'] % 2 == 0) ? 'bg-white' : 'bg-background'; ?>" id="branch-<?php echo $branch['id']; ?>">
        <div class="container mx-auto px-4">
            <div class="mb-12">
                <h2 class="text-3xl font-bold text-primary mb-4 animate-fade-in" style="font-family: 'TAN Nimbus';">
                    <?php echo $branch['name']; ?> Branch
                </h2>
                <p class="text-lg text-gray-600 animate-fade-in" style="animation-delay: 0.2s;">
                    <?php echo $branch['description']; ?>
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 stagger-animation">
                <?php foreach ($branchRooms as $room): ?>
                <!-- <?php echo $room['name']; ?> -->
                <div class="room-card bg-white rounded-2xl overflow-hidden animate-fade-in" data-location="<?php echo $branch['id']; ?>">
                    <div class="room-image h-64 overflow-hidden relative">
                        <?php if ($room['image']): ?>
                            <img src="../../../<?php echo $room['image']; ?>" alt="<?php echo $room['name']; ?>" class="w-full h-full object-cover transition-all duration-700">                  
                        <?php else: ?>
                            <img src="/images/room-placeholder.jpg" alt="<?php echo $room['name']; ?>" class="w-full h-full object-cover transition-all duration-700">
                        <?php endif; ?>
                        
                        <?php if ($room['is_popular']): ?>
                        <div class="absolute top-4 left-4">
                            <span class="bg-secondary/90 text-white px-3 py-1 rounded-full text-xs font-medium">Popular</span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="room-details p-6">
                        <div class="flex justify-between items-center mb-3">
                            <h3 class="text-xl font-semibold text-primary"><?php echo $room['name']; ?></h3>
                            <span class="text-secondary font-bold">₱<?php echo number_format($room['price'], 2); ?>/night</span>
                        </div>
                        <p class="text-gray-600 mb-4"><?php echo substr($room['description'], 0, 100) . '...'; ?></p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="amenity-tag text-xs bg-secondary/10 text-secondary px-2 py-1 rounded-full"><?php echo $room['capacity']; ?> Guests</span>
                            
                            <?php foreach ($room['amenities'] as $amenity): ?>
                            <span class="amenity-tag text-xs bg-secondary/10 text-secondary px-2 py-1 rounded-full"><?php echo $amenity['name']; ?></span>
                            <?php endforeach; ?>
                        </div>
                        <a href="<?php echo $config['base_url']; ?>/app/views/room/view.php?id=<?php echo $room['id']; ?>" class="view-btn inline-block w-full text-center px-4 py-3 bg-secondary text-white rounded-xl text-sm font-medium hover:bg-secondary/90 transition-all duration-300">
                             View Details
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endforeach; ?>

    <!-- FAQ Section -->
    <section class="py-16 bg-background">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <span class="inline-block px-4 py-1 rounded-full text-xs font-medium tracking-wider text-secondary border border-secondary/30 mb-4 animate-fade-in">
                    QUESTIONS & ANSWERS
                </span>
                
                <h2 class="text-3xl md:text-4xl font-bold text-primary mb-4 animate-fade-in" style="font-family: 'TAN Nimbus';">
                    Frequently Asked Questions
                </h2>
                
                <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto animate-fade-in" style="animation-delay: 0.2s;">
                    Find answers to common questions about our gaming rooms and booking process.
                </p>
            </div>
            
            <div class="max-w-3xl mx-auto">
                <div class="space-y-4">
                    <div class="bg-white rounded-xl overflow-hidden shadow-md">
                        <button class="faq-toggle w-full px-6 py-4 text-left font-medium text-primary flex justify-between items-center">
                            <span>What's included in the room price?</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary transform transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="faq-content px-6 pb-4 hidden">
                            <p class="text-gray-600">
                                Each room includes access to all gaming consoles listed in the room description, high-speed internet, complimentary snacks and beverages, and 24/7 technical support. Additional services like spa treatments and game rentals are available for an extra charge.
                            </p>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-xl overflow-hidden shadow-md">
                        <button class="faq-toggle w-full px-6 py-4 text-left font-medium text-primary flex justify-between items-center">
                            <span>Can I bring my own games?</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary transform transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="faq-content px-6 pb-4 hidden">
                            <p class="text-gray-600">
                                Yes, you're welcome to bring your own games. We have a wide selection of popular titles, but if you have specific games you'd like to play, feel free to bring them along. Just make sure they're compatible with the consoles in your chosen room.
                            </p>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-xl overflow-hidden shadow-md">
                        <button class="faq-toggle w-full px-6 py-4 text-left font-medium text-primary flex justify-between items-center">
                            <span>What spa services are available?</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary transform transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="faq-content px-6 pb-4 hidden">
                            <p class="text-gray-600">
                                We offer a variety of relaxation services including gamer's massage therapy, aromatherapy, eye relaxation treatments, reflexology, and hydration therapy. You can book these services individually or as part of a package when you reserve your room.
                            </p>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-xl overflow-hidden shadow-md">
                        <button class="faq-toggle w-full px-6 py-4 text-left font-medium text-primary flex justify-between items-center">
                            <span>What's your cancellation policy?</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary transform transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="faq-content px-6 pb-4 hidden">
                            <p class="text-gray-600">
                                We offer free cancellation up to 48 hours before your scheduled check-in. Cancellations made within 48 hours of check-in will be charged 50% of the booking fee. No-shows will be charged the full amount.
                            </p>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-xl overflow-hidden shadow-md">
                        <button class="faq-toggle w-full px-6 py-4 text-left font-medium text-primary flex justify-between items-center">
                            <span>Which branch should I choose?</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary transform transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="faq-content px-6 pb-4 hidden">
                            <p class="text-gray-600">
                                Each branch offers a unique experience: Imus is our flagship with the most room options, Tagaytay offers scenic views with premium rooms, and Amadeo specializes in relaxation services. Choose based on your location preference and desired experience.
                            </p>
                        </div>
                    </div>

                    <!-- New FAQ Questions -->
                    <div class="bg-white rounded-xl overflow-hidden shadow-md">
                        <button class="faq-toggle w-full px-6 py-4 text-left font-medium text-primary flex justify-between items-center">
                            <span>Do you offer group bookings or party packages?</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary transform transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="faq-content px-6 pb-4 hidden">
                            <p class="text-gray-600">
                                Yes! We offer special packages for groups and events. Our party packages include multiple room bookings, catering options, and customized gaming tournaments. Contact our events team for more details and special group rates.
                            </p>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl overflow-hidden shadow-md">
                        <button class="faq-toggle w-full px-6 py-4 text-left font-medium text-primary flex justify-between items-center">
                            <span>What's your check-in and check-out time?</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary transform transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="faq-content px-6 pb-4 hidden">
                            <p class="text-gray-600">
                                Standard check-in time is 2:00 PM and check-out is 12:00 PM. Early check-in and late check-out can be arranged based on availability for an additional fee. Please contact us in advance to request these services.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Include the footer -->
    <?php 
    include_once __DIR__ . '/../includes/footer.php'; 
    ?>

    <!-- JavaScript for interactions -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Filter buttons
            const filterButtons = document.querySelectorAll('.filter-btn');
            const roomCards = document.querySelectorAll('.room-card');

            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    filterButtons.forEach(btn => {
                        btn.classList.remove('active', 'bg-secondary', 'text-white');
                        btn.classList.add('border-secondary/30');
                    });
                    
                    // Add active class to clicked button
                    this.classList.add('active', 'bg-secondary', 'text-white');
                    this.classList.remove('border-secondary/30');
                    
                    // Get the filter location from data attribute
                    const filterLocation = this.getAttribute('data-filter');
                    
                    // Show/hide room cards based on filter
                    roomCards.forEach(card => {
                        const cardLocation = card.getAttribute('data-location');
                    
                        if (filterLocation === 'all') {
                            card.closest('.room-card').style.display = 'block';
                            card.classList.add('animate-fade-in');
                        } else {
                            if (cardLocation === filterLocation) {
                                card.closest('.room-card').style.display = 'block';
                                card.classList.add('animate-fade-in');
                            } else {
                                card.closest('.room-card').style.display = 'none';
                                card.classList.remove('animate-fade-in');
                            }
                        }
                    });
                    
                    // Show/hide branch sections based on filter
                    const branchSections = document.querySelectorAll('section[id^="branch-"]');
                    branchSections.forEach(section => {
                        const sectionId = section.id;
                        const branchId = sectionId.split('-')[1];
                        
                        if (filterLocation === 'all') {
                            section.style.display = 'block';
                        } else {
                            if (branchId === filterLocation) {
                                section.style.display = 'block';
                            } else {
                                section.style.display = 'none';
                            }
                        }
                    });
                });
            });
            
            // Rest of the JavaScript remains the same
            // FAQ toggles
            const faqToggles = document.querySelectorAll('.faq-toggle');
            
            faqToggles.forEach(toggle => {
                toggle.addEventListener('click', function() {
                    const content = this.nextElementSibling;
                    const arrow = this.querySelector('svg');
                    
                    // Toggle content visibility
                    if (content.classList.contains('hidden')) {
                        content.classList.remove('hidden');
                        arrow.classList.add('rotate-180');
                    } else {
                        content.classList.add('hidden');
                        arrow.classList.remove('rotate-180');
                    }
                });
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
        });
    </script>
</body>
</html>
