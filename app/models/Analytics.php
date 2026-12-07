<?php

class Analytics {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Booking Analytics Methods
    public function getBookingTrends($startDate, $endDate) {
        $sql = "SELECT DATE(created_at) as date, COUNT(*) as booking_count 
                FROM bookings 
                WHERE created_at BETWEEN :start_date AND :end_date 
                GROUP BY DATE(created_at) 
                ORDER BY date";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBookingsByRoom($startDate, $endDate) {
        $sql = "SELECT r.name, COUNT(b.id) as booking_count 
                FROM bookings b
                JOIN rooms r ON b.room_id = r.id
                WHERE b.created_at BETWEEN :start_date AND :end_date 
                GROUP BY r.id, r.name
                ORDER BY booking_count DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBookingsByBranch($startDate, $endDate) {
        $sql = "SELECT br.name, COUNT(b.id) as booking_count 
                FROM bookings b
                JOIN rooms r ON b.room_id = r.id
                JOIN branches br ON r.branch_id = br.id
                WHERE b.created_at BETWEEN :start_date AND :end_date 
                GROUP BY br.id, br.name
                ORDER BY booking_count DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Revenue Analytics Methods
    public function getRevenueByMonth($startDate, $endDate) {
        $sql = "SELECT DATE_FORMAT(check_in, '%Y-%m') as month, SUM(total_price) as revenue 
                FROM bookings 
                WHERE check_in BETWEEN :start_date AND :end_date 
                GROUP BY DATE_FORMAT(check_in, '%Y-%m') 
                ORDER BY month";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRevenueByRoom($startDate, $endDate) {
        $sql = "SELECT r.name, SUM(b.total_price) as revenue 
                FROM bookings b
                JOIN rooms r ON b.room_id = r.id
                WHERE b.check_in BETWEEN :start_date AND :end_date 
                GROUP BY r.id, r.name
                ORDER BY revenue DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRevenueByBranch($startDate, $endDate) {
        $sql = "SELECT br.name, SUM(b.total_price) as revenue 
                FROM bookings b
                JOIN rooms r ON b.room_id = r.id
                JOIN branches br ON r.branch_id = br.id
                WHERE b.check_in BETWEEN :start_date AND :end_date 
                GROUP BY br.id, br.name
                ORDER BY revenue DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRevenueByPaymentMethod($startDate, $endDate) {
        $sql = "SELECT payment_method, SUM(total_price) as revenue 
                FROM bookings 
                WHERE check_in BETWEEN :start_date AND :end_date 
                GROUP BY payment_method
                ORDER BY revenue DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Customer Analytics Methods
    public function getCustomerRetention() {
        // Get total number of customers
        $totalSql = "SELECT COUNT(DISTINCT user_id) as total_customers FROM bookings";
        $totalStmt = $this->conn->prepare($totalSql);
        $totalStmt->execute();
        $totalResult = $totalStmt->fetch(PDO::FETCH_ASSOC);
        $totalCustomers = $totalResult['total_customers'];
        
        // Get number of repeat customers (more than 1 booking)
        $repeatSql = "SELECT COUNT(*) as repeat_customers FROM (
                        SELECT user_id, COUNT(*) as booking_count 
                        FROM bookings 
                        GROUP BY user_id 
                        HAVING booking_count > 1
                    ) as repeat_customers";
        $repeatStmt = $this->conn->prepare($repeatSql);
        $repeatStmt->execute();
        $repeatResult = $repeatStmt->fetch(PDO::FETCH_ASSOC);
        $repeatCustomers = $repeatResult['repeat_customers'];
        
        // Calculate one-time customers
        $oneTimeCustomers = $totalCustomers - $repeatCustomers;
        
        // Calculate retention rate
        $retentionRate = ($totalCustomers > 0) ? round(($repeatCustomers / $totalCustomers) * 100, 2) : 0;
        
        return [
            'total_customers' => $totalCustomers,
            'repeat_customers' => $repeatCustomers,
            'one_time_customers' => $oneTimeCustomers,
            'retention_rate' => $retentionRate
        ];
    }

    public function getNewCustomersByMonth($months = 12) {
        // Fixed SQL query to avoid using aggregate functions in GROUP BY
        $sql = "SELECT DATE_FORMAT(first_booking, '%Y-%m') as month_year, 
                COUNT(user_id) as new_customers 
                FROM (
                    SELECT user_id, MIN(created_at) as first_booking
                    FROM bookings 
                    WHERE created_at >= DATE_SUB(CURRENT_DATE(), INTERVAL :months MONTH)
                    GROUP BY user_id
                ) as first_bookings
                GROUP BY month_year 
                ORDER BY month_year";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':months', $months, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTopCustomers($limit = 10) {
        $sql = "SELECT u.id, CONCAT(u.first_name, ' ', u.last_name) as name, u.email, 
                COUNT(b.id) as booking_count, SUM(b.total_price) as total_spent
                FROM bookings b
                JOIN users u ON b.user_id = u.id
                GROUP BY u.id, u.first_name, u.last_name, u.email
                ORDER BY total_spent DESC
                LIMIT :limit";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>