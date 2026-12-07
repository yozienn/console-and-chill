<?php
require_once '../../config/config.php';
require_once APPROOT . '/views/includes/header.php';

// Include the Mailer class
require_once __DIR__ . '/../../core/Mailer.php';
$mailer = new App\Core\Mailer();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];
    $inquiry_type = $_POST['inquiry_type'];
    
    $to = "contact@example.com"; // Admin email
    $subject = "New Contact Form Message from Console & Chill";
    
    // Prepare email content
    $email_content = "Name: $name\n";
    $email_content .= "Email: $email\n";
    $email_content .= "Phone: $phone\n";
    $email_content .= "Inquiry Type: $inquiry_type\n\n";
    $email_content .= "Message:\n$message\n";
    
    // Send email using the Mailer class
    if ($mailer->send($to, $subject, $email_content)) {
        $success = true; // Email sent successfully
    } else {
        $error = "Failed to send email. Please try again later.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Console & Chill</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#341f0e', // Text color
                        secondary: '#6a5d51', // Button color
                        accent: '#4a3f37',
                        background: '#f1f1f1', // Background color
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                        nimbus: ['TAN Nimbus', 'serif'],
                    },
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
        font-display: swap;
    }
    
    .font-nimbus {
        font-family: 'TAN Nimbus', serif;
    }
    
    /* Smooth scrolling */
    html {
        scroll-behavior: smooth;
    }
    
    /* Form focus styles */
    input:focus, textarea:focus, select:focus {
        box-shadow: 0 0 0 3px rgba(106, 93, 81, 0.2);
    }
    
    /* Custom placeholder color */
    ::placeholder {
        color: #9ca3af;
        opacity: 1;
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
    .map {
        padding: 20%;
    }
</style>
</head>
<body class="bg-background text-gray-800 font-sans">
    <main class="min-h-screen px-4 sm:px-6 lg:px-8">
        <section class="max-w-7xl mx-auto pt-24 md:pt-32 lg:pt-44 pb-12">
            <!-- Page Header -->
            <div class="mb-16 animate-fade-in" data-aos="fade-up">
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold mb-6 font-nimbus text-primary">Get in touch</h1>
                <p class="text-gray-600 max-w-2xl mb-8 text-base sm:text-lg">
                    Have questions about our gaming staycation experience? Want to make a reservation or check availability? 
                    We're here to help make your gaming getaway perfect.
                </p>
                <div class="h-1 w-20 bg-primary rounded"></div>
            </div>

            <div class="grid md:grid-cols-2 gap-8 lg:gap-16 mb-16">
                <!-- Contact Form -->
                <div class="bg-white rounded-xl p-6 sm:p-8 shadow-sm border border-gray-100" data-aos="fade-right">
                    <h2 class="text-2xl font-semibold mb-6 font-nimbus">Send a Message</h2>
                    <p class="text-gray-600 text-sm mb-8">
                        Fill out the form below and our team will get back to you within 24 hours. We're excited to hear from you!
                    </p>

                    <?php if (isset($success)): ?>
                        <div class="bg-green-50 text-green-800 p-4 mb-6 rounded-lg">
                            <div class="flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <span>Thank you for your message! We'll get back to you soon.</span>
                            </div>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="space-y-8" id="contactForm">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Your Name</label>
                                <input 
                                    type="text" 
                                    id="name"
                                    name="name" 
                                    placeholder="Name" 
                                    required 
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none transition-colors bg-gray-50"
                                >
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                                <input 
                                    type="email" 
                                    id="email"
                                    name="email" 
                                    placeholder="john@example.com" 
                                    required 
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none transition-colors bg-gray-50"
                                >
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <label for="inquiry_type" class="block text-sm font-medium text-gray-700 mb-1">Inquiry Type</label>
                                <select 
                                    id="inquiry_type" 
                                    name="inquiry_type" 
                                    required 
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none transition-colors bg-gray-50 appearance-none"
                                    style="background-image: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"M6 9l6 6 6-6\"/></svg>'); background-repeat: no-repeat; background-position: right 1rem center; background-size: 1em;"
                                >
                                    <option value="">Select an option</option>
                                    <option value="reservation">Reservation</option>
                                    <option value="availability">Check Availability</option>
                                    <option value="pricing">Pricing Information</option>
                                    <option value="amenities">Amenities Questions</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                                <input 
                                    type="tel" 
                                    id="phone"
                                    name="phone" 
                                    placeholder="09123456789" 
                                    pattern="[0-9]{11}" 
                                    maxlength="11"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none transition-colors bg-gray-50"
                                >
                            </div>
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Your Message</label>
                            <textarea 
                                id="message"
                                name="message" 
                                placeholder="Type your message here..." 
                                rows="5" 
                                required 
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none transition-colors bg-gray-50 resize-none"
                            ></textarea>
                        </div>

                        <button type="submit" class="inline-block px-8 py-3 bg-primary text-white hover:bg-primary/90 rounded-full font-semibold text-sm uppercase tracking-wider transition-all duration-300 ease-in-out shadow-sm hover:shadow">
                            Submit Message
                        </button>
                    </form>
                </div>

                <!-- Contact Info -->
                <div class="space-y-6" data-aos="fade-left">
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 transition-all duration-300 hover:shadow-md hover:-translate-y-1">
                        <div class="flex items-start">
                            <div class="bg-primary/10 p-3 rounded-full mr-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold mb-2 font-nimbus">Call Us</h3>
                                <p class="text-gray-600 text-sm mb-3">
                                    Our friendly staff is available to answer your calls during business hours.
                                </p>
                                <a href="tel:+639123456789" class="text-primary hover:text-accent transition-colors flex items-center gap-1 font-medium">
                                    +63 912 345 6789
                                </a>
                                <p class="text-gray-500 text-xs mt-1">Available: 9:00 AM - 8:00 PM (Mon-Sun)</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 transition-all duration-300 hover:shadow-md hover:-translate-y-1">
                        <div class="flex items-start">
                            <div class="bg-primary/10 p-3 rounded-full mr-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold mb-2 font-nimbus">Email Us</h3>
                                <p class="text-gray-600 text-sm mb-3">
                                    Send us an email anytime! We typically respond within 24 hours.
                                </p>
                                <a href="mailto:contact@example.com" class="text-primary hover:text-accent transition-colors flex items-center gap-1 font-medium">
                                    contact@example.com
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 transition-all duration-300 hover:shadow-md hover:-translate-y-1">
                        <div class="flex items-start">
                            <div class="bg-primary/10 p-3 rounded-full mr-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold mb-2 font-nimbus">Visit Us</h3>
                                <p class="text-gray-600 text-sm mb-3">
                                    Experience Console & Chill in person! Our location is easily accessible.
                                </p>
                                <a href="https://maps.app.goo.gl/1JKsVZFnGQXH5YDHA" target="_blank" rel="noopener noreferrer" class="text-primary hover:text-accent transition-colors font-medium">
                                    123 La Joya Street, Imus City, Cavite 4103, Philippines
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 transition-all duration-300 hover:shadow-md hover:-translate-y-1">
                        <div class="flex items-start">
                            <div class="bg-primary/10 p-3 rounded-full mr-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold mb-2 font-nimbus">Follow Us</h3>
                                <p class="text-gray-600 text-sm mb-3">
                                    Stay updated with our latest gaming setups, promotions, and events.
                                </p>
                                <div class="flex gap-4">
                                    <a href="https://facebook.com/consoleandchill" target="_blank" rel="noopener noreferrer" class="text-primary hover:text-accent transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z"/>
                                        </svg>
                                    </a>
                                    <a href="https://instagram.com/consoleandchill" target="_blank" rel="noopener noreferrer" class="text-primary hover:text-accent transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                        </svg>
                                    </a>
                                    <a href="https://twitter.com/consoleandchill" target="_blank" rel="noopener noreferrer" class="text-primary hover:text-accent transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Map -->
            <div class="bg-white rounded-xl p-6 sm:p-8 shadow-sm border border-gray-100" data-aos="fade-up" >
                <h2 class="text-2xl font-semibold mb-6 font-nimbus">Our Location</h2>
                <div class="relative overflow-hidden w-full rounded-xl shadow-md map" >
                    <iframe 
                        class="absolute top-0 left-0 w-full h-full border-0"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3864.957757517331!2d120.93982!3d14.429592!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397d279b7c3c42f%3A0x8c0e3797625c48ab!2sLa%20Joya%20St%2C%20Imus%2C%20Cavite!5e0!3m2!1sen!2sph!4v1709126400000!5m2!1sen!2sph"
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Form validation
            const form = document.getElementById('contactForm');
            
            if (form) {
                form.addEventListener('submit', function(e) {
                    const name = document.getElementById('name');
                    const email = document.getElementById('email');
                    const message = document.getElementById('message');
                    const inquiry = document.getElementById('inquiry_type');
                    
                    let isValid = true;
                    
                    // Simple validation
                    if (!name.value.trim()) {
                        highlightError(name);
                        isValid = false;
                    } else {
                        removeHighlight(name);
                    }
                    
                    if (!email.value.trim() || !isValidEmail(email.value)) {
                        highlightError(email);
                        isValid = false;
                    } else {
                        removeHighlight(email);
                    }
                    
                    if (!message.value.trim()) {
                        highlightError(message);
                        isValid = false;
                    } else {
                        removeHighlight(message);
                    }
                    
                    if (!inquiry.value) {
                        highlightError(inquiry);
                        isValid = false;
                    } else {
                        removeHighlight(inquiry);
                    }
                    
                    if (!isValid) {
                        e.preventDefault();
                    }
                });
            }
            
            // Animation on scroll
            const animateElements = document.querySelectorAll('[data-aos]');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-in');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });
            
            animateElements.forEach(el => {
                el.classList.add('opacity-0', 'translate-y-8', 'transition-all', 'duration-700', 'ease-out');
                observer.observe(el);
            });
            
            document.addEventListener('scroll', function() {
                animateElements.forEach(el => {
                    if (isElementInViewport(el) && !el.classList.contains('animate-in')) {
                        el.classList.add('animate-in');
                    }
                });
            });
            
            // Helper functions
            function highlightError(element) {
    element.classList.add('border-red-500', 'bg-red-50');
    element.classList.remove('border-gray-300', 'bg-gray-50');
    
    // Add error message
    const parent = element.parentElement;
    let errorMessage = parent.querySelector('.error-message');
    
    if (!errorMessage) {
        errorMessage = document.createElement('p');
        errorMessage.className = 'text-red-500 text-xs mt-1 error-message';
        errorMessage.textContent = 'This field is required';
        
        if (element.id === 'email' && element.value) {
            errorMessage.textContent = 'Please enter a valid email address';
        }
        
        parent.appendChild(errorMessage);
    }
}

function removeHighlight(element) {
    element.classList.remove('border-red-500', 'bg-red-50');
    element.classList.add('border-gray-300', 'bg-gray-50');
    
    // Remove error message if exists
    const parent = element.parentElement;
    const errorMessage = parent.querySelector('.error-message');
    if (errorMessage) {
        parent.removeChild(errorMessage);
    }
}
            
            function isValidEmail(email) {
                const re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
                return re.test(String(email).toLowerCase());
            }
            
            function isElementInViewport(el) {
                const rect = el.getBoundingClientRect();
                return (
                    rect.top <= (window.innerHeight || document.documentElement.clientHeight) &&
                    rect.bottom >= 0
                );
            }
        });
        
        // Add animation class
        document.querySelectorAll('.animate-in').forEach(el => {
            el.style.opacity = '1';
            el.style.transform = 'translateY(0)';
        });
        
        // Add CSS for animations
        const style = document.createElement('style');
        style.textContent = `
            .animate-fade-in {
                opacity: 0;
                transform: translateY(20px);
                animation: fadeIn 0.8s ease forwards;
            }
            
            @keyframes fadeIn {
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .animate-in {
                opacity: 1 !important;
                transform: translateY(0) !important;
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>
<?php require_once APPROOT . '/views/includes/footer.php'; ?>