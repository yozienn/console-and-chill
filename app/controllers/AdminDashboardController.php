<?php
class AdminDashboardController {
    private $db;
    private $dashboardModel;
    private $bookingModel;
    private $roomModel;
    private $userModel;
    private $paymentModel;
    private $branchModel;
    private $baseUrl;

    public function __construct($db) {
        // Check if user is logged in and is an admin
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Uncomment this when you're ready to enforce login
        /*
        if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
            header('Location: /CAC/app/views/auth/login.php');
            exit;
        }
        */

        // Set database connection
        $this->db = $db;
        
        // Set base URL
        $this->baseUrl = '/CAC';
        
        // Load required models
        require_once __DIR__ . '/../models/Dashboard.php';
        require_once __DIR__ . '/../models/Booking.php';
        require_once __DIR__ . '/../models/Room.php';
        require_once __DIR__ . '/../models/User.php';
        require_once __DIR__ . '/../models/Payment.php';
        require_once __DIR__ . '/../models/Branch.php';
        
        // Initialize models
        $this->dashboardModel = new Dashboard($db);
        $this->bookingModel = new Booking($db);
        $this->roomModel = new Room($db);
        $this->userModel = new User($db);
        $this->paymentModel = new Payment($db);
        $this->branchModel = new Branch($db);
    }

    public function index() {
        try {
            // Get dashboard statistics
            $totalBookings = $this->dashboardModel->getTotalBookings();
            $totalRevenue = $this->dashboardModel->getTotalRevenue();
            $totalUsers = $this->dashboardModel->getTotalUsers();
            $pendingBookings = $this->dashboardModel->getBookingsByStatus('pending');
            
            // Get monthly revenue data for chart
            $monthlyRevenue = $this->dashboardModel->getMonthlyRevenue();
            
            // Get room popularity data
            $roomPopularity = $this->dashboardModel->getRoomPopularity();
            
            // Get branch performance data
            $branchPerformance = $this->dashboardModel->getBranchPerformance();
            
            // Get payment method distribution
            $paymentMethods = $this->dashboardModel->getPaymentMethodDistribution();
            
            // Get recent bookings
            $recentBookings = $this->bookingModel->getRecentBookings(10);
            
            // Get booking status distribution
            $bookingStatus = $this->dashboardModel->getBookingStatusDistribution();
            
            // Get daily bookings for the last 30 days
            $dailyBookings = $this->dashboardModel->getDailyBookings(30);
            
            // Get occupancy rate by branch
            $occupancyRate = $this->dashboardModel->getOccupancyRateByBranch();

            // Set variables for view
            $baseUrl = $this->baseUrl;
            
            // Debug data
            echo "<!-- Debug Info: Total Bookings: $totalBookings, Total Revenue: $totalRevenue, Total Users: $totalUsers -->";
            
            // Load view with data
            include_once __DIR__ . '/../views/admin/dashboard.php';
        } catch (Exception $e) {
            // Log error
            error_log('Dashboard Error: ' . $e->getMessage());
            
            // Display error message
            echo '<div style="color: red; padding: 20px; background-color: #ffeeee; border: 1px solid #ffaaaa; margin: 20px;">
                <h3>Error Loading Dashboard</h3>
                <p>' . $e->getMessage() . '</p>
                <p>Check your error logs for more details.</p>
            </div>';
        }
    }

    // Other methods remain the same...
    public function bookingAnalytics() {
        try {
            // Get date range from request or use default (last 30 days)
            $startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-30 days'));
            $endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
            
            // Validate date range
            if (strtotime($startDate) > strtotime($endDate)) {
                // Invalid date range, swap dates
                $temp = $startDate;
                $startDate = $endDate;
                $endDate = $temp;
            }
            
            // Get booking trends for the selected date range
            $bookingTrends = $this->dashboardModel->getBookingTrends($startDate, $endDate);
            
            // Get bookings by room for the selected date range
            $bookingsByRoom = $this->dashboardModel->getBookingsByRoom($startDate, $endDate);
            
            // Get bookings by branch for the selected date range
            $bookingsByBranch = $this->dashboardModel->getBookingsByBranch($startDate, $endDate);
            
            // Get booking status distribution
            $bookingStatus = $this->dashboardModel->getBookingStatusDistribution();
            
            // Get daily bookings for the selected date range
            $dailyBookings = $this->dashboardModel->getDailyBookings(30);
            
            // Get occupancy rate by branch
            $occupancyRate = $this->dashboardModel->getOccupancyRateByBranch();
            
            // Set variables for view
            $baseUrl = $this->baseUrl;
            
            // Load view with data
            include_once __DIR__ . '/../views/admin/booking-analytics.php';
        } catch (Exception $e) {
            // Log error
            error_log('Booking Analytics Error: ' . $e->getMessage());
            
            // Display error message
            echo '<div style="color: red; padding: 20px; background-color: #ffeeee; border: 1px solid #ffaaaa; margin: 20px;">
                <h3>Error Loading Booking Analytics</h3>
                <p>' . $e->getMessage() . '</p>
                <p>Check your error logs for more details.</p>
            </div>';
        }
    }

