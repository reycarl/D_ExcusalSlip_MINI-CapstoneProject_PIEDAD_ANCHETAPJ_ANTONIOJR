<?php

require_once __DIR__ . '/../config/Database.php';

if (!isset($_GET['student_id']) || empty($_GET['student_id'])) {
    echo json_encode(['error' => 'Student ID is required']);
    exit;
}

$student_id = $_GET['student_id'];

try {
    $database = new Database();
    $conn = $database->getConnection();

    $stmt = $conn->prepare("SELECT status FROM excusal_slips WHERE student_id = :student_id");
    $stmt->bindParam(':student_id', $student_id, PDO::PARAM_STR);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        echo json_encode(['status' => $row['status']]);
    } else {
        echo json_encode(['status' => 'Not found']);
    }
} catch (PDOException $e) {
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
