<?php
// Define routes
$routes = [
    // Auth routes
    'GET|/forgot-password' => 'PasswordController@forgotPassword',
    'POST|/forgot-password' => 'PasswordController@forgotPassword',
    'GET|/reset-password' => 'PasswordController@resetPassword',
    'POST|/reset-password' => 'PasswordController@resetPassword',
    
    // Booking routes
    'GET|/bookings/create' => 'BookingController@processBooking',
    'POST|/bookings/create' => 'BookingController@processBooking',
    'GET|/bookings/([0-9]+)/cancel' => 'BookingController@cancelBooking',
    'POST|/bookings/([0-9]+)/cancel' => 'BookingController@cancelBooking',
    
    // Contact routes
    'GET|/contact' => 'ContactController@index',
    'POST|/contact/submit' => 'ContactController@submit',
    'GET|/contact/thank-you' => 'ContactController@thankYou',
    
    // Admin routes
    'GET|/admin/send-review-requests' => 'BookingController@sendReviewRequests',
];

return $routes;