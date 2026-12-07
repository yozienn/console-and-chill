<?php
// Set the current page for sidebar highlighting
$currentPage = 'settings';
$pageTitle = 'Settings';

// Get the active tab from the URL parameter or default to 'general'
$activeTab = isset($_GET['tab']) ? $_GET['tab'] : 'general';

// Include the header (which also includes the sidebar)
include_once __DIR__ . '../includes/header.php';
?>

<main class="flex-1">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
            <div class="mb-8">
            </div>

            <!-- Tabs -->
            <div class="mb-6 border-b border-gray-200 dark:border-gray-700">
                <nav class="-mb-px flex space-x-2" aria-label="Tabs">
                    <a href="settings.php?tab=general" 
                       class="<?= $activeTab === 'general' ? 'bg-white dark:bg-gray-800 text-indigo-600 dark:text-indigo-400 font-medium' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' ?> px-4 py-2 rounded-t-md">
                        General
                    </a>
                    <a href="settings.php?tab=booking" 
                       class="<?= $activeTab === 'booking' ? 'bg-white dark:bg-gray-800 text-indigo-600 dark:text-indigo-400 font-medium' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' ?> px-4 py-2 rounded-t-md">
                        Booking
                    </a>
                    <a href="settings.php?tab=notifications" 
                       class="<?= $activeTab === 'notifications' ? 'bg-white dark:bg-gray-800 text-indigo-600 dark:text-indigo-400 font-medium' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' ?> px-4 py-2 rounded-t-md">
                        Notifications
                    </a>
                </nav>
            </div>

            <!-- Tab Content -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 p-6">
                <?php if ($activeTab === 'general'): ?>
                    <!-- General Settings Tab -->
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-1">General Settings</h2>
                        <p class="text-gray-600 dark:text-gray-400 mb-6">Manage general application settings</p>

                        <form action="<?= $baseUrl ?>/admin/settings/update" method="POST" class="space-y-6">
                            <input type="hidden" name="tab" value="general">
                            
                            <div>
                                <label for="site_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Site Name</label>
                                <input type="text" id="site_name" name="site_name" value="Console & Chill" 
                                       class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">This is the name of your site displayed in the browser tab and emails.</p>
                            </div>

                            <div>
                                <label for="admin_email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Admin Email</label>
                                <input type="email" id="admin_email" name="admin_email" value="contact@example.com" 
                                       class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">This email will receive system notifications and customer inquiries.</p>
                            </div>

                            <div>
                                <label for="currency" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Currency</label>
                                <select id="currency" name="currency" 
                                        class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <option value="PHP (₱)" selected>PHP (₱)</option>
                                    <option value="USD ($)">USD ($)</option>
                                    <option value="EUR (€)">EUR (€)</option>
                                    <option value="GBP (£)">GBP (£)</option>
                                </select>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">The currency used for all transactions.</p>
                            </div>

                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input type="checkbox" id="maintenance_mode" name="maintenance_mode" 
                                           class="h-4 w-4 rounded border-gray-300 dark:border-gray-600 text-indigo-600 focus:ring-indigo-500">
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="maintenance_mode" class="font-medium text-gray-700 dark:text-gray-300">Maintenance Mode</label>
                                    <p class="text-gray-500 dark:text-gray-400">When enabled, the site will display a maintenance message to visitors.</p>
                                </div>
                            </div>

                            <div>
                                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                <?php elseif ($activeTab === 'booking'): ?>
                    <!-- Booking Settings Tab -->
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-1">Booking Settings</h2>
                        <p class="text-gray-600 dark:text-gray-400 mb-6">Configure booking-related settings</p>

                        <form action="<?= $baseUrl ?>/admin/settings/update" method="POST" class="space-y-6">
                            <input type="hidden" name="tab" value="booking">
                            
                            <div>
                                <label for="tax_rate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tax Rate (%)</label>
                                <input type="number" id="tax_rate" name="tax_rate" value="12" min="0" max="100" step="0.01" 
                                       class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">The tax rate applied to bookings.</p>
                            </div>

                            <div>
                                <label for="booking_lead_time" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Booking Lead Time (hours)</label>
                                <input type="number" id="booking_lead_time" name="booking_lead_time" value="24" min="0" step="1" 
                                       class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Minimum time in advance required for bookings.</p>
                            </div>

                            <div>
                                <label for="max_booking_days" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Maximum Booking Days</label>
                                <input type="number" id="max_booking_days" name="max_booking_days" value="14" min="1" step="1" 
                                       class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Maximum number of days allowed for a single booking.</p>
                            </div>

                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input type="checkbox" id="allow_guest_bookings" name="allow_guest_bookings" 
                                           class="h-4 w-4 rounded border-gray-300 dark:border-gray-600 text-indigo-600 focus:ring-indigo-500">
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="allow_guest_bookings" class="font-medium text-gray-700 dark:text-gray-300">Allow Guest Bookings</label>
                                    <p class="text-gray-500 dark:text-gray-400">Allow users to book without creating an account.</p>
                                </div>
                            </div>

                            <div>
                                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                <?php elseif ($activeTab === 'notifications'): ?>
                    <!-- Notifications Settings Tab -->
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-1">Notification Settings</h2>
                        <p class="text-gray-600 dark:text-gray-400 mb-6">Configure email and system notifications</p>

                        <form action="<?= $baseUrl ?>/admin/settings/update" method="POST" class="space-y-6">
                            <input type="hidden" name="tab" value="notifications">
                            
                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input type="checkbox" id="booking_notifications" name="booking_notifications" checked 
                                           class="h-4 w-4 rounded border-gray-300 dark:border-gray-600 text-indigo-600 focus:ring-indigo-500">
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="booking_notifications" class="font-medium text-gray-700 dark:text-gray-300">Booking Notifications</label>
                                    <p class="text-gray-500 dark:text-gray-400">Send email notifications for new bookings.</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input type="checkbox" id="payment_notifications" name="payment_notifications" checked 
                                           class="h-4 w-4 rounded border-gray-300 dark:border-gray-600 text-indigo-600 focus:ring-indigo-500">
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="payment_notifications" class="font-medium text-gray-700 dark:text-gray-300">Payment Notifications</label>
                                    <p class="text-gray-500 dark:text-gray-400">Send email notifications for new payments.</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input type="checkbox" id="cancellation_notifications" name="cancellation_notifications" checked 
                                           class="h-4 w-4 rounded border-gray-300 dark:border-gray-600 text-indigo-600 focus:ring-indigo-500">
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="cancellation_notifications" class="font-medium text-gray-700 dark:text-gray-300">Cancellation Notifications</label>
                                    <p class="text-gray-500 dark:text-gray-400">Send email notifications for booking cancellations.</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input type="checkbox" id="reminder_notifications" name="reminder_notifications" checked 
                                           class="h-4 w-4 rounded border-gray-300 dark:border-gray-600 text-indigo-600 focus:ring-indigo-500">
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="reminder_notifications" class="font-medium text-gray-700 dark:text-gray-300">Reminder Notifications</label>
                                    <p class="text-gray-500 dark:text-gray-400">Send reminder emails to customers before their booking date.</p>
                                </div>
                            </div>

                            <div>
                                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php include_once __DIR__ . '../includes/footer.php'; ?>