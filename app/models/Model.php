<?php
/**
 * Base Model Class
 */

class Model {
    protected $conn;
    protected $table;
    
    public function __construct() {
        $this->conn = getConnection();
    }
    
    /**
     * Find record by ID
     */
    public function find($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    /**
     * Get all records
     */
    public function all($orderBy = 'id', $order = 'DESC') {
        $sql = "SELECT * FROM {$this->table} ORDER BY {$orderBy} {$order}";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Get paginated records
     */
    public function paginate($page = 1, $perPage = ITEMS_PER_PAGE, $where = '', $params = [], $orderBy = 'id', $order = 'DESC') {
        // Count total
        $countSql = "SELECT COUNT(*) as total FROM {$this->table}";
        if ($where) {
            $countSql .= " WHERE " . $where;
        }
        
        if (!empty($params)) {
            $stmt = $this->conn->prepare($countSql);
            $this->bindParams($stmt, $params);
            $stmt->execute();
            $result = $stmt->get_result();
            $total = $result->fetch_assoc()['total'];
        } else {
            $result = $this->conn->query($countSql);
            $total = $result->fetch_assoc()['total'];
        }
        
        // Get pagination data
        $pagination = paginate($total, $page, $perPage);
        
        // Get records
        $sql = "SELECT * FROM {$this->table}";
        if ($where) {
            $sql .= " WHERE " . $where;
        }
        $sql .= " ORDER BY {$orderBy} {$order} LIMIT {$pagination['offset']}, {$perPage}";
        
        if (!empty($params)) {
            $stmt = $this->conn->prepare($sql);
            $this->bindParams($stmt, $params);
            $stmt->execute();
            $result = $stmt->get_result();
            $data = $result->fetch_all(MYSQLI_ASSOC);
        } else {
            $result = $this->conn->query($sql);
            $data = $result->fetch_all(MYSQLI_ASSOC);
        }
        
        return [
            'data' => $data,
            'pagination' => $pagination
        ];
    }
    
    /**
     * Insert record
     */
    public function insert($data) {
        $fields = array_keys($data);
        $values = array_values($data);
        $placeholders = str_repeat('?,', count($fields) - 1) . '?';
        
        $sql = "INSERT INTO {$this->table} (" . implode(',', $fields) . ") VALUES ($placeholders)";
        $stmt = $this->conn->prepare($sql);
        $this->bindParams($stmt, $values);
        
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        
        return false;
    }
    
    /**
     * Update record
     */
    public function update($id, $data) {
        $fields = [];
        $values = [];
        
        foreach ($data as $key => $value) {
            $fields[] = "$key = ?";
            $values[] = $value;
        }
        
        $values[] = $id;
        
        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $this->bindParams($stmt, $values);
        
        return $stmt->execute();
    }
    
    /**
     * Delete record
     */
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }
    
    /**
     * Count records
     */
    public function count($where = '', $params = []) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        if ($where) {
            $sql .= " WHERE " . $where;
        }
        
        if (!empty($params)) {
            $stmt = $this->conn->prepare($sql);
            $this->bindParams($stmt, $params);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $result = $this->conn->query($sql);
        }
        
        return $result->fetch_assoc()['total'];
    }
    
    /**
     * Execute custom query
     */
    public function query($sql, $params = []) {
        if (!empty($params)) {
            $stmt = $this->conn->prepare($sql);
            $this->bindParams($stmt, $params);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_all(MYSQLI_ASSOC);
        } else {
            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);
        }
    }
    
    /**
     * Bind parameters to statement
     */
    protected function bindParams($stmt, $params) {
        if (empty($params)) {
            return;
        }
        
        $types = '';
        foreach ($params as $param) {
            if (is_int($param)) {
                $types .= 'i';
            } elseif (is_float($param)) {
                $types .= 'd';
            } else {
                $types .= 's';
            }
        }
        
        $stmt->bind_param($types, ...$params);
    }
}
