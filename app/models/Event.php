<?php
/**
 * Event Model
 */

require_once __DIR__ . '/Model.php';

class Event extends Model {
    protected $table = 'events';
    
    /**
     * Get upcoming events
     */
    public function getUpcoming($limit = 10) {
        $now = date('Y-m-d H:i:s');
        $sql = "SELECT * FROM {$this->table} WHERE start_at >= ? ORDER BY start_at ASC LIMIT ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('si', $now, $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Get events by month
     */
    public function getByMonth($year, $month) {
        $startDate = "$year-$month-01";
        $endDate = date('Y-m-t', strtotime($startDate));
        
        $sql = "SELECT * FROM {$this->table} 
                WHERE (start_at BETWEEN ? AND ?) OR (end_at BETWEEN ? AND ?)
                ORDER BY start_at ASC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ssss', $startDate, $endDate, $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
