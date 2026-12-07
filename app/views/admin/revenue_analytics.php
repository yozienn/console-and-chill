<?php
// Set the current page for sidebar highlighting
$currentPage = 'revenue_analytics';
$pageTitle = 'Revenue Analytics';

// Include database and models
require_once __DIR__ . '/../../models/Database.php';
require_once __DIR__ . '/../../models/Analytics.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Initialize Analytics object
$analytics = new Analytics($db);

// Set default date range (last 30 days)
$endDate = date('Y-m-d');
$startDate = date('Y-m-d', strtotime('-30 days'));

// Check if date range is provided in the request
if (isset($_GET['start_date']) && !empty($_GET['start_date'])) {
    $startDate = $_GET['start_date'];
}
if (isset($_GET['end_date']) && !empty($_GET['end_date'])) {
    $endDate = $_GET['end_date'];
}

// Get revenue analytics data
$revenueByMonth = $analytics->getRevenueByMonth($startDate, $endDate);
$revenueByRoom = $analytics->getRevenueByRoom($startDate, $endDate);
$revenueByBranch = $analytics->getRevenueByBranch($startDate, $endDate);
$revenueByPaymentMethod = $analytics->getRevenueByPaymentMethod($startDate, $endDate);

// Set base URL for links
$baseUrl = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$baseUrl .= "://" . $_SERVER['HTTP_HOST'];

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
                            <a href="<?= $baseUrl ?>/app/views/admin/dashboard.php" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">Dashboard</a>
                        </li>
                        <li class="inline-flex items-center">
                            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                            <span class="text-gray-600 dark:text-gray-400">Revenue Analytics</span>
                        </li>
                    </ol>
                </nav>
            </div>

            <!-- Date Range Filter -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-8">
                <form action="" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Start Date</label>
                        <input type="date" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" id="start_date" name="start_date" value="<?= $startDate ?>">
                    </div>
                    <div>
                        <label for="end_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">End Date</label>
                        <input type="date" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" id="end_date" name="end_date" value="<?= $endDate ?>">
                    </div>
                    <div class="flex space-x-2">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Apply Filter
                        </button>
                        <a href="revenue_analytics.php" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Charts Row 1 -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-8">
                <div class="flex items-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 dark:text-gray-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                    </svg>
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300">Monthly Revenue</h3>
                </div>
                <div class="h-80">
                    <canvas id="revenueByMonthChart"></canvas>
                </div>
            </div>

            <!-- Charts Row 2 -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                    <div class="flex items-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 dark:text-gray-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300">Revenue by Room</h3>
                    </div>
                    <div class="h-80">
                        <canvas id="revenueByRoomChart"></canvas>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                    <div class="flex items-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 dark:text-gray-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300">Revenue by Branch</h3>
                    </div>
                    <div class="h-80">
                        <canvas id="revenueByBranchChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Charts Row 3 -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-8">
                <div class="flex items-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 dark:text-gray-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                    </svg>
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300">Revenue by Payment Method</h3>
                </div>
                <div class="h-80">
                    <canvas id="revenueByPaymentMethodChart"></canvas>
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

// Revenue by Month Chart
const revenueByMonthCtx = document.getElementById('revenueByMonthChart').getContext('2d');
const revenueByMonthData = <?= json_encode(array_map(function($item) {
    return [
        'month' => date('M Y', strtotime($item['month'] . '-01')),
        'revenue' => (float)$item['revenue']
    ];
}, $revenueByMonth)) ?>;

new Chart(revenueByMonthCtx, {
    type: 'line',
    data: {
        labels: revenueByMonthData.map(item => item.month),
        datasets: [{
            label: 'Monthly Revenue (₱)',
            data: revenueByMonthData.map(item => item.revenue),
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 2,
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '₱' + value.toLocaleString();
                    }
                }
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return 'Revenue: ₱' + context.raw.toLocaleString();
                    }
                }
            }
        }
    }
});

// Revenue by Room Chart
const revenueByRoomCtx = document.getElementById('revenueByRoomChart').getContext('2d');
const revenueByRoomData = <?= json_encode(array_map(function($item) {
    return [
        'name' => $item['name'],
        'revenue' => (float)$item['revenue']
    ];
}, $revenueByRoom)) ?>;

new Chart(revenueByRoomCtx, {
    type: 'bar',
    data: {
        labels: revenueByRoomData.map(item => item.name),
        datasets: [{
            label: 'Revenue (₱)',
            data: revenueByRoomData.map(item => item.revenue),
            backgroundColor: 'rgba(75, 192, 192, 0.7)',
            borderColor: 'rgba(75, 192, 192, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        indexAxis: 'y',
        scales: {
            x: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '₱' + value.toLocaleString();
                    }
                }
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return 'Revenue: ₱' + context.raw.toLocaleString();
                    }
                }
            }
        }
    }
});

// Revenue by Branch Chart
const revenueByBranchCtx = document.getElementById('revenueByBranchChart').getContext('2d');
const revenueByBranchData = <?= json_encode(array_map(function($item) {
    return [
        'name' => $item['name'],
        'revenue' => (float)$item['revenue']
    ];
}, $revenueByBranch)) ?>;

new Chart(revenueByBranchCtx, {
    type: 'pie',
    data: {
        labels: revenueByBranchData.map(item => item.name),
        datasets: [{
            data: revenueByBranchData.map(item => item.revenue),
            backgroundColor: [
                'rgba(255, 99, 132, 0.7)',
                'rgba(54, 162, 235, 0.7)',
                'rgba(255, 206, 86, 0.7)',
                'rgba(75, 192, 192, 0.7)',
                'rgba(153, 102, 255, 0.7)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'right'
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const value = context.raw;
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = Math.round((value / total) * 100);
                        return `${context.label}: ₱${value.toLocaleString()} (${percentage}%)`;
                    }
                }
            }
        }
    }
});

// Revenue by Payment Method Chart
const revenueByPaymentMethodCtx = document.getElementById('revenueByPaymentMethodChart').getContext('2d');
const revenueByPaymentMethodData = <?= json_encode(array_map(function($item) {
    return [
        'method' => ucfirst(str_replace('_', ' ', $item['payment_method'])),
        'revenue' => (float)$item['revenue']
    ];
}, $revenueByPaymentMethod)) ?>;

new Chart(revenueByPaymentMethodCtx, {
    type: 'doughnut',
    data: {
        labels: revenueByPaymentMethodData.map(item => item.method),
        datasets: [{
            data: revenueByPaymentMethodData.map(item => item.revenue),
            backgroundColor: [
                'rgba(255, 99, 132, 0.7)',
                'rgba(54, 162, 235, 0.7)',
                'rgba(255, 206, 86, 0.7)',
                'rgba(75, 192, 192, 0.7)',
                'rgba(153, 102, 255, 0.7)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'right'
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const value = context.raw;
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = Math.round((value / total) * 100);
                        return `${context.label}: ₱${value.toLocaleString()} (${percentage}%)`;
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