    public function revenueAnalytics() {
        try {
            // Get date range from request or use default (last 30 days)
            $startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-30 days'));
            $endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
            
            // Validate date range
            if (strtotime($startDate) > strtotime($endDate)) {
                // Invalid date range, swap dates
                $temp = $startDate;
                $startDate = $endDate;
                $endDate = $temp;
            }
            
            // Get revenue by month for the selected date range
            $revenueByMonth = $this->dashboardModel->getRevenueByMonth($startDate, $endDate);
            
            // Get revenue by room for the selected date range
            $revenueByRoom = $this->dashboardModel->getRevenueByRoom($startDate, $endDate);
            
            // Get revenue by branch for the selected date range
            $revenueByBranch = $this->dashboardModel->getRevenueByBranch($startDate, $endDate);
            
            // Get revenue by payment method for the selected date range
            $revenueByPaymentMethod = $this->dashboardModel->getRevenueByPaymentMethod($startDate, $endDate);
            
            // Get total revenue for the selected date range
            $totalRevenue = 0;
            foreach ($revenueByMonth as $month) {
                $totalRevenue += $month['revenue'];
            }
            
            // Set variables for view
            $baseUrl = $this->baseUrl;
            
            // Load view with data
            include_once __DIR__ . '/../views/admin/revenue-analytics.php';
        } catch (Exception $e) {
            // Log error
            error_log('Revenue Analytics Error: ' . $e->getMessage());
            
            // Display error message
            echo '<div style="color: red; padding: 20px; background-color: #ffeeee; border: 1px solid #ffaaaa; margin: 20px;">
                <h3>Error Loading Revenue Analytics</h3>
                <p>' . $e->getMessage() . '</p>
                <p>Check your error logs for more details.</p>
            </div>';
        }
    }

    public function customerAnalytics() {
        try {
            // Get date range from request or use default (last 30 days)
            $startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-30 days'));
            $endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
            
            // Validate date range
            if (strtotime($startDate) > strtotime($endDate)) {
                // Invalid date range, swap dates
                $temp = $startDate;
                $startDate = $endDate;
                $endDate = $temp;
            }
            
            // Get new customers by month
            $newCustomers = $this->dashboardModel->getNewCustomersByMonth();
            
            // Get top customers by revenue
            $topCustomers = $this->dashboardModel->getTopCustomersByRevenue();
            
            // Get customer retention rate
            $customerRetention = $this->dashboardModel->getCustomerRetentionRate();
            
            // Get total number of customers
            $totalCustomers = $this->dashboardModel->getTotalUsers();
            
            // Set variables for view
            $baseUrl = $this->baseUrl;
            
            // Load view with data
            include_once __DIR__ . '/../views/admin/customer-analytics.php';
        } catch (Exception $e) {
            // Log error
            error_log('Customer Analytics Error: ' . $e->getMessage());
            
            // Display error message
            echo '<div style="color: red; padding: 20px; background-color: #ffeeee; border: 1px solid #ffaaaa; margin: 20px;">
                <h3>Error Loading Customer Analytics</h3>
                <p>' . $e->getMessage() . '</p>
                <p>Check your error logs for more details.</p>
            </div>';
        }
    }

    public function exportData() {
        try {
            // Get data type from request
            $dataType = isset($_GET['type']) ? $_GET['type'] : 'bookings';
            
            // Get date range from request or use default (last 30 days)
            $startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-30 days'));
            $endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
            
            // Validate date range
            if (strtotime($startDate) > strtotime($endDate)) {
                // Invalid date range, swap dates
                $temp = $startDate;
                $startDate = $endDate;
                $endDate = $temp;
            }
            
            // Get data based on type
            $data = [];
            $filename = 'export_' . date('Y-m-d') . '.csv';
            
            switch ($dataType) {
                case 'bookings':
                    // Get booking data
                    $data = $this->bookingModel->getBookingsForExport($startDate, $endDate);
                    $filename = 'bookings_' . date('Y-m-d') . '.csv';
                    break;
                    
                case 'revenue':
                    // Get revenue data
                    $data = $this->dashboardModel->getRevenueByMonth($startDate, $endDate);
                    $filename = 'revenue_' . date('Y-m-d') . '.csv';
                    break;
                    
                case 'customers':
                    // Get customer data
                    $data = $this->dashboardModel->getTopCustomersByRevenue();
                    $filename = 'customers_' . date('Y-m-d') . '.csv';
                    break;
                    
                default:
                    // Invalid data type
                    header('Location: ' . $this->baseUrl . '/admin/dashboard');
                    exit;
            }
            
            // Generate CSV file
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            
            $output = fopen('php://output', 'w');
            
            // Add CSV headers based on data type
            switch ($dataType) {
                case 'bookings':
                    fputcsv($output, ['ID', 'Customer', 'Room', 'Branch', 'Check-in', 'Check-out', 'Status', 'Total Price']);
                    break;
                    
                case 'revenue':
                    fputcsv($output, ['Month', 'Revenue']);
                    break;
                    
                case 'customers':
                    fputcsv($output, ['ID', 'Name', 'Email', 'Booking Count', 'Total Spent']);
                    break;
            }
            
            // Add data rows
            foreach ($data as $row) {
                fputcsv($output, $row);
            }
            
            fclose($output);
            exit;
        } catch (Exception $e) {
            // Log error
            error_log('Export Data Error: ' . $e->getMessage());
            
            // Display error message
            echo '<div style="color: red; padding: 20px; background-color: #ffeeee; border: 1px solid #ffaaaa; margin: 20px;">
                <h3>Error Exporting Data</h3>
                <p>' . $e->getMessage() . '</p>
                <p>Check your error logs for more details.</p>
            </div>';
        }
    }

