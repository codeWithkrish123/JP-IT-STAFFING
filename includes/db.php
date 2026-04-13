<?php
// JP IT Staffing - Database Connection
require_once __DIR__ . '/../config.php';

class Database {
    private static $instance = null;
    private $pdo;
    
    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_PERSISTENT => true
            ];
            
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Log error instead of displaying in production
            error_log("Database Connection Error: " . $e->getMessage());
            
            // Don't die - allow page to load without database
            // Display error in console instead
            echo "<script>console.error('Database Connection Error: " . addslashes($e->getMessage()) . "');</script>";
            $this->pdo = null;
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->pdo;
    }
    
    public function query($sql, $params = []) {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log("Query Error: " . $e->getMessage() . " SQL: " . $sql);
            throw new Exception("Database query failed.");
        }
    }
    
    public function fetch($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetch();
    }
    
    public function fetchAll($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll();
    }
    
    public function insert($table, $data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $values = array_values($data);
        
        $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        $this->query($sql, $values);
        
        return $this->pdo->lastInsertId();
    }
    
    public function update($table, $data, $where, $whereParams = []) {
        $setParts = [];
        $values = [];
        
        foreach ($data as $column => $value) {
            $setParts[] = "$column = ?";
            $values[] = $value;
        }
        
        $setClause = implode(', ', $setParts);
        $values = array_merge($values, $whereParams);
        
        $sql = "UPDATE $table SET $setClause WHERE $where";
        $this->query($sql, $values);
        
        return $this->pdo->rowCount();
    }
    
    public function delete($table, $where, $params = []) {
        $sql = "DELETE FROM $table WHERE $where";
        $this->query($sql, $params);
        
        return $this->pdo->rowCount();
    }
    
    public function count($table, $where = '1=1', $params = []) {
        $sql = "SELECT COUNT(*) as count FROM $table WHERE $where";
        $result = $this->fetch($sql, $params);
        return (int)$result['count'];
    }
    
    public function beginTransaction() {
        return $this->pdo->beginTransaction();
    }
    
    public function commit() {
        return $this->pdo->commit();
    }
    
    public function rollback() {
        return $this->pdo->rollback();
    }
}

// Helper functions for common operations
function getActiveJobs($limit = null, $offset = 0) {
    $db = Database::getInstance();
    $sql = "SELECT * FROM jobs WHERE is_active = 1 ORDER BY posted_date DESC";
    $params = [];
    
    if ($limit) {
        $sql .= " LIMIT ? OFFSET ?";
        $params = [$limit, $offset];
    }
    
    return $db->fetchAll($sql, $params);
}

function getJobById($id) {
    $db = Database::getInstance();
    $sql = "SELECT * FROM jobs WHERE id = ? AND is_active = 1";
    return $db->fetch($sql, [$id]);
}

function getTotalJobs($filters = []) {
    $db = Database::getInstance();
    $where = "is_active = 1";
    $params = [];
    
    if (!empty($filters['location'])) {
        $where .= " AND location LIKE ?";
        $params[] = "%{$filters['location']}%";
    }
    
    if (!empty($filters['job_type'])) {
        $where .= " AND job_type = ?";
        $params[] = $filters['job_type'];
    }
    
    if (!empty($filters['technology'])) {
        $where .= " AND (skills LIKE ? OR title LIKE ?)";
        $params[] = "%{$filters['technology']}%";
        $params[] = "%{$filters['technology']}%";
    }
    
    if (!empty($filters['experience'])) {
        $where .= " AND experience = ?";
        $params[] = $filters['experience'];
    }
    
    return $db->count('jobs', $where, $params);
}

function getJobsWithPagination($page = 1, $filters = []) {
    $db = Database::getInstance();
    $offset = ($page - 1) * JOBS_PER_PAGE;
    
    $where = "is_active = 1";
    $params = [];
    
    if (!empty($filters['location'])) {
        $where .= " AND location LIKE ?";
        $params[] = "%{$filters['location']}%";
    }
    
    if (!empty($filters['job_type'])) {
        $where .= " AND job_type = ?";
        $params[] = $filters['job_type'];
    }
    
    if (!empty($filters['technology'])) {
        $where .= " AND (skills LIKE ? OR title LIKE ?)";
        $params[] = "%{$filters['technology']}%";
        $params[] = "%{$filters['technology']}%";
    }
    
    if (!empty($filters['experience'])) {
        $where .= " AND experience = ?";
        $params[] = $filters['experience'];
    }
    
    $sql = "SELECT * FROM jobs WHERE $where ORDER BY posted_date DESC LIMIT ? OFFSET ?";
    $params[] = JOBS_PER_PAGE;
    $params[] = $offset;
    
    return $db->fetchAll($sql, $params);
}

function getActiveTestimonials() {
    $db = Database::getInstance();
    $sql = "SELECT * FROM testimonials WHERE is_active = 1 ORDER BY created_at DESC";
    return $db->fetchAll($sql);
}

function createApplication($data) {
    $db = Database::getInstance();
    return $db->insert('applications', $data);
}

function createContact($data) {
    $db = Database::getInstance();
    return $db->insert('contacts', $data);
}
?>
