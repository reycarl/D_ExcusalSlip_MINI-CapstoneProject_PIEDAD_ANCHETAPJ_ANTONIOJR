<?php
require_once __DIR__ . '/config/Database.php';

try {
    $database = new Database();
    $pdo = $database->getConnection();
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM excusal_slips");
    $result = $stmt->fetch();
    echo "Number of excusal slips in the database: " . $result['count'];
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
}
?>
