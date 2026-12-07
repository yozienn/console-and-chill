<?php
// Set the current page for sidebar highlighting
$currentPage = 'dashboard';
$pageTitle = 'Admin Dashboard';

// Include database and models
require_once __DIR__ . '/../../models/Database.php';
require_once __DIR__ . '/../../models/Booking.php';
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/Analytics.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Initialize objects
$booking = new Booking($db);
$user = new User($db);
$analytics = new Analytics($db);

// Set default date range (last 30 days)
$endDate = date('Y-m-d');
$startDate = date('Y-m-d', strtotime('-30 days'));

// Get dashboard data
// Total bookings
$recentBookings = $booking->getRecentBookings(5); // Get 5 most recent bookings
$totalBookings = count($booking->getRecentBookings(1000)); // Approximate total bookings

// Count bookings by status
$confirmedBookings = 0;
$pendingBookings = 0;
$cancelledBookings = 0;

foreach ($recentBookings as $bookingItem) {
    if (isset($bookingItem['status'])) {
        if ($bookingItem['status'] === 'confirmed') {
            $confirmedBookings++;
        } else if ($bookingItem['status'] === 'pending') {
            $pendingBookings++;
        } else if ($bookingItem['status'] === 'cancelled') {
            $cancelledBookings++;
        }
    }
}

// Get total users
$totalUsers = $user->getTotalUsers();

// Get revenue data
$monthlyRevenue = $analytics->getRevenueByMonth($startDate, $endDate);
$totalRevenue = 0;
foreach ($monthlyRevenue as $revenue) {
    $totalRevenue += $revenue['revenue'];
}

// Get booking status distribution
$bookingStatus = [
    ['status' => 'confirmed', 'count' => $confirmedBookings],
    ['status' => 'pending', 'count' => $pendingBookings],
    ['status' => 'cancelled', 'count' => $cancelledBookings]
];

// Get room popularity
$roomPopularity = $analytics->getBookingsByRoom($startDate, $endDate);

// Set base URL for links
$baseUrl = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$baseUrl .= "://" . $_SERVER['HTTP_HOST'];

// Include the header (which also includes the sidebar)
include_once __DIR__ . '../includes/header.php';
?>

