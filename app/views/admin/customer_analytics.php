<?php
// Set the current page for sidebar highlighting
$currentPage = 'customer_analytics';
$pageTitle = 'Customer Analytics';

// Include database and models
require_once __DIR__ . '/../../models/Database.php';
require_once __DIR__ . '/../../models/Analytics.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Initialize Analytics object
$analytics = new Analytics($db);

// Get customer analytics data
$customerRetention = $analytics->getCustomerRetention();
$newCustomers = $analytics->getNewCustomersByMonth(12); // Last 12 months
$topCustomers = $analytics->getTopCustomers(10); // Top 10 customers

// Include the header (which also includes the sidebar)
include_once __DIR__ . '../includes/header.php';
?>

<main class="flex-1">
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
            <div class="mb-8">
                <nav class="flex mt-2" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="dashboard.php" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">Dashboard</a>
                        </li>
                        <li class="inline-flex items-center">
                            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                            <span class="text-gray-600 dark:text-gray-400">Customer Analytics</span>
                        </li>
                    </ol>
                </nav>
            </div>

            <!-- Customer Stats Cards -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3 mb-8">
                <!-- Customer Retention Rate -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Customer Retention Rate</dt>
                                    <dd class="text-3xl font-semibold text-gray-900 dark:text-white"><?= $customerRetention['retention_rate'] ?>%</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Repeat Customers -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Repeat Customers</dt>
                                    <dd class="text-3xl font-semibold text-gray-900 dark:text-white"><?= $customerRetention['repeat_customers'] ?></dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- One-time Customers -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">One-time Customers</dt>
                                    <dd class="text-3xl font-semibold text-gray-900 dark:text-white"><?= $customerRetention['one_time_customers'] ?></dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Row 1 -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-8">
                <div class="flex items-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 dark:text-gray-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                    </svg>
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300">New Customers by Month</h3>
                </div>
                <div class="h-80">
                    <canvas id="newCustomersChart"></canvas>
                </div>
            </div>

            <!-- Top Customers Table -->
            <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-md mb-8">
                <div class="px-4 py-5 border-b border-gray-200 dark:border-gray-700 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">Top Customers by Revenue</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Customer</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Email</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Bookings</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Total Spent</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            <?php foreach ($topCustomers as $customer): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10 rounded-full bg-gray-200 dark:bg-gray-600 flex items-center justify-center">
                                            <span class="text-xs font-medium text-gray-600 dark:text-gray-300"><?= substr($customer['name'], 0, 2) ?></span>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white"><?= $customer['name'] ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 dark:text-white"><?= $customer['email'] ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 dark:text-white"><?= $customer['booking_count'] ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    ₱<?= number_format($customer['total_spent'], 2) ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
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

// Set chart defaults based on current theme
setChartDefaults();

// New Customers by Month Chart
const newCustomersCtx = document.getElementById('newCustomersChart').getContext('2d');
const newCustomersData = <?= json_encode(array_map(function($item) {
    return [
        'month' => date('M Y', strtotime($item['month_year'] . '-01')),
        'new_customers' => (int)$item['new_customers']
    ];
}, $newCustomers)) ?>;

new Chart(newCustomersCtx, {
    type: 'bar',
    data: {
        labels: newCustomersData.map(item => item.month),
        datasets: [{
            label: 'New Customers',
            data: newCustomersData.map(item => item.new_customers),
            backgroundColor: 'rgba(59, 130, 246, 0.7)',
            borderColor: 'rgba(59, 130, 246, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0
                }
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return `New Customers: ${context.raw}`;
                    }
                }
            }
        }
    }
});

// Function to update charts when theme changes
function updateCharts() {
    // This function will be called from the footer.php when the theme is toggled
    setChartDefaults();
    // You could add specific chart updates here if needed
}
</script>

<?php include_once __DIR__ . '../includes/footer.php'; ?>