    public function settings() {
        try {
            // Get current settings
            $settings = [
                'site_name' => 'Console & Chill',
                'admin_email' => 'contact@example.com',
                'booking_notification' => true,
                'allow_guest_booking' => false,
                'maintenance_mode' => false,
                'currency' => 'PHP',
                'tax_rate' => 12,
                'booking_lead_time' => 24, // hours
                'max_booking_days' => 14,
            ];
            
            // Check if form is submitted
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Update settings
                $settings['site_name'] = $_POST['site_name'] ?? $settings['site_name'];
                $settings['admin_email'] = $_POST['admin_email'] ?? $settings['admin_email'];
                $settings['booking_notification'] = isset($_POST['booking_notification']);
                $settings['allow_guest_booking'] = isset($_POST['allow_guest_booking']);
                $settings['maintenance_mode'] = isset($_POST['maintenance_mode']);
                $settings['currency'] = $_POST['currency'] ?? $settings['currency'];
                $settings['tax_rate'] = floatval($_POST['tax_rate'] ?? $settings['tax_rate']);
                $settings['booking_lead_time'] = intval($_POST['booking_lead_time'] ?? $settings['booking_lead_time']);
                $settings['max_booking_days'] = intval($_POST['max_booking_days'] ?? $settings['max_booking_days']);
                
                // Save settings (in a real app, this would save to database)
                // $this->settingsModel->saveSettings($settings);
                
                // Set success message
                $_SESSION['success_message'] = 'Settings updated successfully.';
                
                // Redirect to settings page
                header('Location: ' . $this->baseUrl . '/admin/settings');
                exit;
            }
            
            // Set variables for view
            $baseUrl = $this->baseUrl;
            
            // Load view with data
            include_once __DIR__ . '/../views/admin/settings.php';
        } catch (Exception $e) {
            // Log error
            error_log('Settings Error: ' . $e->getMessage());
            
            // Display error message
            echo '<div style="color: red; padding: 20px; background-color: #ffeeee; border: 1px solid #ffaaaa; margin: 20px;">
                <h3>Error Loading Settings</h3>
                <p>' . $e->getMessage() . '</p>
                <p>Check your error logs for more details.</p>
            </div>';
        }
    }

    public function profile() {
        try {
            // Get current user
            $userId = $_SESSION['id'] ?? 1; // Default to ID 1 for testing
            $user = $this->userModel->getUserById($userId);
            
            // Check if form is submitted
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Update user profile
                $user['first_name'] = $_POST['first_name'] ?? $user['first_name'];
                $user['last_name'] = $_POST['last_name'] ?? $user['last_name'];
                $user['email'] = $_POST['email'] ?? $user['email'];
                
                // Check if password is being updated
                if (!empty($_POST['password']) && !empty($_POST['confirm_password'])) {
                    if ($_POST['password'] === $_POST['confirm_password']) {
                        $user['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
                    } else {
                        $_SESSION['error_message'] = 'Passwords do not match.';
                        header('Location: ' . $this->baseUrl . '/admin/profile');
                        exit;
                    }
                }
                
                // Save user profile (in a real app, this would save to database)
                // $this->userModel->updateUser($user);
                
                // Set success message
                $_SESSION['success_message'] = 'Profile updated successfully.';
                
                // Redirect to profile page
                header('Location: ' . $this->baseUrl . '/admin/profile');
                exit;
            }
            
            // Set variables for view
            $baseUrl = $this->baseUrl;
            
            // Load view with data
            include_once __DIR__ . '/../views/admin/profile.php';
        } catch (Exception $e) {
            // Log error
            error_log('Profile Error: ' . $e->getMessage());
            
            // Display error message
            echo '<div style="color: red; padding: 20px; background-color: #ffeeee; border: 1px solid #ffaaaa; margin: 20px;">
                <h3>Error Loading Profile</h3>
                <p>' . $e->getMessage() . '</p>
                <p>Check your error logs for more details.</p>
            </div>';
        }
    }
}