<main class="flex-1">
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
            <!-- Overview header with date range -->
            <div class="flex justify-between items-center mb-6">
                <div class="flex items-center space-x-2">
                    <span class="text-xl font-semibold text-gray-900 dark:text-white">Overview</span>
                    <span class="text-gray-500">|</span>
                    <span class="text-gray-500 dark:text-gray-400"><?= date('M j, Y', strtotime('-30 days')) ?> - <?= date('M j, Y') ?></span>
                </div>
                <div>
                    <select id="dateRange" class="bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 text-gray-900 dark:text-white rounded-md px-3 py-1 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="7">Last 7 days</option>
                        <option value="30" selected>Last 30 days</option>
                        <option value="90">Last 90 days</option>
                        <option value="365">This year</option>
                    </select>
                </div>
            </div>
            
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <!-- Total Bookings -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-indigo-600 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Total Bookings</dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-gray-900 dark:text-white"><?= number_format($totalBookings) ?></div>
                                        <div class="ml-2 flex items-baseline text-sm font-semibold text-green-600 dark:text-green-500">
                                            <svg class="self-center flex-shrink-0 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="sr-only">Increased by</span>
                                            12%
                                        </div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700 px-5 py-3">
                        <div class="text-sm">
                            <a href="<?= $baseUrl ?>/CAC/app/views/admin/bookings_manager.php" class="font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-500">View all</a>
                        </div>
                    </div>
                </div>
                
                <!-- Total Revenue -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-green-600 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Total Revenue</dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-gray-900 dark:text-white">₱<?= number_format($totalRevenue, 2) ?></div>
                                        <div class="ml-2 flex items-baseline text-sm font-semibold text-green-600 dark:text-green-500">
                                            <svg class="self-center flex-shrink-0 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="sr-only">Increased by</span>
                                            8.2%
                                        </div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700 px-5 py-3">
                        <div class="text-sm">
                            <a href="<?= $baseUrl ?>/CAC/app/views/admin/revenue_analytics.php" class="font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-500">View details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Total Users -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-blue-600 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Total Users</dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-gray-900 dark:text-white"><?= number_format($totalUsers) ?></div>
                                        <div class="ml-2 flex items-baseline text-sm font-semibold text-green-600 dark:text-green-500">
                                            <svg class="self-center flex-shrink-0 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="sr-only">Increased by</span>
                                            5.4%
                                        </div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700 px-5 py-3">
                        <div class="text-sm">
                            <a href="<?= $baseUrl ?>/CAC/app/views/admin/user_manager.php" class="font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-500">View all</a>
                        </div>
                    </div>
                </div>
                
                <!-- Pending Bookings -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-yellow-600 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Pending Bookings</dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-gray-900 dark:text-white"><?= number_format($pendingBookings) ?></div>
                                        <div class="ml-2 flex items-baseline text-sm font-semibold text-yellow-600 dark:text-yellow-500">
                                            <svg class="self-center flex-shrink-0 h-5 w-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M10 3a1 1 0 01.707.293l3 3a1 1 0 01-1.414 1.414L10 5.414 7.707 7.707a1 1 0 01-1.414-1.414l3-3A1 1 0 0110 3zm-3.707 9.293a1 1 0 011.414 0L10 14.586l2.293-2.293a1 1 0 011.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="sr-only">Requires attention</span>
                                            Needs review
                                        </div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700 px-5 py-3">
                        <div class="text-sm">
                            <a href="<?= $baseUrl ?>/CAC/app/views/admin/bookings_manager.php" class="font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-500">View all</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Revenue Overview Chart -->
            <div class="mt-8 bg-white dark:bg-gray-800 shadow rounded-lg border border-gray-200 dark:border-gray-700">
                <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white">Revenue Overview</h3>
                        <div class="flex space-x-2">
                            <button class="px-3 py-1 text-sm bg-indigo-600 text-white rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500" id="daily-btn">Daily</button>
                            <button class="px-3 py-1 text-sm bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-md hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500" id="weekly-btn">Weekly</button>
                            <button class="px-3 py-1 text-sm bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-md hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500" id="monthly-btn">Monthly</button>
                            <button class="px-3 py-1 text-sm bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-md hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500" id="yearly-btn">Yearly</button>
                        </div>
                    </div>
                </div>
                <div class="p-5">
                    <div class="h-80">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- Secondary Charts -->
            <div class="mt-8 grid grid-cols-1 gap-5 lg:grid-cols-2">
                <!-- Booking Status Distribution Chart -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg border border-gray-200 dark:border-gray-700">
                    <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white">Booking Status</h3>
                    </div>
                    <div class="p-5">
                        <div class="h-64">
                            <canvas id="bookingStatusChart"></canvas>
                        </div>
                    </div>
                </div>
                
                <!-- Room Popularity Chart -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg border border-gray-200 dark:border-gray-700">
                    <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white">Room Popularity</h3>
                    </div>
                    <div class="p-5">
                        <div class="h-64">
                            <canvas id="roomPopularityChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            
                <!-- Recent Bookings Table -->
                <div class="mt-8 bg-white dark:bg-gray-800 shadow rounded-lg border border-gray-200 dark:border-gray-700">
                    <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white">Recent Bookings</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Booking ID</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Customer</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Room</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Date</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                <?php if (!empty($recentBookings)): ?>
                                    <?php foreach ($recentBookings as $booking): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">#<?= $booking['id'] ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-8 w-8 rounded-full bg-gray-200 dark:bg-gray-600 flex items-center justify-center">
                                                    <span class="text-xs font-medium text-gray-600 dark:text-gray-300"><?= substr($booking['first_name'] . ' ' . $booking['last_name'], 0, 2) ?></span>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900 dark:text-white"><?= $booking['first_name'] . ' ' . $booking['last_name'] ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400"><?= $booking['room_name'] ?> <?= isset($booking['branch_name']) ? '('.$booking['branch_name'].')' : '' ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            <?php 
                                            // Check which date fields are available in your booking data
                                            if (isset($booking['check_in']) && isset($booking['check_out'])) {
                                                echo date('M d, Y', strtotime($booking['check_in'])) . ' - ' . date('M d, Y', strtotime($booking['check_out']));
                                            } elseif (isset($booking['start_date']) && isset($booking['end_date'])) {
                                                echo date('M d, Y', strtotime($booking['start_date'])) . ' - ' . date('M d, Y', strtotime($booking['end_date']));
                                            } else {
                                                echo 'N/A';
                                            }
                                            ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php 
                                            $statusClass = 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
                                            if (isset($booking['status'])) {
                                                switch($booking['status']) {
                                                    case 'confirmed':
                                                        $statusClass = 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300';
                                                        break;
                                                    case 'pending':
                                                        $statusClass = 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300';
                                                        break;
                                                    case 'cancelled':
                                                        $statusClass = 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300';
                                                        break;
                                                }
                                            }
                                            ?>
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $statusClass ?>">
                                                <?= isset($booking['status']) ? ucfirst($booking['status']) : 'Unknown' ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">₱<?= number_format($booking['total_price'], 2) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">No recent bookings found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700 px-5 py-3 border-t border-gray-200 dark:border-gray-700">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500 dark:text-gray-400">Showing the most recent bookings</span>
                            <a href="bookings_manager.php" class="text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-500">View all bookings</a>
                        </div>
                    </div>
                </div>
        </div>
    </div>
