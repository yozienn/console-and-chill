<?php
// buffer.php - Place this in your config folder

// Function to suppress deprecation warnings and buffer output
function startOutputBuffering() {
    // Suppress deprecation warnings
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_WARNING);
    
    // Start output buffering
    ob_start();
}

// Function to end output buffering and clear any output
function endOutputBuffering() {
    // Clean the output buffer and turn off output buffering
    ob_end_clean();
}