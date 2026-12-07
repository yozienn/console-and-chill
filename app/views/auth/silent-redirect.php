<?php
// silent-redirect.php - Place this in your app/views/auth folder

// Suppress all errors and warnings
error_reporting(0);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include Facebook auth
require_once __DIR__ . '/../../config/facebook-auth.php';

// Get Facebook login URL
$facebookLoginUrl = getFacebookLoginUrl();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting to Facebook...</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f0f2f5;
        }
        .loader {
            border: 5px solid #f3f3f3;
            border-radius: 50%;
            border-top: 5px solid #3b5998;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin-bottom: 20px;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .container {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="loader"></div>
        <p>Redirecting to Facebook for authentication...</p>
        <script>
            // Redirect after a short delay to ensure no output has been sent
            setTimeout(function() {
                window.location.href = "<?php echo $facebookLoginUrl; ?>";
            }, 1000);
        </script>
    </div>
</body>
</html>