</main>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.1/dist/chart.min.js"></script>

<script>
// Set Chart.js defaults for dark theme
function setChartDefaults() {
    const isDarkMode = document.documentElement.classList.contains('dark');
    
    Chart.defaults.color = isDarkMode ? '#9ca3af' : '#4b5563'; // text color
    Chart.defaults.borderColor = isDarkMode ? '#374151' : '#e5e7eb'; // border color
    Chart.defaults.backgroundColor = isDarkMode ? '#1f2937' : '#ffffff'; // background color
}

// Monthly Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
const revenueData = <?= json_encode(array_map(function($item) {
    return [
        'month' => date('M Y', strtotime($item['month'] . '-01')),
        'revenue' => (float)$item['revenue']
    ];
}, $monthlyRevenue)) ?>;

const revenueLabels = revenueData.map(item => item.month);
const revenueValues = revenueData.map(item => item.revenue);

const revenueChart = new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: revenueLabels.length ? revenueLabels : ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
            label: 'Monthly Revenue (₱)',
            data: revenueValues.length ? revenueValues : [5000, 8000, 6000, 9000, 7500, 12000],
            backgroundColor: 'rgba(79, 70, 229, 0.2)',
            borderColor: 'rgba(79, 70, 229, 1)',
            borderWidth: 2,
            tension: 0.4,
            pointBackgroundColor: 'rgba(79, 70, 229, 1)',
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: document.documentElement.classList.contains('dark') ? 'rgba(75, 85, 99, 0.2)' : 'rgba(229, 231, 235, 0.5)'
                },
                ticks: {
                    callback: function(value) {
                        return '₱' + value.toLocaleString();
                    }
                }
            },
            x: {
                grid: {
                    color: document.documentElement.classList.contains('dark') ? 'rgba(75, 85, 99, 0.2)' : 'rgba(229, 231, 235, 0.5)'
                }
            }
        },
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: document.documentElement.classList.contains('dark') ? 'rgba(17, 24, 39, 0.9)' : 'rgba(255, 255, 255, 0.9)',
                titleColor: document.documentElement.classList.contains('dark') ? '#ffffff' : '#111827',
                bodyColor: document.documentElement.classList.contains('dark') ? '#e5e7eb'  : '#111827',
                bodyColor: document.documentElement.classList.contains('dark') ? '#e5e7eb' : '#4b5563',
                callbacks: {
                    label: function(context) {
                        return 'Revenue: ₱' + context.raw.toLocaleString();
                    }
                }
            }
        }
    }
});

