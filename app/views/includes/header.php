<?php

require_once __DIR__ . '/../../core/Database.php';

// Define APPROOT constant if not already defined
if (!defined('APPROOT')) {
    define('APPROOT', dirname(dirname(dirname(__FILE__))));
}

// Start the session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
$isLoggedIn = isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true;

// Get user initials if logged in
$userInitials = "";
if ($isLoggedIn) {
    $firstName = isset($_SESSION["first_name"]) ? $_SESSION["first_name"] : "";
    $lastName = isset($_SESSION["last_name"]) ? $_SESSION["last_name"] : "";
    
    if (!empty($firstName)) {
        $userInitials .= strtoupper(substr($firstName, 0, 1));
    }
    
    if (!empty($lastName)) {
        $userInitials .= strtoupper(substr($lastName, 0, 1));
    }
}

// Add error checking for config file
$config = require_once APPROOT . '/config/config.php';
if (!is_array($config)) {
    // Set a default base URL if config fails
    $baseUrl = '/CAC';
} else {
    $baseUrl = $config['base_url'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Console and Chill - Your Perfect Stay</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!--favicon-->
    <link rel="icon" type="image/svg"  href="<?php echo $baseUrl; ?>/images/browser-icon.svg">

  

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
        /* Base Styles */
        body {
            font-family: 'Montserrat', sans-serif;
            font-weight: 300;
            font-size: 15px;
            line-height: 1.7;
            color: #333;
            background-color: #f0f0f0;
            background-position: center;
            background-repeat: repeat;
            background-size: 4%;
            overflow-x: hidden;
            -webkit-transition: all 300ms linear;
            transition: all 300ms linear;
            margin: 0;
            padding: 0;
        }

        a {
            cursor: pointer;
            text-decoration: none;
        }

        a:hover {
            text-decoration: none;
        }

        /* Header Styles */
        .cd-header {
            position: fixed;
            width: 100%;
            top: 0;
            left: 0;
            z-index: 100;
            padding: 12px 0;
            transition: all 0.3s ease;
        }

        .header-wrapper {
            position: relative;
            width: calc(100% - 40px);
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        @media screen and (min-width: 1024px) {
            .header-wrapper {
                width: calc(100% - 100px);
                max-width: 1400px;
            }
        }

        /* Logo Styles */
        .logo-wrap {
            display: flex;
            align-items: center;
        }

        .logo-wrap a {
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .logo-wrap a:hover {
            opacity: 0.9;
        }

        .logo-img {
            height: 40px;
            transition: all 0.3s ease;
        }

        @media screen and (min-width: 768px) {
            .logo-img {
                height: 60px;
            }
        }

        /* Desktop Navigation */
        .desktop-nav {
            display: none;
        }

        @media screen and (min-width: 1024px) {
            .desktop-nav {
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .desktop-nav ul {
                display: flex;
                gap: 30px;
                margin: 0;
                padding: 0;
                list-style: none;
            }

            .desktop-nav li a {
                font-family: 'Poppins', sans-serif;
                font-weight: 600;
                font-size: 14px;
                color: #341f0e;
                text-transform: uppercase;
                letter-spacing: 1px;
                position: relative;
                padding: 5px 0;
                transition: all 0.3s ease;
            }

            .desktop-nav li a:after {
                content: '';
                position: absolute;
                bottom: 0;
                left: 0;
                width: 0;
                height: 2px;
                background-color: #341f0e;
                transition: width 0.3s ease;
            }

            .desktop-nav li a:hover:after {
                width: 100%;
            }

            .desktop-nav li.active a:after {
                width: 100%;
            }

            .desktop-nav li a:hover {
                color: #341f0e;
            }

            .desktop-nav li a:hover:after,
            .desktop-nav li.active a:after {
                width: 100%;
            }

            .desktop-nav li.active a {
                color: #341f0e;
            }
        }

        /* Desktop Auth Buttons */
        .desktop-auth {
            display: none;
        }

        @media screen and (min-width: 1024px) {
            .desktop-auth {
                display: flex;
                gap: 15px;
            }

            .desktop-auth a {
                font-family: 'Poppins', sans-serif;
                font-weight: 600;
                font-size: 14px;
                padding: 8px 20px;
                border-radius: 30px;
                transition: all 0.3s ease;
                letter-spacing: 1px;
            }

            .desktop-login {
                color: #341f0e;
                border: 1px solid #341f0e;
            }

            .desktop-login:hover {
                background-color: rgba(52, 31, 14, 0.1);
                transform: translateY(-2px);
            }

            .desktop-register {
                color: #fff;
                background-color: #341f0e;
                border: 1px solid #341f0e;
            }

            .desktop-register:hover {
                background-color: #4a2c14;
                transform: translateY(-2px);
            }
        }

        /* Mobile Menu Button */
        .nav-but-wrap {
            display: flex;
            align-items: center;
        }

        @media screen and (min-width: 1024px) {
            .nav-but-wrap {
                display: none;
            }
        }

        .menu-icon {
            height: 30px;
            width: 30px;
            position: relative;
            cursor: pointer;
            display: block;
        }

        .menu-icon__line {
            height: 2px;
            width: 30px;
            display: block;
            background-color: #341f0e;
            margin-bottom: 7px;
            cursor: pointer;
            -webkit-transition: background-color .5s ease, -webkit-transform .2s ease;
            transition: background-color .5s ease, -webkit-transform .2s ease;
            transition: transform .2s ease, background-color .5s ease;
            transition: transform .2s ease, background-color .5s ease, -webkit-transform .2s ease;
        }

        .menu-icon__line-left {
            width: 16.5px;
            -webkit-transition: all 200ms linear;
            transition: all 200ms linear;
        }

        .menu-icon__line-right {
            width: 16.5px;
            float: right;
            -webkit-transition: all 200ms linear;
            -moz-transition: all 200ms linear;
            -o-transition: all 200ms linear;
            -ms-transition: all 200ms linear;
            transition: all 200ms linear;
        }

        .menu-icon:hover .menu-icon__line-left,
        .menu-icon:hover .menu-icon__line-right {
            width: 30px;
        }

        /* Mobile Navigation */
        .nav {
            position: fixed;
            z-index: 98;
        }

        .nav:before, .nav:after {
            content: "";
            position: fixed;
            top: 0;
            right: 0; /* Change from left: 0 to right: 0 */
            width: 0;
            height: 0;
            background-color: rgba(52, 31, 14, 0.6);
            z-index: -1;
            transition: width cubic-bezier(0.77, 0, 0.175, 1) 0.6s, height cubic-bezier(0.77, 0, 0.175, 1) 0.6s;
        }

        .nav:after {
            background-color:#f1f1f1;
            
            background-position: bottom center;
            background-repeat: no-repeat;
            background-size: 300%;
            -webkit-transition-delay: 0s;
            transition-delay: 0s;
            box-shadow: 6px 7px 28px 0 rgba(16, 16, 16, 0.3);
        }

        .nav:before {
            -webkit-transition-delay: .2s;
            transition-delay: .2s;
        }

        .nav__content {
            position: fixed;
            visibility: hidden;
            top: 90px;
            width: 100%;
            text-align: center;
            z-index: 2;
        }

        .nav__list {
            position: relative;
            padding: 0;
            margin: 0;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .nav__list-item {
            position: relative;
            display: block;
            -webkit-transition-delay: 0.8s;
            transition-delay: 0.8s;
            opacity: 0;
            text-align: center;
            color: #fff;
            overflow: hidden;
            font-family: 'Poppins', sans-serif;
            font-size: 22px;
            line-height: 1.2;
            letter-spacing: 2px;
            -webkit-transform: translate(30px, 0); /* Change from (0, 30px) to (30px, 0) */
            transform: translate(30px, 0); /* Change from (0, 30px) to (30px, 0) */
            -webkit-transition: opacity .2s ease, -webkit-transform .3s ease;
            transition: opacity .2s ease, -webkit-transform .2s ease;
            transition: opacity .2s ease, transform .2s ease;
            transition: opacity .2s ease, transform .2s ease, -webkit-transform .2s ease;
            margin-top: 7px;
            margin-bottom: 7px;
            width: 100%;
        }

        .nav__list-item a {
            position: relative;
            text-decoration: none;
            color: #341f0e;
            overflow: hidden;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            z-index: 2;
            padding-top: 5px;
            padding-bottom: 5px;
            display: inline-block;
            -webkit-transition: all 200ms linear;
            transition: all 200ms linear;
        }

        .nav__list-item a:after {
            position: absolute;
            content: '';
            top: 50%;
            right: -20px; /* Change from left: -20px to right: -20px */
            width: 5px;
            height: 0;
            opacity: 0;
            background-color: #8167a9;
            z-index: 1;
            -webkit-transition: all 200ms linear;
            transition: all 200ms linear;
        }

        .nav__list-item a:hover:after {
            height: 100%;
            opacity: 1;
            top: 0;
        }

        .nav__list-item a:hover {
            color: #341f0e;
        }

        .nav__list-item.active-nav a {
            color: #341f0e;
        }

        .nav__list-item.active-nav a:after {
            height: 100%;
            opacity: 1;
            top: 0;
        }

        body.nav-active .nav__content {
            visibility: visible;
        }

        body.nav-active .menu-icon__line {
            background-color: #341f0e;
            -webkit-transform: translate(0px, 0px) rotate(-45deg);
            transform: translate(0px, 0px) rotate(-45deg);
        }

        body.nav-active .menu-icon__line-left {
            width: 15px;
            -webkit-transform: translate(2px, 4px) rotate(45deg);
            transform: translate(2px, 4px) rotate(45deg);
        }

        body.nav-active .menu-icon__line-right {
            width: 15px;
            float: right;
            -webkit-transform: translate(-3px, -3.5px) rotate(45deg);
            transform: translate(-3px, -3.5px) rotate(45deg);
        }

        body.nav-active .menu-icon:hover .menu-icon__line-left,
        body.nav-active .menu-icon:hover .menu-icon__line-right {
            width: 15px;
        }

        body.nav-active .nav {
            visibility: visible;
        }

        body.nav-active .nav:before, body.nav-active .nav:after {
            width: 100%;
            height: 100vh;
        }

        body.nav-active .nav:after {
            -webkit-transition-delay: .1s;
            transition-delay: .1s;
        }

        body.nav-active .nav:before {
            -webkit-transition-delay: 0s;
            transition-delay: 0s;
        }

        body.nav-active .nav__list-item {
            opacity: 1;
            -webkit-transform: translateX(0%);
            transform: translateX(0%);
            -webkit-transition: opacity .3s ease, color .3s ease, -webkit-transform .3s ease;
            transition: opacity .3s ease, color .3s ease, -webkit-transform .3s ease;
            transition: opacity .3s ease, transform .3s ease, color .3s ease;
            transition: opacity .3s ease, transform .3s ease, color .3s ease, -webkit-transform .3s ease;
        }

        body.nav-active .nav__list-item:nth-child(0) {
            -webkit-transition-delay: 0.7s;
            transition-delay: 0.7s;
        }

        body.nav-active .nav__list-item:nth-child(1) {
            -webkit-transition-delay: 0.8s;
            transition-delay: 0.8s;
        }

        body.nav-active .nav__list-item:nth-child(2) {
            -webkit-transition-delay: 0.9s;
            transition-delay: 0.9s;
        }

        body.nav-active .nav__list-item:nth-child(3) {
            -webkit-transition-delay: 1s;
            transition-delay: 1s;
        }

        body.nav-active .nav__list-item:nth-child(4) {
            -webkit-transition-delay: 1.1s;
            transition-delay: 1.1s;
        }

        body.nav-active .nav__list-item:nth-child(5) {
            -webkit-transition-delay: 1.2s;
            transition-delay: 1.2s;
        }

        /* Mobile Auth buttons */
        .auth-buttons-mobile {
            position: relative;
            display: block;
            opacity: 0;
            text-align: center;
            overflow: hidden;
            font-family: 'Poppins', sans-serif;
            -webkit-transform: translate(30px, 0);
            transform: translate(30px, 0);
            -webkit-transition: opacity .2s ease, -webkit-transform .2s ease;
            transition: opacity .2s ease, -webkit-transform .2s ease;
            transition: opacity .2s ease, transform .2s ease;
            transition: opacity .2s ease, transform .3s ease, color .3s ease, -webkit-transform .2s ease;
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 30px;
            width: 80%;
            max-width: 300px;
        }

        body.nav-active .auth-buttons-mobile {
            opacity: 1;
            -webkit-transform: translateX(0%);
            transform: translateX(0%);
            -webkit-transition: opacity .3s ease, -webkit-transform .3s ease;
            transition: opacity .3s ease, -webkit-transform .3s ease;
            transition: opacity .3s ease, transform .3s ease;
            transition: opacity .3s ease, transform .3s ease, color .3s ease, -webkit-transform .3s ease;
            -webkit-transition-delay: 1.3s;
            transition-delay: 1.3s;
        }

        .auth-buttons-mobile a {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 14px;
            padding: 12px 20px;
            border-radius: 30px;
            transition: all 0.3s ease;
            text-align: center;
            letter-spacing: 1px;
            border: 2px solid #341f0e;
        }

        .login-btn {
            color: #341f0e;
            background-color: transparent;
        }

        .login-btn:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .signup-btn {
            color: #fff;
            background-color: #341f0e;
        }

        .signup-btn:hover {
            background-color: #4a2c14;
            transform: translateY(-2px);
        }

        /* Social icons */
        .social-icons {
            position: relative;
            display: block;
            opacity: 0;
            text-align: center;
            overflow: hidden;
            -webkit-transform: translate(30px, 0);
            transform: translate(30px, 0);
            -webkit-transition: opacity .2s ease, -webkit-transform .2s ease;
            transition: opacity .2s ease, -webkit-transform .2s ease;
            transition: opacity .2s ease, transform .2s ease;
            transition: opacity .2s ease, transform .3s ease, color .3s ease, -webkit-transform .2s ease;
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
        }

        body.nav-active .social-icons {
            opacity: 1;
            -webkit-transform: translateX(0%);
            transform: translateX(0%);
            -webkit-transition: opacity .3s ease, -webkit-transform .3s ease;
            transition: opacity .3s ease, -webkit-transform .3s ease;
            transition: opacity .3s ease, transform .3s ease;
            transition: opacity .3s ease, transform .3s ease, color .3s ease, -webkit-transform .3s ease;
            -webkit-transition-delay: 1.4s;
            transition-delay: 1.4s;
        }

        .social-icons a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #4a2c14;
            color: #fff;
            transition: all 0.3s ease;
        }

        .social-icons a:hover {
            background-color: #341f0e;
            transform: translateY(-3px);
        }

        /* Animation for menu items */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translate3d(40px, 0, 0); /* Change from (0, 40px, 0) to (40px, 0, 0) */
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        body.nav-active .nav__list-item {
            animation: fadeInUp 0.5s forwards;
            animation-delay: calc(0.2s * var(--item-index));
        }

        /* New Login Button Styles */
        .login-button {
            display: none; /* Hide on mobile by default */
            align-items: center;
            border-radius: 30px;
            padding: 5px 5px 5px 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        /* Show login button on desktop */
        @media screen and (min-width: 1024px) {
            .login-button {
                display: flex;
            }
        }

        .login-button .user-icon {
            width: 40px;
            height: 40px;
            background-color: #6a5d51;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .login-button .user-icon:hover {
            transform: scale(1.1);
            background-color: #341f0e;
        }

        .login-button .user-icon svg {
            width: 20px;
            height: 20px;
            color: rgb(255, 255, 255);
        }
        
        /* User initials in circle */
        .user-initials {
            width: 40px;
            height: 40px;
            background-color: #6a5d51;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .user-initials:hover {
            transform: scale(1.1);
            background-color: #341f0e;
        }

        /* Mobile login icon */
        .mobile-login-icon {
            display: flex;
            margin-right: 10px;
        }

        @media screen and (min-width: 1024px) {
            .mobile-login-icon {
                display: none;
            }
        }

        .mobile-login-icon .user-icon {
            width: 40px;
            height: 40px;
            background-color: #6a5d51;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .mobile-login-icon .user-icon svg {
            width: 20px;
            height: 20px;
            color: rgb(255, 255, 255);
        }
        
        .mobile-login-icon .user-initials {
            width: 40px;
            height: 40px;
            background-color: #6a5d51;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 16px;
        }

        /* Dropdown Menu */
        .login-dropdown {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 240px;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 2px 16px rgba(0, 0, 0, 0.12);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px) scale(0.95);
            transform-origin: top right;
            transition: all 0.2s ease;
            z-index: 1000;
        }

        .login-dropdown.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
        }

        .login-dropdown-section {
            padding: 8px 0;
            border-bottom: 1px solid #ebebeb;
        }

        .login-dropdown-section:last-child {
            border-bottom: none;
        }

        .login-dropdown-item {
            padding: 12px 16px;
            display: block;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            color: #222222;
            text-decoration: none;
            transition: background-color 0.2s ease;
        }

        .login-dropdown-item:hover {
            background-color: #f7f7f7;
        }

        /* Hide login icon in mobile menu when menu is open */
        body.nav-active .mobile-login-icon {
            display: none;
        }
    </style>
</head>
<body>
    <header class="cd-header" style="background-color: #f1f1f1;">
        <div class="header-wrapper">
           <!-- Logo (Left) -->
<div class="logo-wrap">
    <a href="index.php">
        <img src="<?php echo $baseUrl; ?>/images/main-logo.svg" alt="Console and Chill Logo" class="logo-img">
    </a>
</div>
            
            <!-- Desktop Navigation (Center) -->
            <nav class="desktop-nav">
            <ul>
        <li><a href="<?php echo $baseUrl; ?>/public/index.php">HOME</a></li>
        <li><a href="<?php echo $baseUrl; ?>/app/views/pages/about.php">ABOUT</a></li>
        <li><a href="<?php echo $baseUrl; ?>/app/views/branches/branch-page.php">ROOMS</a></li>
        <li><a href="<?php echo $baseUrl; ?>/app/views/pages/services.php">SERVICES</a></li>
        <li><a href="<?php echo $baseUrl; ?>/app/views/pages/contact.php">CONTACT</a></li>
    </ul>
            </nav>
            
            <!-- Desktop Login Button with Dropdown (Right) -->
            <div class="login-button" id="loginButton">
                <?php if ($isLoggedIn): ?>
                    <!-- Show user initials when logged in -->
                    <div class="user-initials">
                        <?php echo $userInitials; ?>
                    </div>
                <?php else: ?>
                    <!-- Show default user icon when not logged in -->
                    <div class="user-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                <?php endif; ?>
                
                <!-- Dropdown Menu (only for desktop) -->
                <div class="login-dropdown" id="loginDropdown">
                    <?php if ($isLoggedIn): ?>
                        <!-- Show account options when logged in -->
                        <div class="login-dropdown-section">
                            <a href="<?php echo $baseUrl; ?>/app/views/user/profile.php" class="login-dropdown-item">My Account</a>
                            <?php if (isset($_SESSION["role"]) && $_SESSION["role"] === "admin"): ?>
                                <a href="<?php echo $baseUrl; ?>/app/views/admin/dashboard.php" class="login-dropdown-item">Admin Dashboard</a>
                            <?php endif; ?>
                        </div>
                        <div class="login-dropdown-section">
                            <a href="<?php echo $baseUrl; ?>/app/views/user/logout.php" class="login-dropdown-item">Log out</a>
                        </div>
                    <?php else: ?>
                        <!-- Show login/register options when not logged in -->
                        <div class="login-dropdown-section">
                            <a href="<?php echo $baseUrl; ?>/app/views/auth/login.php" class="login-dropdown-item">Log in</a>
                            <a href="<?php echo $baseUrl; ?>/app/views/auth/register.php" class="login-dropdown-item">Sign up</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Mobile Menu Button and Login Icon (Only visible on mobile) -->
            <div class="nav-but-wrap">
                <!-- Mobile Login Icon (just visual, not clickable) -->
                <div class="mobile-login-icon">
                    <?php if ($isLoggedIn): ?>
                        <!-- Show user initials when logged in -->
                        <div class="user-initials">
                            <?php echo $userInitials; ?>
                        </div>
                    <?php else: ?>
                        <!-- Show default user icon when not logged in -->
                        <div class="user-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="menu-icon">
                    <span class="menu-icon__line menu-icon__line-left"></span>
                    <span class="menu-icon__line"></span>
                    <span class="menu-icon__line menu-icon__line-right"></span>
                </div>					
            </div>
        </div>				
    </header>

    <!-- Mobile Navigation Menu -->
    <div class="nav">
        <div class="nav__content">
            <ul class="nav__list">
            <li><a href="<?php echo $baseUrl; ?>/public/index.php">HOME</a></li>
        <li><a href="<?php echo $baseUrl; ?>/app/views/pages/about.php">ABOUT</a></li>
        <li><a href="<?php echo $baseUrl; ?>/app/views/rooms/rooms.php">ROOMS</a></li>
        <li><a href="<?php echo $baseUrl; ?>/app/views/pages/services.php">SERVICES</a></li>
        <li><a href="<?php echo $baseUrl; ?>/app/views/pages/contact.php">CONTACT</a></li>
                
                <div class="auth-buttons-mobile">
                    <?php if ($isLoggedIn): ?>
                        <!-- Show account and logout options when logged in -->
                        <a href="<?php echo $baseUrl; ?>/app/views/user/profile.php" class="login-btn">My Account</a>
                        <?php if (isset($_SESSION["role"]) && $_SESSION["role"] === "admin"): ?>
                            <a href="<?php echo $baseUrl; ?>/app/views/admin/dashboard.php" class="login-btn">Admin Dashboard</a>
                        <?php endif; ?>
                        <a href="<?php echo $baseUrl; ?>/app/views/user/logout.php" class="signup-btn">Log Out</a>
                    <?php else: ?>
                        <!-- Show login/register options when not logged in -->
                        <a href="<?php echo $baseUrl; ?>/app/views/auth/login.php" class="login-btn">Log In</a>
                        <a href="<?php echo $baseUrl; ?>/app/views/auth/register.php" class="signup-btn">Register</a>
                    <?php endif; ?>
                </div>
                
                <div class="social-icons">
                    <a href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
                    </a>
                    <a href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                    </a>
                    <a href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path></svg>
                    </a>
                </div>
            </ul>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mobile Navigation
            const body = document.querySelector('body');
            const menu = document.querySelector('.menu-icon');
            
            menu.addEventListener('click', function() {
                if (body.classList.contains('nav-active')) {
                    body.classList.remove('nav-active');
                } else {
                    body.classList.add('nav-active');
                }
            });
            
            // Get current page filename from path
            const currentPath = window.location.pathname;
            const currentPage = currentPath.split('/').pop();
            
            // Desktop nav
            const desktopNavItems = document.querySelectorAll('.desktop-nav li');
            let desktopActiveSet = false;

            desktopNavItems.forEach(item => {
                const link = item.querySelector('a');
                if (link) {
                    const linkHref = link.getAttribute('href');
                    const linkPage = linkHref.split('/').pop();
                    
                    // Check if current page matches the link's page
                    if (currentPage === linkPage || 
                        (linkPage === 'index.php' && (currentPage === '' || currentPage === '/'))) {
                        item.classList.add('active');
                        desktopActiveSet = true;
                    } else {
                        item.classList.remove('active');
                    }
                    
                    // Add click event to set active class when clicked
                    link.addEventListener('click', function() {
                        desktopNavItems.forEach(navItem => {
                            navItem.classList.remove('active');
                        });
                        item.classList.add('active');
                    });
                }
            });

            // If no active item is found, set home as active for desktop
            if (!desktopActiveSet && desktopNavItems.length > 0) {
                // Only set home as active if we're actually on the home page
                if (currentPage === '' || currentPage === '/' || currentPage === 'index.php') {
                    desktopNavItems[0].classList.add('active');
                }
            }

            // Similar update for mobile navigation
            const mobileNavItems = document.querySelectorAll('.nav__list-item');
            let mobileActiveSet = false;

            mobileNavItems.forEach(item => {
                const link = item.querySelector('a');
                if (link) {
                    const linkHref = link.getAttribute('href');
                    const linkPage = linkHref.split('/').pop();
                    
                    // Check if current page matches the link's page
                    if (currentPage === linkPage || 
                        (linkPage === 'index.php' && (currentPage === '' || currentPage === '/'))) {
                        item.classList.add('active-nav');
                        mobileActiveSet = true;
                    } else {
                        item.classList.remove('active-nav');
                    }
                    
                    // Add click event to set active class when clicked
                    link.addEventListener('click', function() {
                        mobileNavItems.forEach(navItem => {
                            navItem.classList.remove('active-nav');
                        });
                        item.classList.add('active-nav');
                    });
                }
            });

            // If no active item is found, set home as active for mobile
            if (!mobileActiveSet && mobileNavItems.length > 0) {
                // Only set home as active if we're actually on the home page
                if (currentPage === '' || currentPage === '/' || currentPage === 'index.php') {
                    mobileNavItems[0].classList.add('active-nav');
                }
            }

            // Login Dropdown Functionality (only for desktop)
            const loginButton = document.getElementById('loginButton');
            const loginDropdown = document.getElementById('loginDropdown');

            if (loginButton && loginDropdown) {
                loginButton.addEventListener('click', function(e) {
                    e.stopPropagation();
                    loginDropdown.classList.toggle('active');
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!loginButton.contains(e.target)) {
                        loginDropdown.classList.remove('active');
                    }
                });
            }
            
            // Debug - log current page to console
            console.log('Current path:', currentPath);
            console.log('Current page:', currentPage);
        });
    </script>
</body>
</html>