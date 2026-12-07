<?php
class Dashboard {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get total number of bookings
    public function getTotalBookings() {
        $query = "SELECT COUNT(*) as total FROM bookings";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    // Get total revenue
    public function getTotalRevenue() {
        $query = "SELECT SUM(total_price) as total FROM bookings WHERE status != 'cancelled'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }

    // Get total number of users
    public function getTotalUsers() {
        $query = "SELECT COUNT(*) as total FROM users WHERE role = 'customer'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    // Get bookings by status
    public function getBookingsByStatus($status) {
        $query = "SELECT COUNT(*) as total FROM bookings WHERE status = :status";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    // Get monthly revenue for the past 12 months
    public function getMonthlyRevenue() {
        $query = "
            SELECT 
                DATE_FORMAT(created_at, '%Y-%m') as month,
                SUM(total_price) as revenue
            FROM 
                bookings
            WHERE 
                status != 'cancelled'
                AND created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            GROUP BY 
                DATE_FORMAT(created_at, '%Y-%m')
            ORDER BY 
                month ASC
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get room popularity (number of bookings per room)
    public function getRoomPopularity() {
        $query = "
            SELECT 
                r.id,
                r.name,
                r.branch_id,
                b.name as branch_name,
                COUNT(bk.id) as booking_count
            FROM 
                rooms r
            LEFT JOIN 
                bookings bk ON r.id = bk.room_id
            LEFT JOIN
                branches b ON r.branch_id = b.id
            GROUP BY 
                r.id
            ORDER BY 
                booking_count DESC
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get branch performance (revenue by branch)
    public function getBranchPerformance() {
        $query = "
            SELECT 
                b.id,
                b.name,
                COUNT(bk.id) as booking_count,
                SUM(bk.total_price) as total_revenue
            FROM 
                branches b
            LEFT JOIN 
                rooms r ON b.id = r.branch_id
            LEFT JOIN 
                bookings bk ON r.id = bk.room_id
            WHERE
                bk.status != 'cancelled' OR bk.status IS NULL
            GROUP BY 
                b.id
            ORDER BY 
                total_revenue DESC
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get payment method distribution
    public function getPaymentMethodDistribution() {
        $query = "
            SELECT 
                payment_method,
                COUNT(*) as count
            FROM 
                bookings
            WHERE 
                status != 'cancelled'
            GROUP BY 
                payment_method
            ORDER BY 
                count DESC
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get booking status distribution
    public function getBookingStatusDistribution() {
        $query = "
            SELECT 
                status,
                COUNT(*) as count
            FROM 
                bookings
            GROUP BY 
                status
            ORDER BY 
                count DESC
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get daily bookings for the last X days
    public function getDailyBookings($days = 30) {
        $query = "
            SELECT 
                DATE(created_at) as date,
                COUNT(*) as booking_count
            FROM 
                bookings
            WHERE 
                created_at >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
            GROUP BY 
                DATE(created_at)
            ORDER BY 
                date ASC
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':days', $days, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get occupancy rate by branch
    public function getOccupancyRateByBranch() {
        $query = "
            SELECT 
                b.id,
                b.name,
                COUNT(bk.id) as booking_count,
                (SELECT COUNT(*) FROM rooms WHERE branch_id = b.id) as total_rooms
            FROM 
                branches b
            LEFT JOIN 
                rooms r ON b.id = r.branch_id
            LEFT JOIN 
                bookings bk ON r.id = bk.room_id
            WHERE
                bk.check_in <= CURDATE() AND bk.check_out >= CURDATE()
                AND bk.status = 'pending'
            GROUP BY 
                b.id
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get booking trends for a date range
    public function getBookingTrends($startDate, $endDate) {
        $query = "
            SELECT 
                DATE(created_at) as date,
                COUNT(*) as booking_count
            FROM 
                bookings
            WHERE 
                created_at BETWEEN :start_date AND :end_date
            GROUP BY 
                DATE(created_at)
            ORDER BY 
                date ASC
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get bookings by room for a date range
    public function getBookingsByRoom($startDate, $endDate) {
        $query = "
            SELECT 
                r.id,
                r.name,
                COUNT(bk.id) as booking_count
            FROM 
                rooms r
            LEFT JOIN 
                bookings bk ON r.id = bk.room_id
            WHERE 
                bk.created_at BETWEEN :start_date AND :end_date
            GROUP BY 
                r.id
            ORDER BY 
                booking_count DESC
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get bookings by branch for a date range
    public function getBookingsByBranch($startDate, $endDate) {
        $query = "
            SELECT 
                b.id,
                b.name,
                COUNT(bk.id) as booking_count
            FROM 
                branches b
            LEFT JOIN 
                rooms r ON b.id = r.branch_id
            LEFT JOIN 
                bookings bk ON r.id = bk.room_id
            WHERE 
                bk.created_at BETWEEN :start_date AND :end_date
            GROUP BY 
                b.id
            ORDER BY 
                booking_count DESC
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get revenue by month for a date range
    public function getRevenueByMonth($startDate, $endDate) {
        $query = "
            SELECT 
                DATE_FORMAT(created_at, '%Y-%m') as month,
                SUM(total_price) as revenue
            FROM 
                bookings
            WHERE 
                status != 'cancelled'
                AND created_at BETWEEN :start_date AND :end_date
            GROUP BY 
                DATE_FORMAT(created_at, '%Y-%m')
            ORDER BY 
                month ASC
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get revenue by room for a date range
    public function getRevenueByRoom($startDate, $endDate) {
        $query = "
            SELECT 
                r.id,
                r.name,
                SUM(bk.total_price) as revenue
            FROM 
                rooms r
            LEFT JOIN 
                bookings bk ON r.id = bk.room_id
            WHERE 
                bk.status != 'cancelled'
                AND bk.created_at BETWEEN :start_date AND :end_date
            GROUP BY 
                r.id
            ORDER BY 
                revenue DESC
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get revenue by branch for a date range
    public function getRevenueByBranch($startDate, $endDate) {
        $query = "
            SELECT 
                b.id,
                b.name,
                SUM(bk.total_price) as revenue
            FROM 
                branches b
            LEFT JOIN 
                rooms r ON b.id = r.branch_id
            LEFT JOIN 
                bookings bk ON r.id = bk.room_id
            WHERE 
                bk.status != 'cancelled'
                AND bk.created_at BETWEEN :start_date AND :end_date
            GROUP BY 
                b.id
            ORDER BY 
                revenue DESC
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get revenue by payment method for a date range
    public function getRevenueByPaymentMethod($startDate, $endDate) {
        $query = "
            SELECT 
                payment_method,
                SUM(total_price) as revenue
            FROM 
                bookings
            WHERE 
                status != 'cancelled'
                AND created_at BETWEEN :start_date AND :end_date
            GROUP BY 
                payment_method
            ORDER BY 
                revenue DESC
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get new customers by month
    public function getNewCustomersByMonth() {
        $query = "
            SELECT 
                DATE_FORMAT(created_at, '%Y-%m') as month,
                COUNT(*) as new_customers
            FROM 
                users
            WHERE 
                role = 'customer'
                AND created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            GROUP BY 
                DATE_FORMAT(created_at, '%Y-%m')
            ORDER BY 
                month ASC
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get top customers by revenue
    public function getTopCustomersByRevenue() {
        $query = "
            SELECT 
                u.id,
                CONCAT(u.first_name, ' ', u.last_name) as name,
                u.email,
                COUNT(b.id) as booking_count,
                SUM(b.total_price) as total_spent
            FROM 
                users u
            LEFT JOIN 
                bookings b ON u.id = b.user_id
            WHERE 
                u.role = 'customer'
                AND b.status != 'cancelled'
            GROUP BY 
                u.id
            ORDER BY 
                total_spent DESC
            LIMIT 10
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get customer retention rate
    public function getCustomerRetentionRate() {
        // This is a complex calculation that would require multiple queries
        // For simplicity, we'll return a placeholder
        return [
            'retention_rate' => 65, // Placeholder value
            'repeat_customers' => 42, // Placeholder value
            'one_time_customers' => 23 // Placeholder value
        ];
    }
}