// Booking Status Distribution Chart
const bookingStatusCtx = document.getElementById('bookingStatusChart').getContext('2d');
const bookingStatusData = <?= json_encode(array_map(function($item) {
    return [
        'status' => ucfirst($item['status']),
        'count' => (int)$item['count']
    ];
}, $bookingStatus)) ?>;

const bookingStatusLabels = bookingStatusData.map(item => item.status);
const bookingStatusValues = bookingStatusData.map(item => item.count);

const bookingStatusChart = new Chart(bookingStatusCtx, {
    type: 'doughnut',
    data: {
        labels: bookingStatusLabels,
        datasets: [{
            data: bookingStatusValues,
            backgroundColor: [
                'rgba(16, 185, 129, 0.8)',  // Green for confirmed
                'rgba(245, 158, 11, 0.8)',  // Yellow for pending
                'rgba(239, 68, 68, 0.8)',   // Red for cancelled
                'rgba(107, 114, 128, 0.8)'  // Gray for other statuses
            ],
            borderWidth: 0,
            hoverOffset: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '70%',
        plugins: {
            legend: {
                position: 'right',
                labels: {
                    boxWidth: 12,
                    padding: 15
                }
            },
            tooltip: {
                backgroundColor: document.documentElement.classList.contains('dark') ? 'rgba(17, 24, 39, 0.9)' : 'rgba(255, 255, 255, 0.9)',
                titleColor: document.documentElement.classList.contains('dark') ? '#ffffff' : '#111827',
                bodyColor: document.documentElement.classList.contains('dark') ? '#e5e7eb' : '#4b5563',
                callbacks: {
                    label: function(context) {
                        const value = context.raw;
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = Math.round((value / total) * 100);
                        return `${context.label}: ${value} (${percentage}%)`;
                    }
                }
            }
        }
    }
});

// Room Popularity Chart
const roomPopularityCtx = document.getElementById('roomPopularityChart').getContext('2d');
const roomPopularityData = <?= json_encode(array_map(function($item) {
    return [
        'name' => $item['name'],
        'booking_count' => (int)$item['booking_count']
    ];
}, $roomPopularity)) ?>;

const roomPopularityLabels = roomPopularityData.map(item => item.name);
const roomPopularityValues = roomPopularityData.map(item => item.booking_count);

const roomPopularityChart = new Chart(roomPopularityCtx, {
    type: 'bar',
    data: {
        labels: roomPopularityLabels,
        datasets: [{
            label: 'Number of Bookings',
            data: roomPopularityValues,
            backgroundColor: 'rgba(59, 130, 246, 0.8)',
            borderColor: 'rgba(59, 130, 246, 1)',
            borderWidth: 0,
            borderRadius: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        indexAxis: 'y',
        scales: {
            x: {
                beginAtZero: true,
                grid: {
                    color: document.documentElement.classList.contains('dark') ? 'rgba(75, 85, 99, 0.2)' : 'rgba(229, 231, 235, 0.5)'
                },
                ticks: {
                    precision: 0
                }
            },
            y: {
                grid: {
                    display: false
                }
            }
        },
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: document.documentElement.classList.contains('dark') ? 'rgba(17, 24, 39, 0.9)' : 'rgba(255, 255, 255, 0.9)',
                titleColor: document.documentElement.classList.contains('dark') ? '#ffffff' : '#111827',
                bodyColor: document.documentElement.classList.contains('dark') ? '#e5e7eb' : '#4b5563',
                callbacks: {
                    label: function(context) {
                        return `Bookings: ${context.raw}`;
                    }
                }
            }
        }
    }
});

// Function to update charts when theme changes
function updateCharts() {
    const isDarkMode = document.documentElement.classList.contains('dark');
    
    // Update revenue chart
    revenueChart.options.scales.y.grid.color = isDarkMode ? 'rgba(75, 85, 99, 0.2)' : 'rgba(229, 231, 235, 0.5)';
    revenueChart.options.scales.x.grid.color = isDarkMode ? 'rgba(75, 85, 99, 0.2)' : 'rgba(229, 231, 235, 0.5)';
    revenueChart.options.plugins.tooltip.backgroundColor = isDarkMode ? 'rgba(17, 24, 39, 0.9)' : 'rgba(255, 255, 255, 0.9)';
    revenueChart.options.plugins.tooltip.titleColor = isDarkMode ? '#ffffff' : '#111827';
    revenueChart.options.plugins.tooltip.bodyColor = isDarkMode ? '#e5e7eb' : '#4b5563';
    revenueChart.update();
    
    // Update booking status chart
    bookingStatusChart.options.plugins.tooltip.backgroundColor = isDarkMode ? 'rgba(17, 24, 39, 0.9)' : 'rgba(255, 255, 255, 0.9)';
    bookingStatusChart.options.plugins.tooltip.titleColor = isDarkMode ? '#ffffff' : '#111827';
    bookingStatusChart.options.plugins.tooltip.bodyColor = isDarkMode ? '#e5e7eb' : '#4b5563';
    bookingStatusChart.update();
    
    // Update room popularity chart
    roomPopularityChart.options.scales.x.grid.color = isDarkMode ? 'rgba(75, 85, 99, 0.2)' : 'rgba(229, 231, 235, 0.5)';
    roomPopularityChart.options.plugins.tooltip.backgroundColor = isDarkMode ? 'rgba(17, 24, 39, 0.9)' : 'rgba(255, 255, 255, 0.9)';
    roomPopularityChart.options.plugins.tooltip.titleColor = isDarkMode ? '#ffffff' : '#111827';
    roomPopularityChart.options.plugins.tooltip.bodyColor = isDarkMode ? '#e5e7eb' : '#4b5563';
    roomPopularityChart.update();
}

// Date range selector functionality
document.getElementById('dateRange').addEventListener('change', function() {
    // This would typically trigger an AJAX request to fetch new data
    // For demo purposes, we'll just show an alert
    alert('Date range changed to: ' + this.options[this.selectedIndex].text);
});

// Chart period buttons
document.getElementById('daily-btn').addEventListener('click', function() {
    setActiveButton(this);
    // Would typically update chart data via AJAX
});

document.getElementById('weekly-btn').addEventListener('click', function() {
    setActiveButton(this);
    // Would typically update chart data via AJAX
});

document.getElementById('monthly-btn').addEventListener('click', function() {
    setActiveButton(this);
    // Would typically update chart data via AJAX
});

document.getElementById('yearly-btn').addEventListener('click', function() {
    setActiveButton(this);
    // Would typically update chart data via AJAX
});

function setActiveButton(activeButton) {
    // Reset all buttons
    const buttons = document.querySelectorAll('#daily-btn, #weekly-btn, #monthly-btn, #yearly-btn');
    buttons.forEach(button => {
        button.classList.remove('bg-indigo-600', 'text-white');
        button.classList.add('bg-gray-200', 'dark:bg-gray-700', 'text-gray-700', 'dark:text-gray-300');
    });
    
    // Set active button
    activeButton.classList.remove('bg-gray-200', 'dark:bg-gray-700', 'text-gray-700', 'dark:text-gray-300');
    activeButton.classList.add('bg-indigo-600', 'text-white');
}
</script>

<?php include_once __DIR__ . '../includes/footer.php'; ?>