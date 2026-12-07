<?php 
// Include the header
include_once __DIR__ . '/../includes/header.php'; 
?>

<style>
    @font-face {
        font-family: 'TAN Nimbus';
        src: url('path-to-your-font/TANNimbus.woff2') format('woff2'),
             url('path-to-your-font/TANNimbus.woff') format('woff');
        font-weight: normal;
        font-style: normal;
    }

    .tan-nimbus {
        font-family: 'TAN Nimbus', serif;
    }

    .scroll-reveal {
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.6s ease-out;
    }

    .scroll-reveal.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .side-line {
        position: relative;
    }

    .side-line::before {
        content: '';
        position: absolute;
        left: -20px;
        top: 0;
        height: 100%;
        width: 3px;
        background-color: currentColor;
        opacity: 0.2;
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
</style>
<main class="min-h-screen  px-4 font-garet overflow-hidden" >
    <!-- Your existing About Us section -->
    <section class="max-w-7xl mx-auto pt-44 pb-12">
        <div class="grid lg:grid-cols-2 gap-8 items-center">
            <!-- Text Content -->
            <div class="space-y-8">
                <h1 class="text-5xl lg:text-7xl font-normal text-[#4A4238] tan-nimbus" style="letter-spacing: -0.02em;">
                    About <br> Console & Chill
                </h1>
                
                <p class="text-lg text-gray-700 leading-relaxed">
                    Welcome to our urban retreat at Console & Chill! Enjoy unlimited WiFi
                    and a karaoke setup for entertainment. Savor home-cooked meals with
                    a complete kitchen, and relax in a cozy bedroom for a restful sleep.
                    Our condo is ideal for solo travelers, couples, or small groups.
                    Experience comfort and convenience in the heart of the city. Book your
                    stay for a perfect blend of relaxation and excitement!
                </p>

                <div class="space-y-6">
                    <h2 class="text-2xl font-semibold text-[#4A4238]">Unique Features:</h2>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-custom-button flex-shrink-0 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <p class="text-gray-700">Gaming Haven: Enjoy a PlayStation 4 and popular games for a fun, relaxing stay.</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-custom-button flex-shrink-0 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <p class="text-gray-700">Modern Comforts: Free Wi-Fi, air conditioning, a full kitchen, and a flat-screen TV.</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-custom-button flex-shrink-0 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <p class="text-gray-700">Private Balcony: Unwind with fresh air and a peaceful view.</p>
                        </div>
                    </div>
                </div>

                <div class="pt-6">
                    <a href="<?php echo $baseUrl; ?>/app/views/branches/branch-page.php" class="inline-block border-2 border-secondary text-custom-button px-8 py-4 rounded-xl hover:bg-secondary hover:text-white transition-colors">
                        BOOK YOUR STAY
                    </a>
                </div>
            </div>
         

            <!-- Image Section -->
            <div class="relative mt-8 lg:mt-0">
                <div class=""></div>
                <img src="<?php echo $baseUrl; ?>/images/about-image.svg"
                    alt="Console and Chill Interior" 
                    class="relative z-10 w-full h-[600px]"
                />
              
            </div>
        </div>
    </section>

    <!-- New Vision & Mission Section -->
<section class="py-32" style="background-color: whitesmoke;">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Section Divider -->
        <div class="flex items-center gap-4 mb-20">
            <div class="h-[1px] flex-1 bg-primary"></div>
            <div class="w-3 h-3 rounded-full bg-primary"></div>
            <div class="h-[1px] flex-1 bg-primary"></div>
        </div>

        <!-- Vision & Mission Grid -->
        <div class="grid md:grid-cols-2 gap-20 md:gap-32">
            <!-- Vision -->
            <div class="scroll-reveal space-y-6">
                <div class="relative pl-6">
                    <h3 class="tan-nimbus text-5xl text-[#4A4238] side-line">
                        VISION
                    </h3>
                </div>
                <p class="text-lg text-gray-700 leading-relaxed pl-6">
                    To be the top choice for budget-friendly staycations in Console & chill, providing a relaxing and 
                    entertaining home-away-from-home experience for every guest.
                </p>
            </div>

            <!-- Mission -->
            <div class="scroll-reveal space-y-6">
                <div class="relative pl-6">
                    <h3 class="tan-nimbus text-5xl text-[#4A4238] side-line">
                        MISSION
                    </h3>
                </div>
                <p class="text-lg text-gray-700 leading-relaxed pl-6">
                    We strive to provide a cozy, budget-friendly stay with modern amenities and a gaming 
                    experience that ensures relaxation and fun. Our goal is to create a welcoming space 
                    where guests can unwind, recharge, and enjoy a memorable stay.
                </p>
            </div>
        </div>

        <!-- Bottom Decorative Element -->
        
    </div>
</section>
<!-- Our Team Section - Professional Redesign -->
<section class="py-24 bg-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Section Header with decorative elements -->
        <div class="text-center mb-20 scroll-reveal">
            <div class="inline-block relative">
                <span class="absolute -top-6 left-1/2 transform -translate-x-1/2 text-[#6a5d51]/10 text-8xl font-bold">TEAM</span>
                <h2 class="tan-nimbus text-5xl lg:text-6xl text-[#4A4238] mb-6 relative">Meet Our Team</h2>
            </div>
            <div class="w-20 h-1 bg-[#6a5d51] mx-auto mb-6"></div>
            <p class="text-lg text-gray-700 max-w-3xl mx-auto">
                The talented individuals behind Console & Chill who work together to create the perfect gaming staycation experience for our guests.
            </p>
        </div>

            <!-- Leadership Section - Featured Design -->
        <div class="scroll-reveal mb-24">
            <h3 class="text-2xl text-[#4A4238] font-semibold mb-8 relative inline-flex items-center">
                <span class="w-8 h-8 rounded-full bg-[#6a5d51]/10 flex items-center justify-center mr-3">
                    <span class="w-4 h-4 rounded-full bg-[#6a5d51]"></span>
                </span>
                Leadership
                <span class="h-[1px] w-32 bg-[#6a5d51]/30 ml-4"></span>
            </h3>
            
            <div class="max-w-4xl mx-auto">
                <!-- Team Leader - Premium Card -->
                <div class="team-card">
                    <div class="bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition-all duration-300">
                        <div class="flex flex-col md:flex-row">
                            <div class="md:w-2/5 h-96 md:h-auto relative overflow-hidden">
                                <!-- Gradient overlay for image -->
                                <div class="absolute inset-0 bg-gradient-to-br from-[#6a5d51]/5 to-[#6a5d51]/20 z-10"></div>
                                <!-- Image -->
                                <img src="<?php echo $baseUrl; ?>/images/bossing.svg" alt="Jonalyn M. Ortega" class="w-full h-full object-cover" />
                                <!-- Decorative elements -->
                                <div class="absolute top-0 left-0 w-20 h-20 bg-[#6a5d51]/10 rounded-br-3xl z-0"></div>
                                <div class="absolute bottom-0 right-0 w-32 h-32 bg-[#6a5d51]/10 rounded-tl-3xl z-0"></div>
                            </div>
                            <div class="md:w-3/5 p-8 md:p-10 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center mb-1">
                                        <div class="w-10 h-[2px] bg-[#6a5d51] mr-3"></div>
                                        <p class="text-[#6a5d51] uppercase tracking-wider text-sm font-medium">SA/BPM Leader</p>
                                    </div>
                                    <h4 class="text-3xl font-semibold text-[#4A4238] mb-4">Jonalyn M. Ortega</h4>
                                    <p class="text-gray-600 mb-8 leading-relaxed">
                                        As our team leader, Jonalyn oversees all aspects of our project, from systems analysis to business process management, ensuring that Console & Chill delivers an exceptional gaming staycation experience.
                                    </p>
                                </div>
                                <div>
                                    <div class="flex space-x-3">
                                        <a href="https://www.facebook.com/jona.lyn.77736310" class="w-10 h-10 rounded-full bg-[#f8f7f5] flex items-center justify-center text-[#6a5d51] hover:bg-[#6a5d51] hover:text-white transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/>
                                            </svg>
                                        </a>
                                        <a href="https://www.instagram.com/zhieeen_/" class="w-10 h-10 rounded-full bg-[#f8f7f5] flex items-center justify-center text-[#6a5d51] hover:bg-[#6a5d51] hover:text-white transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z"/>
                                            </svg>
                                        </a>
                                       
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Team Grid Sections -->
        <div class="grid md:grid-cols-2 gap-20">
            <!-- Programmers Section -->
            <div class="scroll-reveal">
                <h3 class="text-2xl text-[#4A4238] font-semibold mb-8 relative inline-flex items-center">
                    <span class="w-8 h-8 rounded-full bg-[#6a5d51]/10 flex items-center justify-center mr-3">
                        <span class="w-4 h-4 rounded-full bg-[#6a5d51]"></span>
                    </span>
                    Programmers
                    <span class="h-[1px] w-32 bg-[#6a5d51]/30 ml-4"></span>
                </h3>
                
                <div class="space-y-6">
                    <!-- Programmer Card - New Design -->
                    <div class="team-card">
                        <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 border border-gray-100">
                            <div class="flex flex-col sm:flex-row">
                                <div class="sm:w-1/3 h-60 sm:h-auto relative overflow-hidden">
                                    <!-- Decorative element -->
                                    <div class="absolute top-0 left-0 w-full h-full bg-[#6a5d51]/5 z-0"></div>
                                    <!-- Image -->
                                    <img src="<?php echo $baseUrl; ?>/images/sunnaj.svg" alt="Christian Jannus Sabolo" class="w-full h-full object-cover" />
                                </div>
                                <div class="sm:w-2/3 p-6">
                                    <div class="flex items-center mb-1">
                                        <div class="w-6 h-[2px] bg-[#6a5d51] mr-2"></div>
                                        <p class="text-[#6a5d51] uppercase tracking-wider text-xs font-medium">Database</p>
                                    </div>
                                    <h4 class="text-xl font-semibold text-[#4A4238] mb-2">Christian Jannus Sabolo</h4>
                                    <p class="text-gray-600 text-sm mb-4">Manages our database architecture and ensures data integrity across all systems.</p>
                                    <div class="flex space-x-2">
                                        <a href="#" class="w-8 h-8 rounded-full bg-[#f8f7f5] flex items-center justify-center text-[#6a5d51] hover:bg-[#6a5d51] hover:text-white transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/>
                                            </svg>
                                        </a>
                                        <a href="https://www.instagram.com/sunn4j/" class="w-8 h-8 rounded-full bg-[#f8f7f5] flex items-center justify-center text-[#6a5d51] hover:bg-[#6a5d51] hover:text-white transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Programmer 2 -->
                    <div class="team-card">
                        <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 border border-gray-100">
                            <div class="flex flex-col sm:flex-row">
                                <div class="sm:w-1/3 h-60 sm:h-auto relative overflow-hidden">
                                    <div class="absolute top-0 left-0 w-full h-full bg-[#6a5d51]/5 z-0"></div>
                                    <img src="<?php echo $baseUrl; ?>/images/jassy.jpg" alt="Jan Hennessy Samson" class="w-full h-full object-cover" />
                                </div>
                                <div class="sm:w-2/3 p-6">
                                    <div class="flex items-center mb-1">
                                        <div class="w-6 h-[2px] bg-[#6a5d51] mr-2"></div>
                                        <p class="text-[#6a5d51] uppercase tracking-wider text-xs font-medium">Admin</p>
                                    </div>
                                    <h4 class="text-xl font-semibold text-[#4A4238] mb-2">Jan Hennessy Samson</h4>
                                    <p class="text-gray-600 text-sm mb-4">Oversees administrative functions and ensures smooth operation of our platform.</p>
                                    <div class="flex space-x-2">
                                        <a href="https://www.facebook.com/YoursTrully.UwU/" class="w-8 h-8 rounded-full bg-[#f8f7f5] flex items-center justify-center text-[#6a5d51] hover:bg-[#6a5d51] hover:text-white transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/>
                                            </svg>
                                        </a>
                                        <a href="https://www.instagram.com/ahzie__" class="w-8 h-8 rounded-full bg-[#f8f7f5] flex items-center justify-center text-[#6a5d51] hover:bg-[#6a5d51] hover:text-white transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Programmer 3 -->
                    <div class="team-card">
                        <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 border border-gray-100">
                            <div class="flex flex-col sm:flex-row">
                                <div class="sm:w-1/3 h-60 sm:h-auto relative overflow-hidden">
                                    <div class="absolute top-0 left-0 w-full h-full bg-[#6a5d51]/5 z-0"></div>
                                    <img src="<?php echo $baseUrl; ?>/images/chamber.svg" alt="Chamber" class="w-full h-full object-cover" />
                                </div>
                                <div class="sm:w-2/3 p-6">
                                    <div class="flex items-center mb-1">
                                        <div class="w-6 h-[2px] bg-[#6a5d51] mr-2"></div>
                                        <p class="text-[#6a5d51] uppercase tracking-wider text-xs font-medium">User</p>
                                    </div>
                                    <h4 class="text-xl font-semibold text-[#4A4238] mb-2">Hanz Kelvin Llurag</h4>
                                    <p class="text-gray-600 text-sm mb-4">Manages user accounts and authentication processes.</p>
                                    <div class="flex space-x-2">
                                        <a href="https://www.facebook.com/bynd.instinct" class="w-8 h-8 rounded-full bg-[#f8f7f5] flex items-center justify-center text-[#6a5d51] hover:bg-[#6a5d51] hover:text-white transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/>
                                            </svg>
                                        </a>
                                        <a href="https://www.instagram.com/kelvin.hanz/" class="w-8 h-8 rounded-full bg-[#f8f7f5] flex items-center justify-center text-[#6a5d51] hover:bg-[#6a5d51] hover:text-white transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documentation Section -->
            <div class="scroll-reveal">
                <h3 class="text-2xl text-[#4A4238] font-semibold mb-8 relative inline-flex items-center">
                    <span class="w-8 h-8 rounded-full bg-[#6a5d51]/10 flex items-center justify-center mr-3">
                        <span class="w-4 h-4 rounded-full bg-[#6a5d51]"></span>
                    </span>
                    Documentation
                    <span class="h-[1px] w-32 bg-[#6a5d51]/30 ml-4"></span>
                </h3>
                
                <div class="space-y-6">
                    <!-- Documentation Team Member 1 -->
                    <div class="team-card">
                        <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 border border-gray-100">
                            <div class="flex flex-col sm:flex-row">
                                <div class="sm:w-1/3 h-60 sm:h-auto relative overflow-hidden">
                                    <div class="absolute top-0 left-0 w-full h-full bg-[#6a5d51]/5 z-0"></div>
                                    <img src="<?php echo $baseUrl; ?>/images/shiella.svg" alt="Sheilla Mae G. Sampaga" class="w-full h-full object-cover" />
                                </div>
                                <div class="sm:w-2/3 p-6">
                                    <div class="flex items-center mb-1">
                                        <div class="w-6 h-[2px] bg-[#6a5d51] mr-2"></div>
                                        <p class="text-[#6a5d51] uppercase tracking-wider text-xs font-medium">Documentation</p>
                                    </div>
                                    <h4 class="text-xl font-semibold text-[#4A4238] mb-2">Sheilla Mae G. Sampaga</h4>
                                    <p class="text-gray-600 text-sm mb-4">Creates comprehensive documentation for our systems and user guides.</p>
                                    <div class="flex space-x-2">
                                        <a href="https://www.facebook.com/sheillamae.sampaga" class="w-8 h-8 rounded-full bg-[#f8f7f5] flex items-center justify-center text-[#6a5d51] hover:bg-[#6a5d51] hover:text-white transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/>
                                            </svg>
                                        </a>
                                        <a href="https://www.instagram.com/sxeilla_" class="w-8 h-8 rounded-full bg-[#f8f7f5] flex items-center justify-center text-[#6a5d51] hover:bg-[#6a5d51] hover:text-white transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                       <!-- Documentation Team Member 2 -->
                    <div class="team-card">
                        <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 border border-gray-100">
                            <div class="flex flex-col sm:flex-row">
                                <div class="sm:w-1/3 h-60 sm:h-auto relative overflow-hidden">
                                    <div class="absolute top-0 left-0 w-full h-full bg-[#6a5d51]/5 z-0"></div>
                                    <img src="<?php echo $baseUrl; ?>/images/sefulan.svg" alt="Sheilla Mae G. Sampaga" class="w-full h-full object-cover" />
                                </div>
                                <div class="sm:w-2/3 p-6">
                                    <div class="flex items-center mb-1">
                                        <div class="w-6 h-[2px] bg-[#6a5d51] mr-2"></div>
                                        <p class="text-[#6a5d51] uppercase tracking-wider text-xs font-medium">Documentation</p>
                                    </div>
                                    <h4 class="text-xl font-semibold text-[#4A4238] mb-2">Shennel Kaye Sefulan</h4>
                                    <p class="text-gray-600 text-sm mb-4">Develops detailed user guides and technical docs.</p>
                                    <div class="flex space-x-2">
                                        <a href="https://www.facebook.com/shencute.24" class="w-8 h-8 rounded-full bg-[#f8f7f5] flex items-center justify-center text-[#6a5d51] hover:bg-[#6a5d51] hover:text-white transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/>
                                            </svg>
                                        </a>
                                        <a href="https://www.instagram.com/shennnn24/" class="w-8 h-8 rounded-full bg-[#f8f7f5] flex items-center justify-center text-[#6a5d51] hover:bg-[#6a5d51] hover:text-white transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                       <!-- Documentation Team Member 3 -->
                    <div class="team-card">
                        <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 border border-gray-100">
                            <div class="flex flex-col sm:flex-row">
                                <div class="sm:w-1/3 h-60 sm:h-auto relative overflow-hidden">
                                    <div class="absolute top-0 left-0 w-full h-full bg-[#6a5d51]/5 z-0"></div>
                                    <img src="<?php echo $baseUrl; ?>/images/carla.svg" alt="Carla Jane F. Badong" class="w-full h-full object-cover" />
                                </div>
                                <div class="sm:w-2/3 p-6">
                                    <div class="flex items-center mb-1">
                                        <div class="w-6 h-[2px] bg-[#6a5d51] mr-2"></div>
                                        <p class="text-[#6a5d51] uppercase tracking-wider text-xs font-medium">Documentation</p>
                                    </div>
                                    <h4 class="text-xl font-semibold text-[#4A4238] mb-2">Carla Jane F. Badong</h4>
                                    <p class="text-gray-600 text-sm mb-4">Creates clear, concise documentation for our team</p>
                                    <div class="flex space-x-2">
                                        <a href="https://www.facebook.com/carla.jane.f.badong" class="w-8 h-8 rounded-full bg-[#f8f7f5] flex items-center justify-center text-[#6a5d51] hover:bg-[#6a5d51] hover:text-white transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/>
                                            </svg>
                                        </a>
                                        <a href="https://www.instagram.com/prtty_carlah/" class="w-8 h-8 rounded-full bg-[#f8f7f5] flex items-center justify-center text-[#6a5d51] hover:bg-[#6a5d51] hover:text-white transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    

                    

                   
                </div>
            </div>
        </div>
    </div>

    <!-- Decorative background elements -->
    <div class="absolute top-0 right-0 w-64 h-64 bg-[#6a5d51]/5 rounded-bl-full -z-10"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-[#6a5d51]/5 rounded-tr-full -z-10"></div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Your existing animations...

        // Scroll reveal animation
        const observerOptions = {
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.scroll-reveal').forEach((element) => {
            observer.observe(element);
        });

        // Team cards staggered animation
        const teamCards = document.querySelectorAll('.team-card');
        teamCards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'all 0.4s ease';
            card.style.transitionDelay = `${index * 0.1}s`;
            
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 300);
        });
    });
</script>

<!-- Additional styles for the team section -->
<style>
    /* Professional hover effects */
    .team-card {
        transition: all 0.3s ease;
    }
    
    .team-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px -5px rgba(106, 93, 81, 0.1);
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .team-card {
            max-width: 100%;
        }
    }
    
    /* Animation for staggered appearance */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .scroll-reveal.visible {
        animation: fadeInUp 0.6s ease-out forwards;
    }
</style>



<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Your existing animations...

        // Scroll reveal animation
        const observerOptions = {
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.scroll-reveal').forEach((element) => {
            observer.observe(element);
        });
    });
</script>

<?php 
// Include the footer
include_once __DIR__ . '/../includes/footer.php'; 
?>